<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Carbon\Carbon;

class PelaporController extends Controller
{
    /**
     * Dashboard pelapor – tampilkan tiket milik user yang sedang login.
     */
    public function index(Request $request)
    {
        $user   = auth()->user();
        $status = $request->get('status', 'all');
        $search = $request->get('search', '');

        // Tiket yang dimiliki oleh user ini (berdasarkan email atau user_id)
        $query = Ticket::with('category')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('requester_email', $user->email);
            });

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest('updated_at')->paginate(10)->appends($request->all());

        // Statistik tiket milik pelapor ini
        $myTickets = Ticket::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('requester_email', $user->email);
        });

        $counts = [
            'all'            => (clone $myTickets)->count(),
            'open'           => (clone $myTickets)->where('status', 'open')->count(),
            'customer-reply' => (clone $myTickets)->where('status', 'customer-reply')->count(),
            'answered'       => (clone $myTickets)->where('status', 'answered')->count(),
            'closed'         => (clone $myTickets)->where('status', 'closed')->count(),
        ];

        return view('pelapor.dashboard', compact('tickets', 'counts', 'status', 'search'));
    }

    /**
     * Detail tiket milik pelapor.
     */
    public function show($id)
    {
        $user   = auth()->user();
        $ticket = Ticket::with(['category', 'replies.user', 'attachments'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('requester_email', $user->email);
            })
            ->findOrFail($id);

        return view('pelapor.show', compact('ticket'));
    }

    /**
     * Pelapor membalas tiket (customer reply).
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|min:5',
        ]);

        $user   = auth()->user();
        $ticket = Ticket::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('requester_email', $user->email);
        })->findOrFail($id);

        // Simpan balasan
        $ticket->replies()->create([
            'user_id'        => $user->id,
            'message'        => $request->message,
            'is_staff_reply' => false,
            'is_internal'    => false,
        ]);

        // Ubah status ke customer-reply agar petugas tahu ada balasan baru
        if ($ticket->status === 'answered') {
            $ticket->update(['status' => 'customer-reply']);
        }

        return redirect()->route('pelapor.show', $id)
            ->with('success', 'Balasan Anda berhasil dikirim.');
    }
}
