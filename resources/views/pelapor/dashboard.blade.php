<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Saya – Pengaduan MA</title>
    <meta name="description" content="Pantau status pengaduan Anda secara real-time di portal Pengaduan MA.">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
            transition: box-shadow .2s, transform .2s;
        }
        .stat-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.1); transform: translateY(-2px); }

        .ticket-card {
            background: white;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 18px 20px;
            transition: box-shadow .18s, border-color .18s;
            cursor: pointer;
        }
        .ticket-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,.08); border-color: #3b82f6; }

        .badge { display: inline-flex; align-items: center; gap: 5px;
                 padding: 3px 10px; border-radius: 99px; font-size: 11.5px; font-weight: 600; }
        .dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Animated gradient header */
        .hero-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
        }
        .hero-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
        }

        /* Tab active */
        .tab-active {
            background: white !important;
            color: #1e40af !important;
            box-shadow: 0 1px 3px rgba(0,0,0,.12);
        }

        /* Empty state */
        .empty-state i { font-size: 3rem; color: #cbd5e1; }
    </style>
</head>
<body>

{{-- ══════════════════════════════════════════════════════════
     NAVBAR
══════════════════════════════════════════════════════════ --}}
<nav class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 flex items-center justify-between h-14">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-blue-700 flex items-center justify-center font-bold text-white text-xs">MA</div>
            <span class="font-bold text-slate-800 text-sm">Pengaduan<span class="text-blue-600">MA</span></span>
        </a>
        <div class="flex items-center gap-3" x-data="{ menuOpen: false }">
            <a href="{{ route('tickets.create') }}"
               class="hidden sm:inline-flex items-center gap-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-plus text-[10px]"></i> Buat Tiket Baru
            </a>
            <div class="relative">
                <button @click="menuOpen = !menuOpen"
                        class="flex items-center gap-2 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-700 transition-colors">
                    <div class="w-6 h-6 rounded-full bg-blue-600 flex items-center justify-center text-white text-[10px] font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <span class="hidden sm:block max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                </button>
                <div x-show="menuOpen" @click.outside="menuOpen = false" x-transition
                     class="absolute right-0 top-11 w-52 bg-white rounded-xl shadow-xl border border-slate-100 z-50 overflow-hidden">
                    <div class="px-4 py-3 border-b border-slate-100">
                        <p class="text-xs font-semibold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('pelapor.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-gauge w-4 text-slate-400"></i> Dashboard
                    </a>
                    <a href="{{ route('tickets.create') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-plus w-4 text-slate-400"></i> Buat Tiket Baru
                    </a>
                    <a href="{{ url('/') }}"
                       class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                        <i class="fa-solid fa-house w-4 text-slate-400"></i> Beranda
                    </a>
                    <div class="border-t border-slate-100">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                <i class="fa-solid fa-right-from-bracket w-4"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- ══════════════════════════════════════════════════════════
     HERO HEADER
══════════════════════════════════════════════════════════ --}}
<div class="hero-header text-white py-8 px-4">
    <div class="max-w-5xl mx-auto relative z-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-blue-200 text-xs font-semibold uppercase tracking-widest mb-1">Portal Pengaduan MA</p>
                <h1 class="text-2xl font-extrabold leading-tight">
                    Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋
                </h1>
                <p class="text-blue-200 text-sm mt-1">Pantau dan kelola semua pengaduan Anda di sini.</p>
            </div>
            <a href="{{ route('tickets.create') }}"
               class="inline-flex items-center gap-2 bg-white text-blue-700 font-bold px-5 py-2.5 rounded-xl text-sm hover:bg-blue-50 transition-colors shadow-md flex-shrink-0">
                <i class="fa-solid fa-paper-plane"></i> Kirim Pengaduan Baru
            </a>
        </div>

        {{-- Stats Row --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6">
            @php
                $statItems = [
                    ['label' => 'Total Tiket',    'value' => $counts['all'],            'icon' => 'fa-ticket',          'color' => 'bg-white/20'],
                    ['label' => 'Menunggu',        'value' => $counts['open'],           'icon' => 'fa-clock',           'color' => 'bg-blue-500/40'],
                    ['label' => 'Perlu Balasan',   'value' => $counts['customer-reply'], 'icon' => 'fa-comment-dots',    'color' => 'bg-red-400/40'],
                    ['label' => 'Selesai',         'value' => $counts['closed'],         'icon' => 'fa-circle-check',    'color' => 'bg-emerald-400/40'],
                ];
            @endphp
            @foreach($statItems as $s)
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-8 h-8 rounded-lg {{ $s['color'] }} flex items-center justify-center">
                        <i class="fa-solid {{ $s['icon'] }} text-white text-sm"></i>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-white">{{ $s['value'] }}</div>
                <div class="text-blue-200 text-xs mt-0.5">{{ $s['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     MAIN CONTENT
══════════════════════════════════════════════════════════ --}}
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 space-y-5">

    {{-- Alert --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
        <i class="fa-solid fa-circle-check text-lg flex-shrink-0"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- ── Filter + Search Bar ── --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">

            {{-- Status Tabs --}}
            <div class="flex bg-slate-100 rounded-xl p-1 text-xs font-semibold flex-wrap gap-0.5">
                @foreach(['all' => 'Semua', 'open' => 'Open', 'customer-reply' => 'Perlu Balas', 'answered' => 'Dijawab', 'closed' => 'Selesai'] as $key => $label)
                <a href="{{ route('pelapor.dashboard', ['status' => $key, 'search' => $search]) }}"
                   class="px-3 py-1.5 rounded-lg transition-colors cursor-pointer
                          {{ $status === $key ? 'tab-active' : 'text-slate-500 hover:text-slate-700 hover:bg-white/60' }}">
                    {{ $label }}
                    @if($key !== 'all' && $counts[$key] > 0)
                    <span class="ml-1 bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded-full text-[10px]">{{ $counts[$key] }}</span>
                    @endif
                </a>
                @endforeach
            </div>

            {{-- Spacer --}}
            <div class="flex-1"></div>

            {{-- Search --}}
            <form action="{{ route('pelapor.dashboard') }}" method="GET" class="relative">
                <input type="hidden" name="status" value="{{ $status }}">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari subjek atau nomor tiket..."
                       class="pl-8 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl w-60 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </form>
        </div>
    </div>

    {{-- ── Ticket List ── --}}
    <div class="space-y-3">
        @forelse($tickets as $ticket)
        @php
            $statusMap = [
                'open'           => ['Menunggu',     'bg-sky-50 text-sky-700',       'bg-sky-500'],
                'customer-reply' => ['Perlu Balas',  'bg-red-50 text-red-700',        'bg-red-500'],
                'answered'       => ['Dijawab',      'bg-emerald-50 text-emerald-700','bg-emerald-500'],
                'closed'         => ['Selesai',      'bg-slate-100 text-slate-600',   'bg-slate-400'],
            ];
            $prioMap = [
                'urgent' => ['bg-red-100 text-red-700',    'Urgent'],
                'high'   => ['bg-orange-100 text-orange-700','High'],
                'normal' => ['bg-blue-100 text-blue-700',  'Normal'],
                'low'    => ['bg-green-100 text-green-700', 'Low'],
            ];
            [$sLabel, $sCls, $sDot] = $statusMap[$ticket->status] ?? ['Unknown', 'bg-slate-100 text-slate-500', 'bg-slate-400'];
            [$pCls, $pLabel] = $prioMap[$ticket->priority] ?? ['bg-slate-100 text-slate-600', 'Normal'];
            $replyCount = $ticket->replies_count ?? 0;
        @endphp
        <div class="ticket-card" onclick="window.location='{{ route('pelapor.show', $ticket->id) }}'">
            <div class="flex items-start gap-4">
                {{-- Icon --}}
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0 mt-0.5">
                    <i class="fa-solid fa-ticket text-sm"></i>
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="badge {{ $sCls }}">
                            <span class="dot {{ $sDot }}"></span>{{ $sLabel }}
                        </span>
                        @if($ticket->priority)
                        <span class="badge {{ $pCls }}">{{ $pLabel }}</span>
                        @endif
                        @if($ticket->status === 'customer-reply')
                        <span class="badge bg-orange-50 text-orange-600 animate-pulse">
                            <i class="fa-solid fa-bell text-[10px]"></i> Ada balasan staff
                        </span>
                        @endif
                    </div>

                    <h2 class="font-semibold text-slate-800 text-sm leading-snug truncate">
                        {{ $ticket->subject ?? '(tanpa subjek)' }}
                    </h2>

                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1.5 text-[11px] text-slate-400">
                        <span><i class="fa-solid fa-hashtag mr-1"></i>{{ $ticket->ticket_number }}</span>
                        @if($ticket->category)
                        <span><i class="fa-solid fa-shapes mr-1"></i>{{ $ticket->category->name }}</span>
                        @endif
                        <span><i class="fa-regular fa-calendar mr-1"></i>{{ $ticket->created_at->format('d M Y') }}</span>
                        <span><i class="fa-regular fa-clock mr-1"></i>Diperbarui {{ \Carbon\Carbon::parse($ticket->updated_at)->diffForHumans() }}</span>
                    </div>
                </div>

                {{-- Arrow --}}
                <div class="flex-shrink-0 mt-1 text-slate-300 group-hover:text-blue-400 transition-colors">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm py-16 text-center">
            <div class="empty-state mb-4">
                <i class="fa-regular fa-folder-open"></i>
            </div>
            <p class="text-slate-600 font-semibold">Belum ada tiket pengaduan</p>
            <p class="text-slate-400 text-sm mt-1 mb-5">
                @if($status !== 'all')
                    Tidak ada tiket dengan status ini. <a href="{{ route('pelapor.dashboard') }}" class="text-blue-600 hover:underline">Lihat semua</a>
                @elseif(!empty($search))
                    Tidak ada tiket yang cocok dengan pencarian "{{ $search }}". <a href="{{ route('pelapor.dashboard') }}" class="text-blue-600 hover:underline">Reset</a>
                @else
                    Anda belum pernah mengirim pengaduan.
                @endif
            </p>
            <a href="{{ route('tickets.create') }}"
               class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
                <i class="fa-solid fa-paper-plane text-xs"></i> Kirim Pengaduan Pertama
            </a>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($tickets->hasPages())
    <div class="flex justify-center">
        {{ $tickets->links('pagination::tailwind') }}
    </div>
    @endif

    {{-- Help Section --}}
    <div class="grid sm:grid-cols-3 gap-4 mt-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 text-center">
            <div class="w-10 h-10 mx-auto rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 mb-3">
                <i class="fa-solid fa-paper-plane"></i>
            </div>
            <p class="text-sm font-semibold text-slate-700">Kirim Pengaduan</p>
            <p class="text-xs text-slate-400 mt-1 mb-3">Sampaikan masalah Anda dengan mudah</p>
            <a href="{{ route('tickets.create') }}" class="text-xs text-blue-600 font-semibold hover:underline">Mulai Sekarang →</a>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 text-center">
            <div class="w-10 h-10 mx-auto rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 mb-3">
                <i class="fa-regular fa-lightbulb"></i>
            </div>
            <p class="text-sm font-semibold text-slate-700">Baca FAQ</p>
            <p class="text-xs text-slate-400 mt-1 mb-3">Temukan jawaban dari pertanyaan umum</p>
            <a href="{{ url('/faq') }}" class="text-xs text-blue-600 font-semibold hover:underline">Lihat FAQ →</a>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 text-center">
            <div class="w-10 h-10 mx-auto rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-3">
                <i class="fa-solid fa-file-lines"></i>
            </div>
            <p class="text-sm font-semibold text-slate-700">Syarat & Ketentuan</p>
            <p class="text-xs text-slate-400 mt-1 mb-3">Pelajari aturan penggunaan layanan</p>
            <a href="{{ url('/syarat') }}" class="text-xs text-blue-600 font-semibold hover:underline">Baca Selengkapnya →</a>
        </div>
    </div>

</div>

{{-- Footer --}}
<footer class="mt-8 border-t border-slate-200 py-5 bg-white text-center text-xs text-slate-400">
    © {{ date('Y') }} Badan Urusan Administrasi Mahkamah Agung RI. Semua hak dilindungi.
</footer>

</body>
</html>
