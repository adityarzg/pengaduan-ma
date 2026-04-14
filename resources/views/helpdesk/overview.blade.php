<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overview – Helpdesk Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }
        #sidebar { width: 256px; min-height: 100vh; background: #0f172a; transition: width .25s ease; flex-shrink: 0; display: flex; flex-direction: column; }
        #sidebar.collapsed { width: 68px; }
        #sidebar.collapsed .nav-label, #sidebar.collapsed .nav-section,
        #sidebar.collapsed .logo-text, #sidebar.collapsed .user-info { display: none; }
        #sidebar.collapsed .nav-item { justify-content: center; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 9px 14px; border-radius: 8px; font-size: 13.5px; font-weight: 500; color: #94a3b8; transition: background .15s, color .15s; cursor: pointer; text-decoration: none; }
        .nav-item:hover { background: rgba(255,255,255,.07); color: #e2e8f0; }
        .nav-item.active { background: #1e40af; color: #fff; }
        .nav-item .icon { width: 18px; text-align: center; font-size: 15px; flex-shrink: 0; }
        .stat-card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.06); padding: 20px; transition: box-shadow .2s, transform .2s; }
        .stat-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.1); transform: translateY(-2px); }
        ::-webkit-scrollbar { width: 5px; } ::-webkit-scrollbar-track { background: transparent; } ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body x-data="{ sidebarOpen: true }">

<div class="flex" style="min-height:100vh;">

    {{-- ═ SIDEBAR ═ --}}
    <aside id="sidebar" :class="sidebarOpen ? '' : 'collapsed'" class="flex flex-col" style="position:sticky;top:0;height:100vh;overflow-y:auto;">
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10 flex-shrink-0">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">MA</div>
            <div class="logo-text"><div class="text-white font-bold text-sm">Pengaduan MA</div><div class="text-slate-400 text-[11px]">Helpdesk Admin</div></div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mb-2">Menu Utama</div>
            <a href="{{ route('helpdesk.overview') }}" class="nav-item active"><i class="fa-solid fa-chart-pie icon"></i><span class="nav-label">Overview</span></a>
            <a href="{{ route('helpdesk.dashboard') }}" class="nav-item"><i class="fa-solid fa-ticket icon"></i><span class="nav-label">Semua Tiket</span><span class="nav-label ml-auto bg-slate-700 text-slate-300 text-[10px] px-2 py-0.5 rounded-full">{{ $counts['all'] }}</span></a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'open']) }}" class="nav-item"><i class="fa-regular fa-envelope-open icon"></i><span class="nav-label">Baru / Open</span>@if($counts['open']>0)<span class="nav-label ml-auto bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['open'] }}</span>@endif</a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'customer-reply']) }}" class="nav-item"><i class="fa-solid fa-reply icon"></i><span class="nav-label">Perlu Dibalas</span>@if($counts['customer-reply']>0)<span class="nav-label ml-auto bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['customer-reply'] }}</span>@endif</a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'answered']) }}" class="nav-item"><i class="fa-solid fa-check-circle icon"></i><span class="nav-label">Sudah Dijawab</span></a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'closed']) }}" class="nav-item"><i class="fa-solid fa-lock icon"></i><span class="nav-label">Ditutup</span></a>
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Lainnya</div>
            <a href="/faq" class="nav-item"><i class="fa-regular fa-lightbulb icon"></i><span class="nav-label">FAQ</span></a>
            <a href="/syarat" class="nav-item"><i class="fa-solid fa-file-lines icon"></i><span class="nav-label">Syarat & Ketentuan</span></a>
        </nav>
        <div class="px-3 py-4 border-t border-white/10 flex-shrink-0">
            <div class="flex items-center gap-3 user-info">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
                <div class="overflow-hidden"><div class="text-white text-xs font-semibold truncate">{{ auth()->user()->name ?? 'Admin' }}</div><div class="text-slate-400 text-[11px] truncate">{{ auth()->user()->email ?? '' }}</div></div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">@csrf<button type="submit" class="nav-item w-full text-left hover:text-red-400"><i class="fa-solid fa-right-from-bracket icon"></i><span class="nav-label">Logout</span></button></form>
        </div>
    </aside>

    {{-- ═ MAIN ═ --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-20">
            <button @click="sidebarOpen = !sidebarOpen" class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <i class="fa-solid fa-house text-xs"></i><span>/</span>
                <a href="{{ route('helpdesk.dashboard') }}" class="hover:text-blue-600">Helpdesk</a><span>/</span>
                <span class="text-blue-600 font-medium">Overview</span>
            </div>
            <div class="ml-auto flex items-center gap-3">
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-plus text-xs"></i> Tiket Baru
                </a>
            </div>
        </header>

        {{-- Content --}}
        <main class="p-6 space-y-6">

            {{-- Page title --}}
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Overview</h1>
                <p class="text-sm text-slate-500 mt-0.5">Ringkasan statistik dan performa helpdesk secara keseluruhan.</p>
            </div>

            {{-- ── Stat Cards ── --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach([
                    ['fa-ticket',       'bg-blue-50',    'text-blue-600',   'Total Tiket',       $counts['all'],            ''],
                    ['fa-envelope-open','bg-amber-50',   'text-amber-600',  'Open / Baru',       $counts['open'],           'text-amber-600'],
                    ['fa-reply',        'bg-red-50',     'text-red-600',    'Perlu Dibalas',     $counts['customer-reply'], 'text-red-600'],
                    ['fa-check-circle', 'bg-emerald-50', 'text-emerald-600','Sudah Dijawab',    $counts['answered'],        ''],
                    ['fa-lock',         'bg-slate-100',  'text-slate-600',  'Ditutup',           $counts['closed'],         ''],
                    ['fa-calendar-day', 'bg-purple-50',  'text-purple-600', 'Hari Ini',          $counts['today'],          ''],
                    ['fa-calendar-week','bg-indigo-50',  'text-indigo-600', 'Minggu Ini',        $counts['this_week'],      ''],
                    ['fa-calendar',     'bg-teal-50',    'text-teal-600',   'Bulan Ini',         $counts['this_month'],     ''],
                ] as [$icon, $bg, $color, $label, $value, $extra])
                <div class="stat-card flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl {{ $bg }} flex items-center justify-center {{ $color }} flex-shrink-0">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-slate-900 {{ $extra }}">{{ $value }}</div>
                        <div class="text-xs text-slate-500 font-medium mt-0.5">{{ $label }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- ── Charts Row ── --}}
            <div class="grid md:grid-cols-3 gap-5">

                {{-- Status Donut --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-blue-500"></i> Distribusi Status
                    </h3>
                    <div class="flex items-center justify-center" style="height:180px;">
                        <canvas id="statusDonut"></canvas>
                    </div>
                    <div class="mt-4 space-y-2">
                        @foreach([
                            ['Open',         $counts['open'],            'bg-blue-500'],
                            ['Perlu Dibalas',$counts['customer-reply'],  'bg-red-500'],
                            ['Dijawab',      $counts['answered'],         'bg-emerald-500'],
                            ['Ditutup',      $counts['closed'],           'bg-slate-400'],
                        ] as [$label, $val, $dot])
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $dot }}"></span>
                                <span class="text-slate-600">{{ $label }}</span>
                            </div>
                            <span class="font-semibold text-slate-800">{{ $val }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tren Mingguan --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm md:col-span-2">
                    <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-blue-500"></i> Tren Tiket Masuk (7 Hari Terakhir)
                    </h3>
                    <div style="height:200px;">
                        <canvas id="trendBar"></canvas>
                    </div>
                </div>
            </div>

            {{-- ── Priority + Recent ── --}}
            <div class="grid md:grid-cols-3 gap-5">

                {{-- Priority Bars --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-amber-500"></i> Prioritas Aktif
                    </h3>
                    @php
                        $totalActive = array_sum($priorityCounts);
                    @endphp
                    @foreach([
                        ['Urgent', $priorityCounts['urgent'], 'bg-red-500',    'text-red-600'],
                        ['High',   $priorityCounts['high'],   'bg-orange-500', 'text-orange-600'],
                        ['Normal', $priorityCounts['normal'], 'bg-blue-500',   'text-blue-600'],
                        ['Low',    $priorityCounts['low'],    'bg-slate-300',  'text-slate-500'],
                    ] as [$lbl, $cnt, $bar, $txt])
                    <div class="mb-4">
                        <div class="flex justify-between text-xs font-medium mb-1.5">
                            <span class="text-slate-700">{{ $lbl }}</span>
                            <span class="{{ $txt }}">{{ $cnt }}</span>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="{{ $bar }} h-2 rounded-full transition-all duration-500"
                                 style="width: {{ $totalActive > 0 ? round($cnt / $totalActive * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                    <div class="pt-3 border-t border-slate-100 text-center text-xs text-slate-400">
                        Total aktif: <strong class="text-slate-700">{{ $totalActive }}</strong> tiket
                    </div>
                </div>

                {{-- Recent Tickets --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm md:col-span-2">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-clock-rotate-left text-blue-500"></i> Tiket Terbaru
                        </h3>
                        <a href="{{ route('helpdesk.dashboard') }}" class="text-xs text-blue-600 hover:underline font-medium">Lihat Semua →</a>
                    </div>
                    <div class="space-y-3">
                        @forelse($recentTickets as $ticket)
                        <a href="{{ route('helpdesk.show', $ticket->id) }}"
                           class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                            {{-- Avatar --}}
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                                 style="background: hsl({{ crc32($ticket->requester_name) % 360 }},60%,55%);">
                                {{ strtoupper(substr($ticket->requester_name, 0, 2)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-semibold text-slate-800 truncate group-hover:text-blue-700">{{ $ticket->subject }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $ticket->requester_name }} · {{ $ticket->created_at->diffForHumans() }}</div>
                            </div>
                            {{-- Status badge --}}
                            @php
                                $statusMap = ['open'=>['Open','bg-blue-100 text-blue-700'],'customer-reply'=>['Perlu Balas','bg-red-100 text-red-700'],'answered'=>['Dijawab','bg-emerald-100 text-emerald-700'],'closed'=>['Ditutup','bg-slate-100 text-slate-600']];
                                [$sLabel,$sCls] = $statusMap[$ticket->status] ?? [$ticket->status, 'bg-slate-100 text-slate-600'];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $sCls }}">{{ $sLabel }}</span>
                        </a>
                        @empty
                        <div class="text-center py-8 text-slate-400 text-sm">Belum ada tiket.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
// Donut chart
new Chart(document.getElementById('statusDonut'), {
    type: 'doughnut',
    data: {
        labels: ['Open', 'Perlu Dibalas', 'Dijawab', 'Ditutup'],
        datasets: [{ data: [{{ $counts['open'] }}, {{ $counts['customer-reply'] }}, {{ $counts['answered'] }}, {{ $counts['closed'] }}], backgroundColor: ['#3b82f6','#ef4444','#10b981','#94a3b8'], borderWidth: 0, hoverOffset: 8 }]
    },
    options: { cutout: '72%', plugins: { legend: { display: false } }, maintainAspectRatio: false }
});

// Bar chart – daily trend
new Chart(document.getElementById('trendBar'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($dailyStats->pluck('date')) !!},
        datasets: [{ label: 'Tiket Masuk', data: {!! json_encode($dailyStats->pluck('count')) !!}, backgroundColor: '#3b82f620', borderColor: '#3b82f6', borderWidth: 2, borderRadius: 6, hoverBackgroundColor: '#3b82f640' }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
</body>
</html>
