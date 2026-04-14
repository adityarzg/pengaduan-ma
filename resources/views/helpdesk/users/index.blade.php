<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User – Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }
        #sidebar { width:256px; min-height:100vh; background:#0f172a; transition:width .25s ease; flex-shrink:0; display:flex; flex-direction:column; }
        #sidebar.collapsed { width:68px; }
        #sidebar.collapsed .nav-label, #sidebar.collapsed .nav-section,
        #sidebar.collapsed .logo-text, #sidebar.collapsed .user-info { display:none; }
        #sidebar.collapsed .nav-item { justify-content:center; }
        .nav-item { display:flex;align-items:center;gap:10px;padding:9px 14px;border-radius:8px;font-size:13.5px;font-weight:500;color:#94a3b8;transition:background .15s,color .15s;cursor:pointer;text-decoration:none; }
        .nav-item:hover { background:rgba(255,255,255,.07); color:#e2e8f0; }
        .nav-item.active { background:#1e40af; color:#fff; }
        .nav-item .icon { width:18px;text-align:center;font-size:15px;flex-shrink:0; }
        .stat-card { background:white;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.06);padding:20px;transition:box-shadow .2s,transform .2s; }
        .stat-card:hover { box-shadow:0 6px 20px rgba(0,0,0,.1); }
        .badge { display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:99px;font-size:11.5px;font-weight:600; }
        ::-webkit-scrollbar { width:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:10px; }
        /* SweetAlert2 Custom */
        .swal2-popup { border-radius: 20px !important; font-family: 'Inter', sans-serif !important; }
        .swal2-confirm { border-radius: 10px !important; font-weight: 600 !important; font-size: 13px !important; }
        .swal2-cancel  { border-radius: 10px !important; font-weight: 600 !important; font-size: 13px !important; }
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
            <a href="{{ route('admin.users.index') }}" class="nav-item active"><i class="fa-solid fa-users-gear icon"></i><span class="nav-label">Manajemen User</span></a>
            <a href="{{ route('admin.monitoring.index') }}" class="nav-item"><i class="fa-solid fa-chart-line icon"></i><span class="nav-label">Monitoring Petugas</span></a>
            @endif

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'super-admin')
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
            <form action="{{ route('logout') }}" method="POST" class="mt-3" id="logoutFormUsers">
                @csrf
                <button type="button" onclick="confirmLogoutUser()" class="nav-item w-full text-left hover:text-red-400">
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
                <span class="text-blue-600 font-medium">Manajemen User</span>
            </div>
            <div class="ml-auto flex items-center gap-3">
                <a href="{{ route('admin.users.create') }}"
                   class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                    <i class="fa-solid fa-plus text-xs"></i> Tambah User
                </a>
            </div>
        </header>

        <main class="flex-1 p-6 space-y-6 overflow-auto">
            {{-- Header --}}
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Manajemen Akun Pengguna</h1>
                    <p class="text-sm text-slate-500 mt-0.5">Kelola akun admin dan petugas helpdesk</p>
                </div>
            </div>

            {{-- Alert --}}
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
            @endif

            {{-- Role Stats --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach([
                    ['Semua User','all',$roleCounts['all'],'fa-users','blue'],
                    ['Super Admin','super-admin',$roleCounts['super-admin'],'fa-user-shield','violet'],
                    ['Admin','admin',$roleCounts['admin'],'fa-user-tie','indigo'],
                    ['Petugas / Staff','staff',$roleCounts['staff'],'fa-user-headset','cyan'],
                ] as [$label,$key,$count,$icon,$color])
                <a href="{{ route('admin.users.index', ['role' => $key === 'all' ? '' : $key]) }}"
                   class="stat-card block {{ request('role') === $key || ($key === 'all' && !request('role')) ? 'ring-2 ring-blue-400' : '' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-{{ $color }}-50 flex items-center justify-center text-{{ $color }}-600">
                            <i class="fa-solid {{ $icon }}"></i>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-slate-800">{{ $count }}</div>
                            <div class="text-xs text-slate-500">{{ $label }}</div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            {{-- Table Card --}}
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                {{-- Toolbar --}}
                <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center gap-2">
                        <input type="hidden" name="role" value="{{ request('role') }}">
                        <div class="relative">
                            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, departemen..."
                                   class="pl-8 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm w-72 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <button type="submit" class="px-3 py-2 bg-blue-600 text-white text-sm rounded-lg font-medium hover:bg-blue-700">Cari</button>
                        @if($search)
                        <a href="{{ route('admin.users.index', ['role' => request('role')]) }}" class="text-sm text-slate-500 hover:text-slate-700">Reset</a>
                        @endif
                    </form>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Role</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Dept.</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Dibuat</th>
                                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($users as $user)
                            @php
                                $roleColors = [
                                    'super-admin' => 'bg-violet-100 text-violet-700',
                                    'admin'       => 'bg-indigo-100 text-indigo-700',
                                    'staff'       => 'bg-cyan-100 text-cyan-700',
                                ];
                                $rc = $roleColors[$user->role] ?? 'bg-slate-100 text-slate-600';
                                $roleLabel = ['super-admin' => 'Super Admin', 'admin' => 'Admin', 'staff' => 'Petugas'][$user->role] ?? ucfirst($user->role);
                                $isSelf = $user->id === auth()->id();
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ $user->name }}
                                                @if($isSelf)<span class="text-[10px] text-blue-600 ml-1">(Anda)</span>@endif
                                            </div>
                                            <div class="text-xs text-slate-400">{{ $user->phone ?? '–' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600">{{ $user->email }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="badge {{ $rc }}">{{ $roleLabel }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-slate-500 text-xs">{{ $user->department ?? '—' }}</td>
                                <td class="px-4 py-3.5">
                                    @if($user->is_active ?? true)
                                    <span class="badge bg-emerald-50 text-emerald-700"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span> Aktif</span>
                                    @else
                                    <span class="badge bg-slate-100 text-slate-500"><span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span> Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-400">{{ $user->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-colors"
                                           title="Edit">
                                            <i class="fa-solid fa-pen text-xs"></i>
                                        </a>

                                        @if(!$isSelf)
                                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="w-7 h-7 rounded-lg {{ ($user->is_active ?? true) ? 'bg-amber-50 text-amber-600 hover:bg-amber-500' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-500' }} hover:text-white flex items-center justify-center transition-colors"
                                                    title="{{ ($user->is_active ?? true) ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="fa-solid {{ ($user->is_active ?? true) ? 'fa-user-slash' : 'fa-user-check' }} text-xs"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              class="swal-delete-form"
                                              data-name="{{ $user->name }}">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmDelete(this)"
                                                    class="w-7 h-7 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-colors"
                                                    title="Hapus">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-16 text-center">
                                    <div class="flex flex-col items-center gap-3 text-slate-400">
                                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                            <i class="fa-solid fa-users text-2xl text-slate-300"></i>
                                        </div>
                                        <p class="font-medium text-slate-600">Tidak ada pengguna ditemukan</p>
                                        <a href="{{ route('admin.users.create') }}" class="text-sm text-blue-600 hover:underline">Tambah User Baru</a>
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
                        Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari <strong>{{ $users->total() }}</strong> user
                    </span>
                    <div>{{ $users->links('pagination::tailwind') }}</div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// ─── Konfirmasi Hapus User ────────────────────────────────────────────────────
function confirmDelete(btn) {
    const form = btn.closest('form');
    const name = form.dataset.name || 'pengguna ini';
    Swal.fire({
        title: 'Hapus Akun?',
        html: `<p style="color:#64748b;font-size:14px;">Akun <strong style="color:#0f172a;">${name}</strong> akan dihapus secara permanen dan tidak bisa dipulihkan.</p>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-trash" style="margin-right:6px;"></i>Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
            btn.disabled = true;
            form.submit();
        }
    });
}

// ─── Konfirmasi Logout ────────────────────────────────────────────────────────
function confirmLogoutUser() {
    Swal.fire({
        title: 'Keluar dari Sistem?',
        text: 'Anda akan logout dari panel helpdesk.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-right-from-bracket" style="margin-right:6px;"></i>Ya, Logout',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logoutFormUsers').submit();
        }
    });
}

// ─── Flash Toast ──────────────────────────────────────────────────────────────
@if(session('success'))
Swal.fire({
    toast: true, position: 'top-end', icon: 'success',
    title: '{{ addslashes(session('success')) }}',
    showConfirmButton: false, timer: 3500, timerProgressBar: true,
});
@endif
@if(session('error'))
Swal.fire({
    toast: true, position: 'top-end', icon: 'error',
    title: '{{ addslashes(session('error')) }}',
    showConfirmButton: false, timer: 4000, timerProgressBar: true,
});
@endif
</script>
</body>
</html>
