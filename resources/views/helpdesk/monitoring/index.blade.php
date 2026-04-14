<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Petugas – Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { font-family:'Inter',sans-serif; background:#f1f5f9; }
        #sidebar { width:256px; min-height:100vh; background:#0f172a; transition:width .25s; flex-shrink:0; display:flex; flex-direction:column; }
        #sidebar.collapsed { width:68px; }
        #sidebar.collapsed .nav-label, #sidebar.collapsed .nav-section,
        #sidebar.collapsed .logo-text, #sidebar.collapsed .user-info { display:none; }
        #sidebar.collapsed .nav-item { justify-content:center; }
        .nav-item { display:flex;align-items:center;gap:10px;padding:9px 14px;border-radius:8px;font-size:13.5px;font-weight:500;color:#94a3b8;transition:background .15s,color .15s;cursor:pointer;text-decoration:none; }
        .nav-item:hover { background:rgba(255,255,255,.07); color:#e2e8f0; }
        .nav-item.active { background:#1e40af; color:#fff; }
        .nav-item .icon { width:18px;text-align:center;font-size:15px;flex-shrink:0; }
        .stat-card { background:white;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:20px;transition:box-shadow .2s,transform .2s; }
        .stat-card:hover { box-shadow:0 6px 20px rgba(0,0,0,.1);transform:translateY(-2px); }
        .badge { display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:99px;font-size:11.5px;font-weight:600; }
        ::-webkit-scrollbar { width:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:10px; }
        .progress-bar { height:8px; border-radius:99px; background:#e2e8f0; overflow:hidden; }
        .progress-fill { height:100%; border-radius:99px; transition:width 1s ease; }
        .staff-card { background:white; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,.06); padding:20px; transition:box-shadow .2s,transform .2s; }
        .staff-card:hover { box-shadow:0 8px 24px rgba(0,0,0,.1); transform:translateY(-2px); }
    </style>
</head>
<body x-data="{ sidebarOpen: true }">
<div class="flex" style="min-height:100vh;">

    {{-- SIDEBAR --}}
    <aside id="sidebar" :class="sidebarOpen ? '' : 'collapsed'" class="flex flex-col">
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">MA</div>
            <div class="logo-text overflow-hidden">
                <div class="text-white font-bold text-sm leading-tight">Pengaduan MA</div>
                <div class="text-slate-400 text-[11px]">Helpdesk Admin</div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mb-2">Menu Utama</div>
            <a href="{{ route('helpdesk.overview') }}" class="nav-item"><i class="fa-solid fa-chart-pie icon"></i><span class="nav-label">Overview</span></a>
            <a href="{{ route('helpdesk.dashboard') }}" class="nav-item"><i class="fa-solid fa-ticket icon"></i><span class="nav-label">Semua Tiket</span></a>

            @if(in_array(auth()->user()->role, ['super-admin','admin']))
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Administrasi</div>
            <a href="{{ route('admin.users.index') }}" class="nav-item"><i class="fa-solid fa-users-gear icon"></i><span class="nav-label">Manajemen User</span></a>
            <a href="{{ route('admin.monitoring.index') }}" class="nav-item active"><i class="fa-solid fa-chart-line icon"></i><span class="nav-label">Monitoring Petugas</span></a>
            @endif

            @if(in_array(auth()->user()->role, ['super-admin','admin']))
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Konten</div>
            <a href="{{ route('admin.announcements.index') }}" class="nav-item {{ request()->is('admin/announcements*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn icon"></i><span class="nav-label">Pengumuman</span>
            </a>
            @endif

            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Lainnya</div>
            <a href="/faq" class="nav-item"><i class="fa-regular fa-lightbulb icon"></i><span class="nav-label">FAQ</span></a>
        </nav>

        <div class="px-3 py-4 border-t border-white/10">
            <div class="flex items-center gap-3 user-info">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
                <div class="overflow-hidden">
                    <div class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</div>
                    <div class="text-slate-400 text-[11px] truncate">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="nav-item w-full text-left hover:text-red-400">
                    <i class="fa-solid fa-right-from-bracket icon"></i><span class="nav-label">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-20">
            <button @click="sidebarOpen = !sidebarOpen" class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <i class="fa-solid fa-house text-xs"></i><span>/</span>
                <span class="text-slate-800 font-medium">Admin</span><span>/</span>
                <span class="text-blue-600 font-medium">Monitoring Petugas</span>
            </div>

            {{-- Period Filter --}}
            <div class="ml-auto flex items-center gap-3">
                <form action="{{ route('admin.monitoring.index') }}" method="GET" class="flex items-center gap-2">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <div class="flex bg-slate-100 rounded-lg p-0.5 text-xs font-semibold">
                        @foreach(['all' => 'Semua', 'today' => 'Hari Ini', 'week' => 'Minggu Ini', 'month' => 'Bulan Ini'] as $key => $label)
                        <button type="submit" name="period" value="{{ $key }}"
                                class="px-3 py-1.5 rounded-md transition-colors {{ $period === $key ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6 space-y-6 overflow-auto">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Monitoring Kinerja Petugas</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Pantau performa setiap petugas helpdesk secara real-time</p>
                </div>
                <span class="text-sm text-slate-500">
                    <i class="fa-regular fa-calendar mr-1"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
            </div>

            {{-- Global Stats --}}
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @foreach([
                    ['Total Petugas',   $globalStats['total_staff'],   'fa-users',              'blue'],
                    ['Total Tiket',     $globalStats['total_tickets'],  'fa-ticket',             'indigo'],
                    ['Tiket Selesai',   $globalStats['total_closed'],   'fa-circle-check',       'emerald'],
                    ['Tiket Aktif',     $globalStats['total_open'],     'fa-envelope-open',      'amber'],
                    ['Belum Ditugaskan',$globalStats['unassigned'],     'fa-circle-question',    'red'],
                ] as [$label,$val,$icon,$color])
                <div class="stat-card">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-{{ $color }}-50 flex items-center justify-center text-{{ $color }}-600">
                            <i class="fa-solid {{ $icon }}"></i>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-slate-800">{{ $val }}</div>
                            <div class="text-xs text-slate-500">{{ $label }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Top Performer Banner --}}
            @if($topPerformer)
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-5 text-white flex items-center gap-5">
                <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center text-2xl font-bold flex-shrink-0">
                    {{ strtoupper(substr($topPerformer['user']->name, 0, 2)) }}
                </div>
                <div class="flex-1">
                    <div class="text-xs font-medium text-blue-200 uppercase tracking-widest mb-1">🏆 Top Performer Periode Ini</div>
                    <div class="text-xl font-bold">{{ $topPerformer['user']->name }}</div>
                    <div class="text-blue-200 text-sm">{{ $topPerformer['user']->department ?? 'Helpdesk' }}</div>
                </div>
                <div class="text-right flex-shrink-0">
                    <div class="text-3xl font-bold">{{ $topPerformer['selesai'] }}</div>
                    <div class="text-blue-200 text-xs">tiket diselesaikan</div>
                    <div class="text-yellow-300 font-semibold text-sm mt-1">{{ $topPerformer['persen_selesai'] }}% completion rate</div>
                </div>
            </div>
            @endif

            {{-- Search --}}
            <form action="{{ route('admin.monitoring.index') }}" method="GET" class="flex items-center gap-2">
                <input type="hidden" name="period" value="{{ $period }}">
                <div class="relative flex-1 max-w-sm">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama petugas, departemen..."
                           class="pl-8 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-sm w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg font-medium hover:bg-blue-700">Cari</button>
                @if($search)<a href="{{ route('admin.monitoring.index', ['period' => $period]) }}" class="text-sm text-slate-500 hover:text-slate-700">Reset</a>@endif
            </form>

            {{-- Staff Cards Grid --}}
            @if($staffStats->isEmpty())
            <div class="bg-white rounded-2xl p-16 text-center text-slate-400 shadow-sm">
                <i class="fa-solid fa-users text-4xl text-slate-200 mb-4"></i>
                <p class="font-medium text-slate-500">Tidak ada petugas ditemukan</p>
                <a href="{{ route('admin.users.create') }}" class="mt-3 inline-block text-sm text-blue-600 hover:underline">Tambah Petugas</a>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($staffStats as $idx => $stat)
                @php
                    $persen = $stat['persen_selesai'];
                    $barColor = $persen >= 75 ? 'bg-emerald-500' : ($persen >= 50 ? 'bg-blue-500' : ($persen >= 25 ? 'bg-amber-400' : 'bg-red-400'));
                    $textColor = $persen >= 75 ? 'text-emerald-600' : ($persen >= 50 ? 'text-blue-600' : ($persen >= 25 ? 'text-amber-600' : 'text-red-500'));
                @endphp
                <div class="staff-card">
                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white font-bold text-base">
                                    {{ strtoupper(substr($stat['user']->name, 0, 2)) }}
                                </div>
                                @if($idx === 0 && $stat['selesai'] > 0)
                                <span class="absolute -top-1 -right-1 text-sm">🏆</span>
                                @endif
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800">{{ $stat['user']->name }}</div>
                                <div class="text-xs text-slate-400">{{ $stat['user']->department ?? 'Helpdesk' }}</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.monitoring.show', $stat['user']->id) }}"
                           class="text-xs text-blue-600 hover:underline font-medium whitespace-nowrap mt-1">
                            Detail <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-medium text-slate-600">Completion Rate</span>
                            <span class="text-sm font-bold {{ $textColor }}">{{ $persen }}%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill {{ $barColor }}" style="width: {{ $persen }}%"></div>
                        </div>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-3 gap-3">
                        <div class="text-center p-2.5 bg-slate-50 rounded-xl">
                            <div class="text-xl font-bold text-slate-800">{{ $stat['total'] }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Total</div>
                        </div>
                        <div class="text-center p-2.5 bg-emerald-50 rounded-xl">
                            <div class="text-xl font-bold text-emerald-700">{{ $stat['selesai'] }}</div>
                            <div class="text-[11px] text-emerald-600 mt-0.5">Selesai</div>
                        </div>
                        <div class="text-center p-2.5 bg-amber-50 rounded-xl">
                            <div class="text-xl font-bold text-amber-700">{{ $stat['belum'] }}</div>
                            <div class="text-[11px] text-amber-600 mt-0.5">Belum</div>
                        </div>
                    </div>

                    {{-- Detail Status --}}
                    <div class="mt-3 pt-3 border-t border-slate-100 space-y-1.5">
                        @foreach([
                            ['Open',        $stat['open'],       'bg-sky-100 text-sky-700'],
                            ['Perlu Balas', $stat['need_reply'], 'bg-red-100 text-red-600'],
                            ['Sudah Dijawab',$stat['answered'],  'bg-indigo-100 text-indigo-700'],
                        ] as [$lbl, $cnt, $cls])
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">{{ $lbl }}</span>
                            <span class="badge {{ $cls }} text-[10px] px-2 py-0.5">{{ $cnt }}</span>
                        </div>
                        @endforeach
                        @if($stat['avg_resolution'])
                        <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-50 mt-1">
                            <span class="text-slate-400"><i class="fa-regular fa-clock mr-1"></i> Avg. Waktu Selesai</span>
                            <span class="font-semibold text-slate-600">{{ $stat['avg_resolution'] }} jam</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </main>
    </div>
</div>
</body>
</html>
