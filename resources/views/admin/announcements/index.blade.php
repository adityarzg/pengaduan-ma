<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengumuman – Admin Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } } }</script>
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
        ::-webkit-scrollbar { width: 5px; } ::-webkit-scrollbar-track { background: transparent; } ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body x-data="{ sidebarOpen: true }">
<div class="flex" style="min-height:100vh;">

    {{-- SIDEBAR --}}
    <aside id="sidebar" :class="sidebarOpen ? '' : 'collapsed'" class="flex flex-col" style="position:sticky;top:0;height:100vh;overflow-y:auto;">
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10 flex-shrink-0">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">MA</div>
            <div class="logo-text"><div class="text-white font-bold text-sm">Pengaduan MA</div><div class="text-slate-400 text-[11px]">Admin Panel</div></div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mb-2">Menu Utama</div>
            <a href="{{ route('helpdesk.overview') }}" class="nav-item"><i class="fa-solid fa-chart-pie icon"></i><span class="nav-label">Overview</span></a>
            <a href="{{ route('helpdesk.dashboard') }}" class="nav-item"><i class="fa-solid fa-ticket icon"></i><span class="nav-label">Semua Tiket</span></a>
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Konten</div>
            <a href="{{ route('admin.announcements.index') }}" class="nav-item active"><i class="fa-solid fa-bullhorn icon"></i><span class="nav-label">Pengumuman</span></a>
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Lainnya</div>
            <a href="/faq" class="nav-item"><i class="fa-regular fa-lightbulb icon"></i><span class="nav-label">FAQ</span></a>
            <a href="/syarat" class="nav-item"><i class="fa-solid fa-file-lines icon"></i><span class="nav-label">Syarat & Ketentuan</span></a>
        </nav>
        <div class="px-3 py-4 border-t border-white/10 flex-shrink-0">
            <div class="flex items-center gap-3 user-info">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
                <div class="overflow-hidden"><div class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</div><div class="text-slate-400 text-[11px]">Admin</div></div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">@csrf
                <button type="submit" class="nav-item w-full text-left hover:text-red-400"><i class="fa-solid fa-right-from-bracket icon"></i><span class="nav-label">Logout</span></button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-20">
            <button @click="sidebarOpen = !sidebarOpen" class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <i class="fa-solid fa-house text-xs"></i><span>/</span>
                <a href="{{ route('helpdesk.dashboard') }}" class="hover:text-blue-600">Admin</a><span>/</span>
                <span class="text-slate-800 font-medium">Manajemen Pengumuman</span>
            </div>
            <div class="ml-auto">
                <a href="{{ route('admin.announcements.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
                    <i class="fa-solid fa-plus text-xs"></i> Buat Pengumuman
                </a>
            </div>
        </header>

        <main class="p-6 space-y-5">

            {{-- Flash --}}
            @if(session('success'))
            <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl">
                <i class="fa-solid fa-circle-check text-base flex-shrink-0"></i> {{ session('success') }}
            </div>
            @endif

            {{-- Header Stats --}}
            <div class="grid sm:grid-cols-3 gap-4">
                @php
                    $total    = \App\Models\Announcement::count();
                    $active   = \App\Models\Announcement::where('is_active', true)->count();
                    $inactive = $total - $active;
                @endphp
                @foreach([
                    ['fa-bullhorn',    'Total Pengumuman', $total,    'bg-blue-50 text-blue-600'],
                    ['fa-eye',         'Aktif/Publik',     $active,   'bg-emerald-50 text-emerald-600'],
                    ['fa-eye-slash',   'Nonaktif',         $inactive, 'bg-slate-50 text-slate-500'],
                ] as [$icon, $label, $val, $cls])
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl {{ $cls }} flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid {{ $icon }} text-lg"></i>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-slate-800">{{ $val }}</div>
                        <div class="text-xs text-slate-400 font-medium">{{ $label }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Table --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-list text-blue-500"></i> Daftar Pengumuman
                    </h2>
                    <span class="text-xs text-slate-400">{{ $announcements->total() }} total pengumuman</span>
                </div>

                @if($announcements->isEmpty())
                <div class="py-16 text-center text-slate-400">
                    <i class="fa-regular fa-folder-open text-4xl mb-3 block"></i>
                    <p class="font-semibold">Belum ada pengumuman</p>
                    <a href="{{ route('admin.announcements.create') }}" class="mt-3 inline-flex items-center gap-1.5 text-sm text-blue-600 hover:underline font-semibold">
                        <i class="fa-solid fa-plus text-xs"></i> Buat Pengumuman Pertama
                    </a>
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="text-left px-6 py-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Judul</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Tanggal Publikasi</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Dibuat</th>
                                <th class="text-center px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($announcements as $a)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800 max-w-xs truncate">{{ $a->title ?? '(tanpa judul)' }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5 max-w-xs truncate">{{ strip_tags($a->content) }}</div>
                                </td>
                                <td class="px-4 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $a->published_at ? $a->published_at->format('d M Y, H:i') : '–' }}
                                </td>
                                <td class="px-4 py-4">
                                    @if($a->is_active)
                                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-500 text-xs font-bold px-3 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Nonaktif
                                    </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-slate-500 text-xs whitespace-nowrap">
                                    {{ $a->created_at->diffForHumans() }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- Toggle aktif --}}
                                        <form action="{{ route('admin.announcements.toggle', $a->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" title="{{ $a->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                    class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors
                                                           {{ $a->is_active ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' : 'bg-slate-50 text-slate-400 hover:bg-slate-100' }}">
                                                <i class="fa-solid {{ $a->is_active ? 'fa-eye' : 'fa-eye-slash' }} text-xs"></i>
                                            </button>
                                        </form>
                                        {{-- Edit --}}
                                        <a href="{{ route('admin.announcements.edit', $a->id) }}"
                                           class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors"
                                           title="Edit">
                                            <i class="fa-solid fa-pen text-xs"></i>
                                        </a>
                                        {{-- Hapus --}}
                                        <form action="{{ route('admin.announcements.destroy', $a->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                    class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center transition-colors">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($announcements->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $announcements->links('pagination::tailwind') }}
                </div>
                @endif
                @endif
            </div>
        </main>
    </div>
</div>
</body>
</html>
