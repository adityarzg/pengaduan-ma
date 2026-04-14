<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengaduan Badan Urusan Administrasi MA')</title>
    <meta name="description" content="@yield('meta_description', 'Layanan pengaduan resmi Badan Urusan Administrasi Mahkamah Agung Republik Indonesia.')">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { DEFAULT: '#1e40af', light: '#3b82f6', dark: '#1e3a8a' }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Smooth scroll-reveal animation */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .5s ease, transform .5s ease; }
        .reveal.visible { opacity: 1; transform: none; }
        /* Navbar glass backdrop */
        .navbar-glass { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        /* FAQ accordion */
        .faq-answer { max-height: 0; overflow: hidden; transition: max-height .35s ease; }
        .faq-answer.open { max-height: 500px; }
    </style>

    @stack('head')
</head>
<body class="bg-white text-slate-800 antialiased" x-data="{ mobileMenuOpen: false, loginModalOpen: false }">

    {{-- ══════════════════════════════════════════════════
         NAVBAR
    ══════════════════════════════════════════════════ --}}
    <header class="navbar-glass fixed top-0 left-0 right-0 z-50 bg-white/90 border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-5 h-16 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-extrabold text-slate-900 text-lg tracking-tight">
                <div class="w-8 h-8 rounded-lg bg-blue-700 flex items-center justify-center">
                    <i class="fa-solid fa-scale-balanced text-white text-xs"></i>
                </div>
                <span>Pengaduan<span class="text-blue-700">MA</span></span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                <a href="{{ url('/') }}" class="px-4 py-2 rounded-lg {{ request()->is('/') ? 'text-blue-700 bg-blue-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }} transition-colors">Beranda</a>
                <a href="{{ url('/#pengumuman') }}" class="px-4 py-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">Pengumuman</a>
                <a href="{{ url('/syarat') }}" class="px-4 py-2 rounded-lg {{ request()->is('syarat') ? 'text-blue-700 bg-blue-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }} transition-colors">Syarat & Ketentuan</a>
                <a href="{{ url('/faq') }}" class="px-4 py-2 rounded-lg {{ request()->is('faq') ? 'text-blue-700 bg-blue-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }} transition-colors">FAQ</a>
                <a href="{{ url('/#kontak') }}" class="px-4 py-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">Kontak</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-3">
                @auth
                <div class="flex items-center gap-2">
                    @php
                        $dashboardRoute = in_array(auth()->user()->role, ['super-admin','admin','staff'])
                            ? route('helpdesk.dashboard')
                            : route('pelapor.dashboard');
                    @endphp
                    <a href="{{ $dashboardRoute }}"
                       class="hidden md:inline-flex items-center gap-1.5 text-sm font-semibold text-blue-700 border border-blue-200 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                        <i class="fa-solid fa-gauge text-xs"></i> Dashboard
                    </a>
                    <div class="hidden md:flex items-center gap-2 text-sm text-slate-600">
                        <div class="w-7 h-7 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <span class="font-medium text-slate-800 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm border border-slate-200 text-slate-600 hover:bg-slate-50 px-3 py-1.5 rounded-lg transition-colors font-medium">
                            Logout
                        </button>
                    </form>
                </div>
                @else
                <button @click="loginModalOpen = true"
                        class="hidden md:inline-flex items-center gap-2 text-sm font-semibold bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg shadow-sm transition-colors">
                    <i class="fa-solid fa-right-to-bracket text-xs"></i> Login
                </button>
                @endauth

                <!-- Mobile hamburger -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden w-9 h-9 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden border-t border-slate-100 bg-white px-5 py-3 space-y-1">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">Beranda</a>
            <a href="{{ url('/#pengumuman') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">Pengumuman</a>
            <a href="{{ url('/syarat') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">Syarat & Ketentuan</a>
            <a href="{{ url('/faq') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">FAQ</a>
            <a href="{{ url('/#kontak') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">Kontak</a>
            @auth
            @php
                $mobileDashRoute = in_array(auth()->user()->role, ['super-admin','admin','staff'])
                    ? route('helpdesk.dashboard')
                    : route('pelapor.dashboard');
            @endphp
            <a href="{{ $mobileDashRoute }}"
               class="block mt-2 bg-blue-50 border border-blue-200 text-blue-700 text-sm font-semibold px-4 py-2 rounded-lg text-center">
                <i class="fa-solid fa-gauge mr-1 text-xs"></i> Masuk ke Dashboard
            </a>
            @else
            <button @click="loginModalOpen = true; mobileMenuOpen = false"
                    class="w-full mt-2 bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">Login</button>
            @endauth
        </div>
    </header>

    <!-- Offset for fixed navbar -->
    <div class="h-16"></div>

    {{-- ── Main Content ── --}}
    <main>
        @yield('content')
    </main>

    {{-- ══════════════════════════════════════════════════
         FOOTER
    ══════════════════════════════════════════════════ --}}
    <footer class="bg-slate-900 text-slate-400 mt-0">
        <div class="max-w-7xl mx-auto px-5 py-14 grid grid-cols-1 md:grid-cols-4 gap-10">
            <!-- Brand -->
            <div class="md:col-span-1">
                <a href="/" class="flex items-center gap-2.5 font-extrabold text-white text-lg mb-4">
                    <div class="w-8 h-8 rounded-lg bg-blue-700 flex items-center justify-center">
                        <i class="fa-solid fa-scale-balanced text-white text-xs"></i>
                    </div>
                    Pengaduan<span class="text-blue-400">MA</span>
                </a>
                <p class="text-sm leading-relaxed">Layanan pengaduan resmi Badan Urusan Administrasi Mahkamah Agung Republik Indonesia.</p>
            </div>

            <!-- Links -->
            <div>
                <h4 class="text-white text-sm font-semibold mb-4 uppercase tracking-wider">Link Terkait</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">e-Court</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Direktori Putusan</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Mahkamah Agung RI</a></li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white text-sm font-semibold mb-4 uppercase tracking-wider">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ url('/') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ url('/faq') }}" class="hover:text-white transition-colors">FAQ</a></li>
                    <li><a href="{{ url('/syarat') }}" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="{{ url('/#kontak') }}" class="hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-white text-sm font-semibold mb-4 uppercase tracking-wider">Kontak</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-location-dot mt-1 text-blue-400 w-4"></i>
                        <span>Jl. Medan Merdeka Utara No. 9-13,<br>Jakarta Pusat 10110</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-blue-400 w-4"></i>
                        <span>pengaduan.bua@mahkamahagung.go.id</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-blue-400 w-4"></i>
                        <span>(021) 3843348</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-slate-800 py-5 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Badan Urusan Administrasi Mahkamah Agung RI. All Rights Reserved.
        </div>
    </footer>

    {{-- ══════════════════════════════════════════════════
         LOGIN MODAL
    ══════════════════════════════════════════════════ --}}
    <div x-show="loginModalOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="loginModalOpen = false"
         class="fixed inset-0 bg-black/50 z-[100] flex items-center justify-center p-4"
         style="display:none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6" @click.stop>
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-800">Pilih Jenis Login</h3>
                <button @click="loginModalOpen = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <p class="text-sm text-slate-500 mb-5">Pilih jenis akses yang sesuai untuk melanjutkan.</p>

            <div class="space-y-3">
                {{-- Login Internal: Admin & Petugas --}}
                <a href="{{ route('login.internal') }}"
                   class="w-full flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 transition-all group text-left">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-indigo-100 flex items-center justify-center text-slate-600 group-hover:text-indigo-700 transition-colors">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-slate-800">Internal Pegawai</div>
                        <div class="text-xs text-slate-500">Admin & Petugas Helpdesk</div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-300 ml-auto group-hover:text-indigo-400"></i>
                </a>

                {{-- Login Eksternal: Pelapor / Masyarakat --}}
                <a href="{{ route('login.external') }}"
                   class="w-full flex items-center gap-4 p-4 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50 transition-all group text-left">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-blue-100 flex items-center justify-center text-slate-600 group-hover:text-blue-700 transition-colors">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-sm text-slate-800">Pelapor / Masyarakat</div>
                        <div class="text-xs text-slate-500">Kirim & pantau status pengaduan</div>
                    </div>
                    <i class="fa-solid fa-chevron-right text-xs text-slate-300 ml-auto group-hover:text-blue-400"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Scroll reveal
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Scroll to top button
        window.addEventListener('scroll', () => {
            const btn = document.getElementById('scroll-top');
            if (btn) btn.style.opacity = window.scrollY > 400 ? '1' : '0';
        });
    </script>
    @stack('scripts')
</body>
</html>
