<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StaffMonitoringController extends Controller
{
    private function authorizeAccess(): void
    {
        if (!in_array(auth()->user()->role, ['super-admin', 'admin'])) {
            abort(403, 'Akses ditolak.');
        }
    }

    /** Halaman utama monitoring petugas */
    public function index(Request $request)
    {
        $this->authorizeAccess();

        $period = $request->get('period', 'all');
        $search = $request->get('search', '');

        // Semua staff internal aktif
        $staffQuery = User::where('type', 'internal')
            ->where('role', 'staff');

        if (!empty($search)) {
            $staffQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $staffList = $staffQuery->orderBy('name')->get();
        [$dateFrom, $dateTo] = $this->getDateRange($period);

        // Hitung statistik per petugas (berdasarkan handled_by)
        $staffStats = $staffList->map(function ($staff) use ($dateFrom, $dateTo) {
            return $this->calcStaffStats($staff, $dateFrom, $dateTo);
        });

        // Urutkan: completion rate terbesar dulu, lalu selesai terbanyak
        $staffStats = $staffStats
            ->sortByDesc('persen_selesai')
            ->sortByDesc('selesai')
            ->values();

        // Global stats
        $globalStats = [
            'total_staff'   => $staffList->count(),
            'total_tickets' => $this->countTicketsInPeriod($dateFrom, $dateTo),
            'total_closed'  => $this->countTicketsInPeriod($dateFrom, $dateTo, 'closed'),
            'total_open'    => $this->countTicketsInPeriod($dateFrom, $dateTo, 'open'),
            'unassigned'    => $this->countUnhandledInPeriod($dateFrom, $dateTo),
        ];

        // Top performer = yang paling tinggi completion rate (min 1 tiket)
        $topPerformer = $staffStats->where('total', '>', 0)->sortByDesc('persen_selesai')->first();

        return view('helpdesk.monitoring.index', compact(
            'staffStats', 'period', 'search', 'globalStats', 'topPerformer'
        ));
    }

    /** Detail monitoring per petugas */
    public function show(Request $request, $id)
    {
        $this->authorizeAccess();

        $staff  = User::where('type', 'internal')->where('role', 'staff')->findOrFail($id);
        $period = $request->get('period', 'all');

        [$dateFrom, $dateTo] = $this->getDateRange($period);

        // Query tiket yang ditangani staff ini (handled_by)
        $ticketQuery = Ticket::with(['category', 'handler', 'takenOverFrom'])
            ->where('handled_by', $staff->id);

        if ($dateFrom && $dateTo) {
            $ticketQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
        }

        $tickets = $ticketQuery->latest()->get();

        $total      = $tickets->count();
        $selesai    = $tickets->where('status', 'closed')->count();
        $belum      = $tickets->where('status', '!=', 'closed')->count();
        $answered   = $tickets->where('status', 'answered')->count();
        $open       = $tickets->where('status', 'open')->count();
        $needReply  = $tickets->where('status', 'customer-reply')->count();
        $takeovers  = $tickets->whereNotNull('taken_over_at')->where('taken_over_from', $staff->id)->count();

        // Tiket yang di-takeover dari petugas ini (dia yang kehilangan tanggung jawab)
        $takenOverByOthers = Ticket::where('taken_over_from', $staff->id)->count();

        // Tiket yang berhasil di-takeover oleh staff ini dari orang lain
        $takenOverByMe = Ticket::where('handled_by', $staff->id)
            ->whereNotNull('taken_over_from')
            ->count();

        $stats = [
            'total'              => $total,
            'selesai'            => $selesai,
            'belum'              => $belum,
            'answered'           => $answered,
            'open'               => $open,
            'need_reply'         => $needReply,
            'persen_selesai'     => $total > 0 ? round(($selesai / $total) * 100, 1) : 0,
            'taken_over_by_me'   => $takenOverByMe,   // berhasil mengambilalih dari orang lain
            'taken_over_from_me' => $takenOverByOthers, // diambilalih oleh orang lain
            'avg_resolution'     => $this->calcAvgResolution($tickets),
        ];

        // Trend harian 14 hari terakhir
        $dailyTrend = collect(range(13, 0))->map(function ($daysAgo) use ($staff) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'date'     => $date->format('d M'),
                'closed'   => Ticket::where('handled_by', $staff->id)
                                    ->where('status', 'closed')
                                    ->whereDate('resolved_at', $date)
                                    ->count(),
                'received' => Ticket::where('handled_by', $staff->id)
                                    ->whereDate('created_at', $date)
                                    ->count(),
            ];
        });

        $recentTickets = $tickets->take(20);

        return view('helpdesk.monitoring.show', compact(
            'staff', 'stats', 'period', 'dailyTrend', 'tickets', 'recentTickets'
        ));
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    /** Hitung semua statistik satu petugas */
    private function calcStaffStats(User $staff, $dateFrom, $dateTo): array
    {
        // Tiket yang handled_by = staff ini
        $ticketQuery = Ticket::where('handled_by', $staff->id);
        if ($dateFrom && $dateTo) {
            $ticketQuery->whereBetween('created_at', [$dateFrom, $dateTo]);
        }
        $tickets = $ticketQuery->get();

        $total      = $tickets->count();
        $selesai    = $tickets->where('status', 'closed')->count();
        $belum      = $tickets->where('status', '!=', 'closed')->count();
        $answered   = $tickets->where('status', 'answered')->count();
        $open       = $tickets->where('status', 'open')->count();
        $needReply  = $tickets->where('status', 'customer-reply')->count();
        $persen     = $total > 0 ? round(($selesai / $total) * 100, 1) : 0;

        // Takeover stats (tidak terikat filter periode)
        $takenOverByMe   = Ticket::where('handled_by', $staff->id)->whereNotNull('taken_over_from')->count();
        $takenOverFromMe = Ticket::where('taken_over_from', $staff->id)->count();

        return [
            'user'               => $staff,
            'total'              => $total,
            'selesai'            => $selesai,
            'belum'              => $belum,
            'answered'           => $answered,
            'open'               => $open,
            'need_reply'         => $needReply,
            'persen_selesai'     => $persen,
            'avg_resolution'     => $this->calcAvgResolution($tickets),
            'taken_over_by_me'   => $takenOverByMe,
            'taken_over_from_me' => $takenOverFromMe,
        ];
    }

    /** Hitung rata-rata waktu penyelesaian dalam jam */
    private function calcAvgResolution($tickets): ?float
    {
        $closed = $tickets->where('status', 'closed')->filter(fn($t) => $t->resolved_at && $t->created_at);
        if ($closed->isEmpty()) return null;

        $totalHours = $closed->sum(fn($t) => $t->created_at->diffInHours($t->resolved_at));
        return round($totalHours / $closed->count(), 1);
    }

    private function getDateRange(string $period): array
    {
        return match ($period) {
            'today' => [Carbon::today(), Carbon::today()->endOfDay()],
            'week'  => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'month' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            default => [null, null],
        };
    }

    private function countTicketsInPeriod($from, $to, $status = null): int
    {
        $q = Ticket::query();
        if ($from && $to) $q->whereBetween('created_at', [$from, $to]);
        if ($status)       $q->where('status', $status);
        return $q->count();
    }

    /** Tiket yang belum ada penanggung jawabnya (handled_by null, belum closed) */
    private function countUnhandledInPeriod($from, $to): int
    {
        $q = Ticket::whereNull('handled_by')->whereNotIn('status', ['closed']);
        if ($from && $to) $q->whereBetween('created_at', [$from, $to]);
        return $q->count();
    }
}
