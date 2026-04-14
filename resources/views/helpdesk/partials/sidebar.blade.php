{{-- ═══════════ SHARED HELPDESK SIDEBAR ═══════════ --}}
{{-- Usage: @include('helpdesk.partials.sidebar', ['active' => 'overview|tickets|...']) --}}
<aside id="sidebar" :class="sidebarOpen ? '' : 'collapsed'" class="flex flex-col"
       style="width:256px;min-height:100vh;background:#0f172a;transition:width .25s ease;flex-shrink:0;position:sticky;top:0;height:100vh;overflow-y:auto;">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10 flex-shrink-0">
        <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">MA</div>
        <div class="logo-text overflow-hidden">
            <div class="text-white font-bold text-sm leading-tight">Pengaduan MA</div>
            <div class="text-slate-400 text-[11px]">Helpdesk Admin</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mb-2">Menu Utama</div>

        <a href="{{ route('helpdesk.overview') }}" class="nav-item {{ ($active ?? '') === 'overview' ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie icon"></i>
            <span class="nav-label">Overview</span>
        </a>

        <a href="{{ route('helpdesk.dashboard') }}" class="nav-item {{ ($active ?? '') === 'tickets' ? 'active' : '' }}">
            <i class="fa-solid fa-ticket icon"></i>
            <span class="nav-label">Semua Tiket</span>
            <span class="nav-label ml-auto bg-slate-700 text-slate-300 text-[10px] px-2 py-0.5 rounded-full">{{ $counts['all'] }}</span>
        </a>

        <a href="{{ route('helpdesk.dashboard', ['status' => 'open']) }}" class="nav-item {{ ($active ?? '') === 'open' ? 'active' : '' }}">
            <i class="fa-regular fa-envelope-open icon"></i>
            <span class="nav-label">Baru / Open</span>
            @if($counts['open'] > 0)
            <span class="nav-label ml-auto bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['open'] }}</span>
            @endif
        </a>

        <a href="{{ route('helpdesk.dashboard', ['status' => 'customer-reply']) }}" class="nav-item {{ ($active ?? '') === 'customer-reply' ? 'active' : '' }}">
            <i class="fa-solid fa-reply icon"></i>
            <span class="nav-label">Perlu Dibalas</span>
            @if($counts['customer-reply'] > 0)
            <span class="nav-label ml-auto bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['customer-reply'] }}</span>
            @endif
        </a>

        <a href="{{ route('helpdesk.dashboard', ['status' => 'answered']) }}" class="nav-item {{ ($active ?? '') === 'answered' ? 'active' : '' }}">
            <i class="fa-solid fa-check-circle icon"></i>
            <span class="nav-label">Sudah Dijawab</span>
        </a>

        <a href="{{ route('helpdesk.dashboard', ['status' => 'closed']) }}" class="nav-item {{ ($active ?? '') === 'closed' ? 'active' : '' }}">
            <i class="fa-solid fa-lock icon"></i>
            <span class="nav-label">Ditutup</span>
        </a>

        @if(in_array(auth()->user()->role, ['super-admin','admin']))
        <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Administrasi</div>
        
        <a href="{{ route('admin.users.index') }}" class="nav-item {{ ($active ?? '') === 'users' ? 'active' : '' }}">
            <i class="fa-solid fa-users-gear icon"></i>
            <span class="nav-label">Manajemen User</span>
        </a>
        <a href="{{ route('admin.monitoring.index') }}" class="nav-item {{ ($active ?? '') === 'monitoring' ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line icon"></i>
            <span class="nav-label">Monitoring Petugas</span>
        </a>

        <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Konten</div>
        <a href="{{ route('admin.announcements.index') }}" class="nav-item {{ ($active ?? '') === 'announcements' ? 'active' : '' }}">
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

    {{-- User Footer --}}
    <div class="px-3 py-4 border-t border-white/10 flex-shrink-0">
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
