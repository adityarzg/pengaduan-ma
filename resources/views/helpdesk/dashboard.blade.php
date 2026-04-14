<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helpdesk Dashboard – Pengaduan MA</title>
    <meta name="description" content="Dashboard manajemen tiket pengaduan Mahkamah Agung. Pantau, kelola, dan respon tiket dengan efisien.">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand:   { DEFAULT: '#1e40af', light: '#3b82f6', dark: '#1e3a8a' },
                        surface: '#f8fafc',
                        card:    '#ffffff',
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    boxShadow: {
                        card: '0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04)',
                        'card-hover': '0 4px 16px rgba(0,0,0,.08)',
                    }
                }
            }
        }
    </script>
    <style>
        /* ─── Layout ─────────────────────────────────── */
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }

        /* ─── Sidebar ─────────────────────────────────── */
        #sidebar {
            width: 256px; min-height: 100vh; background: #0f172a;
            transition: width .25s ease, transform .25s ease;
            flex-shrink: 0; display: flex; flex-direction: column;
        }
        #sidebar.collapsed { width: 68px; }
        #sidebar.collapsed .nav-label, #sidebar.collapsed .nav-section,
        #sidebar.collapsed .logo-text, #sidebar.collapsed .user-info { display: none; }
        #sidebar.collapsed .nav-item { justify-content: center; }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px; border-radius: 8px; font-size: 13.5px;
            font-weight: 500; color: #94a3b8;
            transition: background .15s, color .15s; cursor: pointer; text-decoration: none;
        }
        .nav-item:hover { background: rgba(255,255,255,.07); color: #e2e8f0; }
        .nav-item.active { background: #1e40af; color: #fff; }
        .nav-item .icon { width: 18px; text-align: center; font-size: 15px; flex-shrink: 0; }

        /* ─── Stat Cards ──────────────────────────────── */
        .stat-card {
            background: white; border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
            padding: 20px; transition: box-shadow .2s, transform .2s;
        }
        .stat-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,.1); transform: translateY(-2px); }

        /* ─── Table ───────────────────────────────────── */
        .ticket-row { cursor: pointer; transition: background .12s; }
        .ticket-row:hover { background: #f8fafc; }
        .ticket-row.selected-row { background: #eff6ff !important; }

        /* ─── Badge ───────────────────────────────────── */
        .badge { display: inline-flex; align-items: center; gap: 5px;
                 padding: 3px 10px; border-radius: 99px; font-size: 11.5px; font-weight: 600; }

        /* ─── Priority dot ────────────────────────────── */
        .prio-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }

        /* ─── Scrollbar ───────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* ─── Sort arrows ─────────────────────────────── */
        .sort-btn { cursor: pointer; user-select: none; white-space: nowrap; }
        .sort-btn:hover .sort-icon { color: #3b82f6; }

        /* ─── Notification badge ──────────────────────── */
        .notif-badge {
            position: absolute; top: -3px; right: -3px;
            background: #ef4444; color: white; font-size: 9px;
            width: 16px; height: 16px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-weight: 700;
        }

        /* ─── Activity feed ───────────────────────────── */
        .feed-item { border-left: 2px solid #e2e8f0; padding-left: 12px; position: relative; }
        .feed-item::before {
            content: ''; position: absolute; left: -5px; top: 5px;
            width: 8px; height: 8px; border-radius: 50%;
            background: #3b82f6; border: 2px solid white;
        }

        /* ─── Donut override ──────────────────────────── */
        #statusDonut { max-height: 160px; }
    </style>
</head>
<body x-data="{
    sidebarOpen: true,
    selectedRows: [],
    notifOpen: false,
    toggleAll(count, ids) {
        if (this.selectedRows.length === count) { this.selectedRows = []; }
        else { this.selectedRows = ids; }
    }
}">

<div class="flex" style="min-height:100vh;">

    {{-- ═══════════════════════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════════════════════ --}}
    <aside id="sidebar" :class="sidebarOpen ? '' : 'collapsed'" class="flex flex-col">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">
                MA
            </div>
            <div class="logo-text overflow-hidden">
                <div class="text-white font-bold text-sm leading-tight">Pengaduan MA</div>
                <div class="text-slate-400 text-[11px]">Helpdesk Admin</div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mb-2">Menu Utama</div>

            <a href="{{ route('helpdesk.overview') }}" id="nav-overview" class="nav-item">
                <i class="fa-solid fa-chart-pie icon"></i>
                <span class="nav-label">Overview</span>
            </a>

            <a href="{{ route('helpdesk.dashboard') }}" id="nav-tickets"
               class="nav-item {{ request('status', 'all') === 'all' && !request('search') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket icon"></i>
                <span class="nav-label">Semua Tiket</span>
                <span class="nav-label ml-auto bg-slate-700 text-slate-300 text-[10px] px-2 py-0.5 rounded-full">{{ $counts['all'] }}</span>
            </a>

            <a href="{{ route('helpdesk.dashboard', ['status' => 'open']) }}" id="nav-open"
               class="nav-item {{ request('status') === 'open' ? 'active' : '' }}">
                <i class="fa-regular fa-envelope-open icon"></i>
                <span class="nav-label">Baru / Open</span>
                @if($counts['open'] > 0)
                <span class="nav-label ml-auto bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['open'] }}</span>
                @endif
            </a>

            <a href="{{ route('helpdesk.dashboard', ['status' => 'customer-reply']) }}" id="nav-reply"
               class="nav-item {{ request('status') === 'customer-reply' ? 'active' : '' }}">
                <i class="fa-solid fa-reply icon"></i>
                <span class="nav-label">Perlu Dibalas</span>
                @if($counts['customer-reply'] > 0)
                <span class="nav-label ml-auto bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['customer-reply'] }}</span>
                @endif
            </a>

            <a href="{{ route('helpdesk.dashboard', ['status' => 'answered']) }}" id="nav-answered"
               class="nav-item {{ request('status') === 'answered' ? 'active' : '' }}">
                <i class="fa-solid fa-check-circle icon"></i>
                <span class="nav-label">Sudah Dijawab</span>
            </a>

            <a href="{{ route('helpdesk.dashboard', ['status' => 'closed']) }}" id="nav-closed"
               class="nav-item {{ request('status') === 'closed' ? 'active' : '' }}">
                <i class="fa-solid fa-lock icon"></i>
                <span class="nav-label">Ditutup</span>
            </a>

            @if(in_array(auth()->user()->role, ['super-admin','admin']))
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Administrasi</div>
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-gear icon"></i>
                <span class="nav-label">Manajemen User</span>
            </a>
            <a href="{{ route('admin.monitoring.index') }}" class="nav-item {{ request()->is('admin/monitoring*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line icon"></i>
                <span class="nav-label">Monitoring Petugas</span>
            </a>
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Konten</div>
            <a href="{{ route('admin.announcements.index') }}" class="nav-item {{ request()->is('admin/announcements*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn icon"></i>
                <span class="nav-label">Pengumuman</span>
            </a>
            @endif

            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Lainnya</div>

            <a href="/faq" class="nav-item">
                <i class="fa-regular fa-lightbulb icon"></i>
                <span class="nav-label">FAQ</span>
            </a>
            <a href="/syarat" class="nav-item">
                <i class="fa-solid fa-file-lines icon"></i>
                <span class="nav-label">Syarat & Ketentuan</span>
            </a>
        </nav>

        <!-- User Footer -->
        <div class="px-3 py-4 border-t border-white/10">
            <div class="flex items-center gap-3 user-info">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-white text-xs font-semibold truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="text-slate-400 text-[11px] truncate">{{ auth()->user()->email ?? '' }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="nav-item w-full text-left hover:text-red-400">
                    <i class="fa-solid fa-right-from-bracket icon"></i>
                    <span class="nav-label">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ═══════════════════════════════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- ── Top Bar ── --}}
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-20">
            <!-- Sidebar toggle -->
            <button @click="sidebarOpen = !sidebarOpen"
                    class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>

            <!-- Breadcrumb -->
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <i class="fa-solid fa-house text-xs"></i>
                <span>/</span>
                <span class="text-slate-800 font-medium">Helpdesk</span>
                <span>/</span>
                <span class="text-blue-600 font-medium">Dashboard</span>
            </div>

            <div class="ml-auto flex items-center gap-3">
                <!-- Global search -->
                <form action="{{ route('helpdesk.dashboard') }}" method="GET" class="relative">
                    <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                    <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari tiket, nama, email..."
                           class="pl-8 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm w-64 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </form>

                <!-- Notification bell -->
                <div class="relative" @click.outside="notifOpen = false">
                    <button @click="notifOpen = !notifOpen"
                            class="relative w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 transition-colors">
                        <i class="fa-regular fa-bell text-sm"></i>
                        @if($counts['customer-reply'] > 0)
                        <span class="notif-badge">{{ $counts['customer-reply'] }}</span>
                        @endif
                    </button>
                    <!-- Dropdown -->
                    <div x-show="notifOpen" x-transition
                         class="absolute right-0 top-11 w-80 bg-white rounded-xl shadow-xl border border-slate-100 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100 flex justify-between items-center">
                            <span class="font-semibold text-sm text-slate-800">Notifikasi</span>
                            <span class="text-xs text-blue-600 cursor-pointer">Tandai semua dibaca</span>
                        </div>
                        @forelse($recentTickets as $rt)
                        <a href="{{ route('helpdesk.show', $rt->id) }}"
                           class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 border-b border-slate-50 transition-colors">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xs font-bold flex-shrink-0 mt-0.5">
                                {{ strtoupper(substr($rt->requester_name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-slate-800 truncate">{{ $rt->requester_name ?? 'Pemohon' }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $rt->subject ?? 'Tanpa judul' }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($rt->updated_at)->diffForHumans() }}</p>
                            </div>
                        </a>
                        @empty
                        <div class="px-4 py-6 text-center text-sm text-slate-400">Tidak ada notifikasi baru</div>
                        @endforelse
                    </div>
                </div>

                <!-- New ticket button -->
                <a href="{{ route('tickets.create') }}"
                   class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Tiket Baru</span>
                </a>
            </div>
        </header>

        {{-- ── Page Content ── --}}
        <main class="flex-1 p-6 space-y-6 overflow-auto">

            {{-- ── Page Title ── --}}
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Dashboard Helpdesk</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Manajemen tiket pengaduan Badan Urusan Administrasi MA</p>
                </div>
                <div class="text-sm text-slate-500">
                    <i class="fa-regular fa-calendar mr-1"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════════
                 STAT CARDS
            ══════════════════════════════════════════════════════════ --}}
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
                <!-- Total Tiket -->
                <a href="{{ route('helpdesk.dashboard') }}" class="stat-card group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-ticket text-sm"></i>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">Total</span>
                    </div>
                    <div class="text-2xl font-bold text-slate-800">{{ $counts['all'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">Semua Tiket</div>
                </a>

                <!-- Open -->
                <a href="{{ route('helpdesk.dashboard', ['status' => 'open']) }}" class="stat-card group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 flex items-center justify-center text-sky-600 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                            <i class="fa-regular fa-envelope-open text-sm"></i>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">Open</span>
                    </div>
                    <div class="text-2xl font-bold text-slate-800">{{ $counts['open'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">Belum ditangani</div>
                </a>

                <!-- Perlu Dibalas -->
                <a href="{{ route('helpdesk.dashboard', ['status' => 'customer-reply']) }}" class="stat-card group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-500 group-hover:bg-red-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-circle-exclamation text-sm"></i>
                        </div>
                        <span class="text-xs text-red-400 font-medium">Urgent</span>
                    </div>
                    <div class="text-2xl font-bold text-slate-800">{{ $counts['customer-reply'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">Perlu Dibalas</div>
                </a>

                <!-- Dijawab -->
                <a href="{{ route('helpdesk.dashboard', ['status' => 'answered']) }}" class="stat-card group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-check text-sm"></i>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">Answered</span>
                    </div>
                    <div class="text-2xl font-bold text-slate-800">{{ $counts['answered'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">Sudah Dijawab</div>
                </a>

                <!-- Closed -->
                <a href="{{ route('helpdesk.dashboard', ['status' => 'closed']) }}" class="stat-card group block">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-500 group-hover:bg-slate-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">Closed</span>
                    </div>
                    <div class="text-2xl font-bold text-slate-800">{{ $counts['closed'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">Ditutup</div>
                </a>

                <!-- Today -->
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                            <i class="fa-regular fa-calendar-plus text-sm"></i>
                        </div>
                        <span class="text-xs text-amber-500 font-medium">Hari ini</span>
                    </div>
                    <div class="text-2xl font-bold text-slate-800">{{ $counts['today'] }}</div>
                    <div class="text-xs text-slate-500 mt-1">Tiket Masuk Baru</div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════════════════════
                 LOWER SECTION: Table + Sidebar Widgets
            ══════════════════════════════════════════════════════════ --}}
            <div class="flex gap-6 items-start">

                {{-- ── MAIN TABLE PANEL ── --}}
                <div class="flex-1 min-w-0 bg-white rounded-2xl shadow-card overflow-hidden">

                    {{-- Table Toolbar --}}
                    <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3 flex-wrap">
                            <!-- Status Tabs -->
                            <div class="flex bg-slate-100 rounded-lg p-0.5 text-xs font-semibold">
                                @foreach(['all' => 'Semua', 'open' => 'Open', 'customer-reply' => 'Perlu Balas', 'answered' => 'Dijawab', 'closed' => 'Ditutup'] as $key => $label)
                                <a href="{{ route('helpdesk.dashboard', ['status' => $key, 'search' => request('search'), 'priority' => request('priority')]) }}"
                                   class="px-3 py-1.5 rounded-md transition-colors
                                          {{ ($status === $key || ($key === 'all' && $status === 'all')) ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                                    {{ $label }}
                                </a>
                                @endforeach
                            </div>

                            <!-- Priority Filter -->
                            <form action="{{ route('helpdesk.dashboard') }}" method="GET" id="priority-form">
                                <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                                <input type="hidden" name="search" value="{{ request('search') }}">
                                <input type="hidden" name="sort" value="{{ $sort }}">
                                <input type="hidden" name="direction" value="{{ $direction }}">
                                <select name="priority" onchange="document.getElementById('priority-form').submit()"
                                        class="text-xs border border-slate-200 rounded-lg px-3 py-1.5 text-slate-600 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                    <option value="" {{ !request('priority') ? 'selected' : '' }}>Semua Prioritas</option>
                                    <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>🔴 Urgent</option>
                                    <option value="high"   {{ request('priority') === 'high'   ? 'selected' : '' }}>🟠 High</option>
                                    <option value="normal" {{ request('priority') === 'normal' ? 'selected' : '' }}>🟡 Normal</option>
                                    <option value="low"    {{ request('priority') === 'low'    ? 'selected' : '' }}>🟢 Low</option>
                                </select>
                            </form>
                        </div>

                        <!-- Bulk Actions (conditionally shown) -->
                        <div class="flex items-center gap-2">
                            <div x-show="selectedRows.length > 0" x-transition class="flex items-center gap-2">
                                <span class="text-xs text-slate-500 font-medium" x-text="selectedRows.length + ' tiket dipilih'"></span>
                                <button class="text-xs bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg font-medium transition-colors">
                                    <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                                </button>
                            </div>
                            <a href="{{ route('tickets.create') }}"
                               class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                <i class="fa-solid fa-plus"></i> Tambah Tiket
                            </a>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="px-5 py-3 w-10">
                                        <input type="checkbox" class="rounded border-slate-300 text-blue-600 w-4 h-4 cursor-pointer"
                                               @click="toggleAll({{ $tickets->count() }}, {{ $tickets->pluck('id') }})">
                                    </th>
                                    @php
                                        $cols = [
                                            'requester_name' => 'Pemohon',
                                            'status'         => 'Status',
                                            'priority'       => 'Prioritas',
                                            'category'       => 'Kategori',
                                            'created_at'     => 'Tgl. Masuk',
                                            'updated_at'     => 'Update'
                                        ];
                                    @endphp
                                    @foreach($cols as $col => $label)
                                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        @if(in_array($col, ['requester_name','created_at','updated_at','status','priority']))
                                        <a href="{{ route('helpdesk.dashboard', array_merge(request()->all(), ['sort' => $col, 'direction' => ($sort === $col && $direction === 'asc') ? 'desc' : 'asc'])) }}"
                                           class="sort-btn flex items-center gap-1 hover:text-blue-600 transition-colors">
                                            {{ $label }}
                                            <i class="fa-solid sort-icon text-slate-300 text-[10px]
                                               {{ $sort === $col ? ($direction === 'asc' ? 'fa-sort-up text-blue-500' : 'fa-sort-down text-blue-500') : 'fa-sort' }}"></i>
                                        </a>
                                        @else
                                        {{ $label }}
                                        @endif
                                    </th>
                                    @endforeach
                                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Subjek</th>
                                    <th class="px-4 py-3 w-16"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($tickets as $ticket)
                                @php
                                    $statusMap = [
                                        'open'           => ['Baru',          'bg-blue-50 text-blue-700',   'bg-blue-500'],
                                        'customer-reply' => ['Perlu Dibalas', 'bg-red-50 text-red-600',     'bg-red-500'],
                                        'answered'       => ['Dijawab',       'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
                                        'closed'         => ['Ditutup',       'bg-slate-100 text-slate-600','bg-slate-400'],
                                    ];
                                    $prioMap = [
                                        'urgent' => ['bg-red-100 text-red-700',    'bg-red-500'],
                                        'high'   => ['bg-orange-100 text-orange-700','bg-orange-400'],
                                        'normal' => ['bg-yellow-100 text-yellow-700','bg-yellow-400'],
                                        'low'    => ['bg-green-100 text-green-700', 'bg-green-500'],
                                    ];
                                    $si = $statusMap[$ticket->status] ?? ['Unknown', 'bg-slate-100 text-slate-500', 'bg-slate-400'];
                                    $pi = $prioMap[$ticket->priority]  ?? ['bg-slate-100 text-slate-500', 'bg-slate-400'];
                                    $avatarUrl = 'https://i.pravatar.cc/150?u=' . $ticket->id;
                                @endphp
                                <tr class="ticket-row group"
                                    :class="selectedRows.includes({{ $ticket->id }}) ? 'selected-row' : ''"
                                    @click="window.location.href = '{{ route('helpdesk.show', $ticket->id) }}'">

                                    <!-- Checkbox -->
                                    <td class="px-5 py-3.5" @click.stop>
                                        <input type="checkbox" value="{{ $ticket->id }}" x-model="selectedRows"
                                               class="rounded border-slate-300 text-blue-600 w-4 h-4 cursor-pointer">
                                    </td>

                                    <!-- Pemohon -->
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $avatarUrl }}" alt="{{ $ticket->requester_name }}"
                                                 class="w-8 h-8 rounded-full object-cover border border-slate-100 flex-shrink-0">
                                            <div>
                                                <div class="font-semibold text-slate-800 text-sm leading-tight">{{ $ticket->requester_name ?? 'Anonim' }}</div>
                                                <div class="text-xs text-slate-400">{{ $ticket->requester_email ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-3.5">
                                        <span class="badge {{ $si[1] }}">
                                            <span class="prio-dot {{ $si[2] }}"></span>
                                            {{ $si[0] }}
                                        </span>
                                    </td>

                                    <!-- Prioritas -->
                                    <td class="px-4 py-3.5">
                                        @if($ticket->priority)
                                        <span class="badge {{ $pi[0] }}">
                                            <span class="prio-dot {{ $pi[1] }}"></span>
                                            {{ ucfirst($ticket->priority) }}
                                        </span>
                                        @else
                                        <span class="text-slate-400 text-xs">—</span>
                                        @endif
                                    </td>

                                    <!-- Kategori -->
                                    <td class="px-4 py-3.5 text-sm text-slate-600">
                                        @if($ticket->category)
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-solid fa-shapes text-slate-400 text-xs"></i>
                                            {{ $ticket->category->name }}
                                        </span>
                                        @else
                                        <span class="text-slate-400">Umum</span>
                                        @endif
                                    </td>

                                    <!-- Tgl. Masuk -->
                                    <td class="px-4 py-3.5 text-sm text-slate-600 whitespace-nowrap">
                                        {{ $ticket->created_at->format('d M Y') }}
                                    </td>

                                    <!-- Update -->
                                    <td class="px-4 py-3.5 text-xs text-slate-400 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($ticket->updated_at)->diffForHumans() }}
                                    </td>

                                    <!-- Subjek -->
                                    <td class="px-4 py-3.5 text-sm text-slate-600 max-w-[200px]">
                                        <div class="truncate">{{ $ticket->subject ?? '(tanpa judul)' }}</div>
                                        @if($ticket->ticket_number)
                                        <div class="text-xs text-slate-400">#{{ $ticket->ticket_number }}</div>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-3.5" @click.stop>
                                        <div class="opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-1">
                                            <a href="{{ route('helpdesk.show', $ticket->id) }}"
                                               title="Lihat Detail"
                                               class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-colors">
                                                <i class="fa-solid fa-eye text-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 text-slate-400">
                                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                                <i class="fa-solid fa-inbox text-2xl text-slate-300"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-600">Tidak ada tiket ditemukan</p>
                                                <p class="text-sm mt-1">Coba ubah filter atau kata kunci pencarian</p>
                                            </div>
                                            <a href="{{ route('helpdesk.dashboard') }}"
                                               class="mt-2 text-sm text-blue-600 hover:underline">Reset Filter</a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="px-5 py-4 border-t border-slate-100 flex items-center justify-between text-sm">
                        <span class="text-slate-500">
                            Menampilkan {{ $tickets->firstItem() ?? 0 }}–{{ $tickets->lastItem() ?? 0 }}
                            dari <strong class="text-slate-700">{{ $tickets->total() }}</strong> tiket
                        </span>
                        <div class="pagination-wrapper">
                            {{ $tickets->links('pagination::tailwind') }}
                        </div>
                    </div>
                </div>

                {{-- ── RIGHT WIDGETS ── --}}
                <div class="w-72 flex-shrink-0 space-y-4">

                    {{-- Donut Chart: Status --}}
                    <div class="bg-white rounded-2xl shadow-card p-5">
                        <h3 class="text-sm font-semibold text-slate-700 mb-4">Distribusi Status</h3>
                        <div class="flex justify-center">
                            <canvas id="statusDonut" width="160" height="160"></canvas>
                        </div>
                        <div class="mt-4 space-y-2">
                            @foreach([
                                ['Open',       $counts['open'],           '#3b82f6'],
                                ['Perlu Balas',$counts['customer-reply'], '#ef4444'],
                                ['Dijawab',    $counts['answered'],        '#10b981'],
                                ['Ditutup',    $counts['closed'],          '#94a3b8'],
                            ] as [$label, $count, $color])
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full" style="background:{{ $color }}"></span>
                                    <span class="text-slate-600">{{ $label }}</span>
                                </div>
                                <span class="font-semibold text-slate-700">{{ $count }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Priority Overview --}}
                    <div class="bg-white rounded-2xl shadow-card p-5">
                        <h3 class="text-sm font-semibold text-slate-700 mb-4">Prioritas (Aktif)</h3>
                        <div class="space-y-3">
                            @foreach([
                                ['Urgent', $priorityCounts['urgent'], 'bg-red-500',    'bg-red-50 text-red-700'],
                                ['High',   $priorityCounts['high'],   'bg-orange-400', 'bg-orange-50 text-orange-700'],
                                ['Normal', $priorityCounts['normal'], 'bg-yellow-400', 'bg-yellow-50 text-yellow-700'],
                                ['Low',    $priorityCounts['low'],    'bg-green-500',  'bg-green-50 text-green-700'],
                            ] as [$label, $count, $bar, $badge])
                            @php $total = max(array_sum($priorityCounts), 1); @endphp
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-medium text-slate-600">{{ $label }}</span>
                                    <span class="badge {{ $badge }} text-[10px] px-2 py-0.5">{{ $count }}</span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $bar }} rounded-full transition-all duration-500"
                                         style="width: {{ $total > 0 ? round($count / $total * 100) : 0 }}%"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Recent Activity Feed --}}
                    <div class="bg-white rounded-2xl shadow-card p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-semibold text-slate-700">Aktivitas Terbaru</h3>
                            <a href="{{ route('helpdesk.dashboard') }}" class="text-xs text-blue-600 hover:underline">Lihat semua</a>
                        </div>
                        <div class="space-y-4">
                            @forelse($recentTickets as $rt)
                            @php
                                $rtStatus = $statusMap[$rt->status] ?? ['Unknown', 'bg-slate-100 text-slate-500', 'bg-slate-400'];
                            @endphp
                            <div class="feed-item pb-4">
                                <p class="text-xs font-semibold text-slate-700 leading-tight truncate">
                                    {{ $rt->requester_name ?? 'Pemohon' }}
                                </p>
                                <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $rt->subject ?? 'Tanpa judul' }}</p>
                                <div class="flex items-center gap-2 mt-1.5">
                                    <span class="badge {{ $rtStatus[1] }} text-[10px] px-1.5 py-0.5">{{ $rtStatus[0] }}</span>
                                    <span class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($rt->updated_at)->diffForHumans() }}</span>
                                </div>
                            </div>
                            @empty
                            <p class="text-xs text-slate-400">Belum ada aktivitas.</p>
                            @endforelse
                        </div>
                    </div>

                </div>{{-- /right widgets --}}
            </div>{{-- /lower section --}}
        </main>{{-- /page content --}}
    </div>{{-- /main --}}
</div>{{-- /flex wrapper --}}

<script>
// ─── Donut Chart ──────────────────────────────────────────
const ctx = document.getElementById('statusDonut');
if (ctx) {
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Open', 'Perlu Balas', 'Dijawab', 'Ditutup'],
            datasets: [{
                data: [
                    {{ $counts['open'] }},
                    {{ $counts['customer-reply'] }},
                    {{ $counts['answered'] }},
                    {{ $counts['closed'] }}
                ],
                backgroundColor: ['#3b82f6','#ef4444','#10b981','#94a3b8'],
                borderWidth: 0,
                hoverOffset: 6,
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.label}: ${ctx.raw} tiket`
                    }
                }
            },
            animation: { animateRotate: true, duration: 600 }
        }
    });
}
</script>
</body>
</html>
