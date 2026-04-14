<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Carbon\Carbon;

class CustomHelpdeskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $search  = $request->get('search', '');
        $priority = $request->get('priority', '');
        $sort    = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $allowedSorts = ['created_at', 'updated_at', 'requester_name', 'status', 'priority'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        $query = Ticket::with(['category']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($priority)) {
            $query->where('priority', $priority);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('requester_name', 'like', "%{$search}%")
                  ->orWhere('requester_email', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $tickets = $query->orderBy($sort, $direction)->paginate(15)->appends($request->all());

        // Count for stats
        $counts = [
            'all'            => Ticket::count(),
            'open'           => Ticket::where('status', 'open')->count(),
            'customer-reply' => Ticket::where('status', 'customer-reply')->count(),
            'answered'       => Ticket::where('status', 'answered')->count(),
            'closed'         => Ticket::where('status', 'closed')->count(),
            'today'          => Ticket::whereDate('created_at', Carbon::today())->count(),
        ];

        // Priority counts
        $priorityCounts = [
            'urgent' => Ticket::where('priority', 'urgent')->whereNotIn('status', ['closed'])->count(),
            'high'   => Ticket::where('priority', 'high')->whereNotIn('status', ['closed'])->count(),
            'normal' => Ticket::where('priority', 'normal')->whereNotIn('status', ['closed'])->count(),
            'low'    => Ticket::where('priority', 'low')->whereNotIn('status', ['closed'])->count(),
        ];

        // Recent activity – last 5 updated tickets
        $recentTickets = Ticket::with('category')->latest('updated_at')->limit(5)->get();

        return view('helpdesk.dashboard', compact(
            'tickets', 'counts', 'status', 'priorityCounts', 'recentTickets', 'sort', 'direction'
        ));
    }

    /**
     * Overview / statistik halaman.
     */
    public function overview()
    {
        $counts = [
            'all'            => Ticket::count(),
            'open'           => Ticket::where('status', 'open')->count(),
            'customer-reply' => Ticket::where('status', 'customer-reply')->count(),
            'answered'       => Ticket::where('status', 'answered')->count(),
            'closed'         => Ticket::where('status', 'closed')->count(),
            'today'          => Ticket::whereDate('created_at', Carbon::today())->count(),
            'this_week'      => Ticket::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
            'this_month'     => Ticket::whereMonth('created_at', Carbon::now()->month)->count(),
        ];

        $priorityCounts = [
            'urgent' => Ticket::where('priority', 'urgent')->whereNotIn('status', ['closed'])->count(),
            'high'   => Ticket::where('priority', 'high')->whereNotIn('status', ['closed'])->count(),
            'normal' => Ticket::where('priority', 'normal')->whereNotIn('status', ['closed'])->count(),
            'low'    => Ticket::where('priority', 'low')->whereNotIn('status', ['closed'])->count(),
        ];

        // Tiket harian dalam 7 hari terakhir
        $dailyStats = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'date'  => $date->format('d M'),
                'count' => Ticket::whereDate('created_at', $date)->count(),
            ];
        });

        // 10 tiket terbaru
        $recentTickets = Ticket::with('category')->latest('created_at')->limit(10)->get();

        return view('helpdesk.overview', compact(
            'counts', 'priorityCounts', 'dailyStats', 'recentTickets'
        ));
    }

    /**
     * Detail tiket kustom.
     */
    public function show(Request $request, $id)
    {
        $ticket = Ticket::with([
            'category', 'replies.user', 'attachments',
            'handler', 'takenOverFrom', 'closedBy',
        ])->findOrFail($id);

        // Sidebar counts
        $counts = [
            'all'            => Ticket::count(),
            'open'           => Ticket::where('status', 'open')->count(),
            'customer-reply' => Ticket::where('status', 'customer-reply')->count(),
            'answered'       => Ticket::where('status', 'answered')->count(),
            'closed'         => Ticket::where('status', 'closed')->count(),
            'today'          => Ticket::whereDate('created_at', Carbon::today())->count(),
        ];

        return view('helpdesk.show', compact('ticket', 'counts'));
    }

    /**
     * Balas tiket.
     * Jika ini balasan staff PERTAMA yang bukan internal note, otomatis set handled_by.
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'message'     => 'required|string',
            'is_internal' => 'nullable|boolean',
        ]);

        $ticket = Ticket::findOrFail($id);
        $isInternal = $request->boolean('is_internal');

        // Simpan balasan
        $ticket->replies()->create([
            'user_id'        => auth()->id(),
            'message'        => $request->message,
            'is_staff_reply' => true,
            'is_internal'    => $isInternal,
        ]);

        $updateData = [];

        // Auto-set handled_by: siapa staff yang PERTAMA membalas (bukan internal note)
        if (!$isInternal && is_null($ticket->handled_by)) {
            $updateData['handled_by']         = auth()->id();
            $updateData['first_response_at']  = now();
        }

        // Update status: jika staff balas (bukan internal), set ke 'answered'
        if (!$isInternal && $ticket->status !== 'closed') {
            $updateData['status'] = 'answered';
        }

        if (!empty($updateData)) {
            $ticket->update($updateData);
        }

        return redirect()->route('helpdesk.show', $id)->with('success', 'Balasan berhasil dikirim.');
    }

    /**
     * Tutup tiket.
     */
    public function close($id)
    {
        $ticket = Ticket::findOrFail($id);

        $updateData = [
            'status'      => 'closed',
            'resolved_at' => now(),
            'closed_by'   => auth()->id(),
        ];

        // Jika belum ada handled_by, set ke yang menutup
        if (is_null($ticket->handled_by)) {
            $updateData['handled_by'] = auth()->id();
        }

        $ticket->update($updateData);

        return redirect()->route('helpdesk.show', $id)->with('success', 'Tiket berhasil ditutup.');
    }

    /**
     * Takeover tiket — petugas lain mengambil alih tanggung jawab.
     */
    public function takeover(Request $request, $id)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $ticket = Ticket::with('handler')->findOrFail($id);

        // Tidak bisa takeover tiket yang sudah closed
        if ($ticket->status === 'closed') {
            return redirect()->route('helpdesk.show', $id)
                ->with('error', 'Tiket yang sudah ditutup tidak bisa di-takeover.');
        }

        // Tidak bisa takeover tiket yang belum ada handler-nya (langsung balas saja)
        if (is_null($ticket->handled_by)) {
            return redirect()->route('helpdesk.show', $id)
                ->with('error', 'Tiket belum memiliki penanggung jawab. Silakan balas tiket untuk mengambil tanggung jawab.');
        }

        // Tidak bisa takeover tiket milik sendiri
        if ($ticket->handled_by === auth()->id()) {
            return redirect()->route('helpdesk.show', $id)
                ->with('error', 'Anda sudah menjadi penanggung jawab tiket ini.');
        }

        $previousHandler = $ticket->handler;

        $ticket->update([
            'handled_by'       => auth()->id(),
            'taken_over_from'  => $previousHandler?->id,
            'taken_over_at'    => now(),
            'taken_over_reason'=> $request->reason,
        ]);

        // Buat catatan internal otomatis
        $takerName    = auth()->user()->name;
        $previousName = $previousHandler?->name ?? 'Petugas sebelumnya';
        $reason       = $request->reason ? " Alasan: {$request->reason}" : '';

        $ticket->replies()->create([
            'user_id'        => auth()->id(),
            'is_staff_reply' => true,
            'is_internal'    => true,
            'message'        => "🔄 Tiket ini di-takeover oleh {$takerName} dari {$previousName}.{$reason}",
        ]);

        return redirect()->route('helpdesk.show', $id)
            ->with('success', "Berhasil mengambil alih tiket dari {$previousName}.");
    }
}
