<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function create()
    {
        $categories = \App\Models\Category::where('type', 'ticket')->get();
        return view('tickets.create', compact('categories'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'requester_name' => 'required|string|max:255',
            'requester_email' => 'required|email|max:255',
            'requester_whatsapp' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'attachments.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $request) {
            $ticketNumber = 'TKT-' . strtoupper(\Illuminate\Support\Str::random(8));
            
            $ticket = \App\Models\Ticket::create(array_merge($validated, [
                'ticket_number' => $ticketNumber,
                'status' => 'open',
                'priority' => 'medium',
                'user_id' => auth()->id(),
            ]));

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');
                    $ticket->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Tiket berhasil dibuat! Nomor tiket Anda: ' . $ticketNumber);
        });
    }
}
