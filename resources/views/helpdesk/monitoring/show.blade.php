<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Monitoring – {{ $staff->name }} – Pengaduan MA</title>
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
        .stat-card { background:white;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:20px; }
        .badge { display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:99px;font-size:11.5px;font-weight:600; }
        ::-webkit-scrollbar { width:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:10px; }
    </style>
</head>
<body x-data="{ sidebarOpen: true }">
<div class="flex" style="min-height:100vh;">

    <aside id="sidebar" :class="sidebarOpen ? '' : 'collapsed'" class="flex flex-col">
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">MA</div>
            <div class="logo-text overflow-hidden">
                <div class="text-white font-bold text-sm leading-tight">Pengaduan MA</div>
                <div class="text-slate-400 text-[11px]">Helpdesk Admin</div>
            </div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <a href="{{ route('helpdesk.overview') }}" class="nav-item"><i class="fa-solid fa-chart-pie icon"></i><span class="nav-label">Overview</span></a>
            <a href="{{ route('helpdesk.dashboard') }}" class="nav-item"><i class="fa-solid fa-ticket icon"></i><span class="nav-label">Semua Tiket</span></a>
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Administrasi</div>
            <a href="{{ route('admin.users.index') }}" class="nav-item"><i class="fa-solid fa-users-gear icon"></i><span class="nav-label">Manajemen User</span></a>
            <a href="{{ route('admin.monitoring.index') }}" class="nav-item active"><i class="fa-solid fa-chart-line icon"></i><span class="nav-label">Monitoring Petugas</span></a>
            @if(in_array(auth()->user()->role, ['super-admin','admin']))
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Konten</div>
            <a href="{{ route('admin.announcements.index') }}" class="nav-item"><i class="fa-solid fa-bullhorn icon"></i><span class="nav-label">Pengumuman</span></a>
            @endif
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

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-20">
            <button @click="sidebarOpen = !sidebarOpen" class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('admin.monitoring.index') }}" class="hover:text-blue-600">Monitoring</a>
                <span>/</span>
                <span class="text-blue-600 font-medium">{{ $staff->name }}</span>
            </div>

            {{-- Period --}}
            <div class="ml-auto flex items-center gap-2">
                <div class="flex bg-slate-100 rounded-lg p-0.5 text-xs font-semibold">
                    @foreach(['all' => 'Semua', 'today' => 'Hari Ini', 'week' => 'Minggu', 'month' => 'Bulan Ini'] as $key => $lbl)
                    <a href="{{ route('admin.monitoring.show', [$staff->id, 'period' => $key]) }}"
                       class="px-3 py-1.5 rounded-md transition-colors {{ $period === $key ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                        {{ $lbl }}
                    </a>
                    @endforeach
                </div>
                <a href="{{ route('admin.monitoring.index') }}"
                   class="flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-700 border border-slate-200 rounded-lg px-3 py-1.5">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Kembali
                </a>
            </div>
        </header>

        <main class="flex-1 p-6 space-y-6 overflow-auto">
            {{-- Profile Hero --}}
            <div class="bg-gradient-to-r from-slate-800 to-blue-900 rounded-2xl p-6 text-white flex items-center gap-6 flex-wrap">
                <div class="w-20 h-20 rounded-2xl bg-white/20 flex items-center justify-center text-3xl font-bold flex-shrink-0">
                    {{ strtoupper(substr($staff->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-2xl font-bold">{{ $staff->name }}</div>
                    <div class="text-slate-300 text-sm mt-1">{{ $staff->email }}</div>
                    <div class="flex items-center gap-4 mt-2 text-sm text-slate-300 flex-wrap">
                        <span><i class="fa-solid fa-building mr-1.5"></i>{{ $staff->department ?? 'Helpdesk' }}</span>
                        @if($staff->phone)<span><i class="fa-solid fa-phone mr-1.5"></i>{{ $staff->phone }}</span>@endif
                        <span><i class="fa-solid fa-calendar mr-1.5"></i>Bergabung {{ $staff->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                <div class="text-right flex-shrink-0">
                    <div class="text-4xl font-bold text-yellow-300">{{ $stats['persen_selesai'] }}%</div>
                    <div class="text-slate-300 text-sm">Completion Rate</div>
                    <div class="mt-2 h-2 w-40 bg-white/20 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-400 rounded-full" style="width: {{ $stats['persen_selesai'] }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Stats Row --}}
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
                @foreach([
                    ['Total Tiket',    $stats['total'],      'fa-ticket',          'blue'],
                    ['Selesai',        $stats['selesai'],    'fa-circle-check',    'emerald'],
                    ['Belum Selesai',  $stats['belum'],      'fa-hourglass-half',  'amber'],
                    ['Open',           $stats['open'],       'fa-envelope-open',   'sky'],
                    ['Perlu Dibalas',  $stats['need_reply'], 'fa-reply',           'red'],
                    ['Sudah Dijawab',  $stats['answered'],   'fa-check-double',    'indigo'],
                ] as [$lbl, $val, $icon, $color])
                <div class="stat-card">
                    <div class="w-9 h-9 rounded-xl bg-{{ $color }}-50 flex items-center justify-center text-{{ $color }}-600 mb-3">
                        <i class="fa-solid {{ $icon }} text-sm"></i>
                    </div>
                    <div class="text-2xl font-bold text-slate-800">{{ $val }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $lbl }}</div>
                </div>
                @endforeach
            </div>

            {{-- Chart + Recent Tickets --}}
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                {{-- Trend Chart --}}
                <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-slate-700 mb-4">Trend Kinerja 14 Hari Terakhir</h3>
                    <canvas id="trendChart" height="120"></canvas>
                </div>

                {{-- Donut --}}
                <div class="bg-white rounded-2xl shadow-sm p-5">
                    <h3 class="text-sm font-semibold text-slate-700 mb-4">Distribusi Status Tiket</h3>
                    @if($stats['total'] > 0)
                    <div class="flex justify-center">
                        <canvas id="statusDonut" width="160" height="160"></canvas>
                    </div>
                    <div class="mt-4 space-y-2">
                        @foreach([
                            ['Selesai',         $stats['selesai'],    '#10b981'],
                            ['Open',            $stats['open'],       '#3b82f6'],
                            ['Perlu Dibalas',   $stats['need_reply'], '#ef4444'],
                            ['Sudah Dijawab',   $stats['answered'],   '#6366f1'],
                        ] as [$lbl, $cnt, $clr])
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full" style="background:{{ $clr }}"></span>
                                <span class="text-slate-600">{{ $lbl }}</span>
                            </div>
                            <span class="font-semibold text-slate-700">{{ $cnt }}</span>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="flex flex-col items-center justify-center h-40 text-slate-400">
                        <i class="fa-solid fa-chart-pie text-4xl mb-3 text-slate-200"></i>
                        <p class="text-sm">Belum ada data tiket</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Recent Tickets --}}
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-700">Tiket yang Ditangani</h3>
                    <span class="text-xs text-slate-400">{{ $tickets->count() }} tiket</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">No. Tiket</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Pemohon</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Subjek</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Prioritas</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tgl. Masuk</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Diselesaikan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($recentTickets as $ticket)
                            @php
                                $statusMap = [
                                    'open'           => ['Baru',         'bg-blue-50 text-blue-700'],
                                    'customer-reply' => ['Perlu Dibalas','bg-red-50 text-red-600'],
                                    'answered'       => ['Dijawab',      'bg-indigo-50 text-indigo-700'],
                                    'closed'         => ['Selesai',      'bg-emerald-50 text-emerald-700'],
                                ];
                                $prioMap = [
                                    'urgent' => 'bg-red-100 text-red-700',
                                    'high'   => 'bg-orange-100 text-orange-700',
                                    'normal' => 'bg-yellow-100 text-yellow-700',
                                    'low'    => 'bg-green-100 text-green-700',
                                ];
                                $si = $statusMap[$ticket->status] ?? ['Unknown', 'bg-slate-100 text-slate-500'];
                                $pi = $prioMap[$ticket->priority] ?? 'bg-slate-100 text-slate-500';
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors cursor-pointer" onclick="window.location='{{ route('helpdesk.show', $ticket->id) }}'">
                                <td class="px-5 py-3 text-xs text-slate-400 font-mono">#{{ $ticket->ticket_number ?? $ticket->id }}</td>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $ticket->requester_name ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-600 max-w-[200px]"><div class="truncate">{{ $ticket->subject ?? '—' }}</div></td>
                                <td class="px-4 py-3"><span class="badge {{ $si[1] }}">{{ $si[0] }}</span></td>
                                <td class="px-4 py-3">@if($ticket->priority)<span class="badge {{ $pi }}">{{ ucfirst($ticket->priority) }}</span>@endif</td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $ticket->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $ticket->resolved_at ? $ticket->resolved_at->format('d M Y') : '—' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <i class="fa-solid fa-inbox text-3xl mb-3 block text-slate-200"></i>
                                    Belum ada tiket yang ditugaskan pada petugas ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Trend Chart
const trendDates   = {!! $dailyTrend->pluck('date')->toJson() !!};
const trendClosed  = {!! $dailyTrend->pluck('closed')->toJson() !!};
const trendReceived= {!! $dailyTrend->pluck('received')->toJson() !!};

const trendCtx = document.getElementById('trendChart');
if (trendCtx) {
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendDates,
            datasets: [
                {
                    label: 'Diselesaikan',
                    data: trendClosed,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,.08)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#10b981',
                },
                {
                    label: 'Diterima',
                    data: trendReceived,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,.08)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#3b82f6',
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 11 } } },
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
}

// Donut
const donutCtx = document.getElementById('statusDonut');
if (donutCtx) {
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Selesai','Open','Perlu Dibalas','Dijawab'],
            datasets: [{
                data: [{{ $stats['selesai'] }}, {{ $stats['open'] }}, {{ $stats['need_reply'] }}, {{ $stats['answered'] }}],
                backgroundColor: ['#10b981','#3b82f6','#ef4444','#6366f1'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { display: false } },
            animation: { animateRotate: true, duration: 600 }
        }
    });
}
</script>
</body>
</html>
