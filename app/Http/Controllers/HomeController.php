<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use League\CommonMark\CommonMarkConverter;

class HomeController extends Controller
{
    /** Konversi Markdown ke HTML untuk konten pengumuman */
    private function renderMarkdown(string $text): string
    {
        static $converter = null;
        if (!$converter) {
            $converter = new CommonMarkConverter([
                'html_input'         => 'strip',
                'allow_unsafe_links' => false,
            ]);
        }
        return $converter->convert($text)->getContent();
    }

    public function index()
    {
        $announcements = \App\Models\Announcement::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                      ->orWhere('published_at', '<=', now());
            })
            ->orderBy('published_at', 'desc')
            ->get()
            ->map(function ($a) {
                $a->content_html = $this->renderMarkdown($a->content ?? '');
                return $a;
            });

        return view('welcome', compact('announcements'));
    }


    /**
     * Lacak status tiket berdasarkan nomor tiket (publik, tanpa login).
     */
    public function track(Request $request)
    {
        $ticketNumber = trim($request->get('nomor', ''));
        $ticket       = null;
        $error        = null;

        if ($ticketNumber !== '') {
            $ticket = \App\Models\Ticket::with(['category', 'replies' => function ($q) {
                    $q->where('is_internal', false)->latest();
                }])
                ->whereRaw('UPPER(ticket_number) = ?', [strtoupper($ticketNumber)])
                ->first();

            if (!$ticket) {
                $error = 'Nomor tiket tidak ditemukan. Pastikan nomor yang Anda masukkan sudah benar.';
            }
        }

        $announcements = \App\Models\Announcement::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                      ->orWhere('published_at', '<=', now());
            })
            ->orderBy('published_at', 'desc')
            ->get()
            ->map(function ($a) {
                $a->content_html = $this->renderMarkdown($a->content ?? '');
                return $a;
            });

        return view('welcome', compact('announcements', 'ticket', 'error', 'ticketNumber'));
    }
}

