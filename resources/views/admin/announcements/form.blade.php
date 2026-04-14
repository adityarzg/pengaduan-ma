<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $announcement ? 'Edit' : 'Buat' }} Pengumuman – Admin Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- SimpleMDE (Markdown / rich text editor) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.css">
    <script src="https://cdn.jsdelivr.net/simplemde/latest/simplemde.min.js"></script>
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
        .field-label { @apply block text-xs font-semibold text-slate-600 mb-1.5; }
        .CodeMirror { min-height: 280px; font-size: 14px; }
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
                <a href="{{ route('admin.announcements.index') }}" class="hover:text-blue-600">Pengumuman</a><span>/</span>
                <span class="text-slate-800 font-medium">{{ $announcement ? 'Edit' : 'Buat Baru' }}</span>
            </div>
            <div class="ml-auto">
                <a href="{{ route('admin.announcements.index') }}"
                   class="inline-flex items-center gap-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
                </a>
            </div>
        </header>

        <main class="p-6">
            <div class="max-w-3xl mx-auto">

                {{-- Page title --}}
                <div class="mb-6">
                    <h1 class="text-xl font-extrabold text-slate-900">
                        {{ $announcement ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}
                    </h1>
                    <p class="text-slate-500 text-sm mt-1">
                        Pengumuman yang aktif akan langsung tampil di halaman utama website.
                    </p>
                </div>

                {{-- Errors --}}
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3.5 rounded-xl mb-6">
                    <div class="font-semibold mb-2 flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Terdapat kesalahan:</div>
                    <ul class="space-y-1 list-disc list-inside text-red-600">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
                @endif

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
                    <form action="{{ $announcement ? route('admin.announcements.update', $announcement->id) : route('admin.announcements.store') }}"
                          method="POST" id="ann-form">
                        @csrf
                        @if($announcement) @method('PUT') @endif

                        {{-- Judul --}}
                        <div class="mb-5">
                            <label for="title" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Judul Pengumuman <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="title" name="title" required
                                   value="{{ old('title', $announcement->title ?? '') }}"
                                   placeholder="Contoh: Pemeliharaan Sistem pada 28 Maret 2026"
                                   class="w-full px-4 py-2.5 border @error('title') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                            @error('title')<p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>@enderror
                        </div>

                        {{-- Konten --}}
                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Isi Pengumuman <span class="text-red-500">*</span>
                            </label>
                            <textarea id="content" name="content">{{ old('content', $announcement->content ?? '') }}</textarea>
                            @error('content')<p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>@enderror
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5 mb-6">
                            {{-- Tanggal Publikasi --}}
                            <div>
                                <label for="published_at" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Tanggal Publikasi <span class="text-slate-400 font-normal">(Opsional)</span>
                                </label>
                                <input type="datetime-local" id="published_at" name="published_at"
                                       value="{{ old('published_at', $announcement && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                                <p class="text-xs text-slate-400 mt-1">Kosongkan = langsung publik sekarang</p>
                            </div>

                            {{-- Status Aktif --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status Tampil</label>
                                <div class="flex items-center gap-3 mt-1" x-data="{ active: {{ old('is_active', $announcement ? ($announcement->is_active ? 'true' : 'false') : 'true') }} }">
                                    <button type="button" @click="active = !active"
                                            class="relative w-12 h-6 rounded-full transition-colors focus:outline-none flex-shrink-0"
                                            :class="active ? 'bg-emerald-500' : 'bg-slate-300'">
                                        <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform"
                                              :class="active ? 'translate-x-6' : ''"></span>
                                    </button>
                                    <input type="hidden" name="is_active" :value="active ? '1' : '0'">
                                    <span class="text-sm font-semibold" :class="active ? 'text-emerald-600' : 'text-slate-400'"
                                          x-text="active ? 'Aktif – tampil di halaman utama' : 'Nonaktif – disembunyikan'"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Info box --}}
                        <div class="flex items-start gap-3 bg-blue-50 border border-blue-200 text-blue-800 text-xs px-4 py-3.5 rounded-xl mb-6">
                            <i class="fa-solid fa-circle-info mt-0.5 flex-shrink-0 text-blue-500"></i>
                            <div>
                                <span class="font-semibold">Tips:</span> Anda dapat menggunakan format
                                <strong>Markdown</strong> untuk memformat teks (bold, italic, list, link, dll).
                                Klik ikon <strong>?</strong> di toolbar editor untuk panduan singkat.
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition-colors shadow-sm">
                                <i class="fa-solid {{ $announcement ? 'fa-floppy-disk' : 'fa-paper-plane' }} text-xs"></i>
                                {{ $announcement ? 'Simpan Perubahan' : 'Publikasikan Sekarang' }}
                            </button>
                            <a href="{{ route('admin.announcements.index') }}"
                               class="inline-flex items-center gap-2 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold px-5 py-2.5 rounded-xl text-sm transition-colors">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
// Init SimpleMDE for markdown editor
var simplemde = new SimpleMDE({
    element: document.getElementById('content'),
    spellChecker: false,
    autosave: { enabled: true, unique_id: 'announcement_content' },
    toolbar: [
        'bold', 'italic', 'heading', '|',
        'quote', 'unordered-list', 'ordered-list', '|',
        'link', '|',
        'preview', 'side-by-side', 'fullscreen', '|',
        'guide'
    ],
    placeholder: 'Tulis isi pengumuman di sini...',
    status: ['lines', 'words'],
});
</script>
</body>
</html>
