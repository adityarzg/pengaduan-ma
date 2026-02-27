<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengaduan Badan Urusan Administrasi')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Boxicons for modern icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Navbar -->
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="/" class="brand-logo">
                <span class="text-pengaduan">Pengaduan</span>
                <div class="logo-squares">
                    <span class="square blue"></span>
                    <span class="square yellow"></span>
                    <span class="square blue"></span>
                    <span class="square yellow"></span>
                </div>
            </a>
            <nav class="nav-links">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
                <a href="{{ url('/#pengumuman') }}">Pengumuman <span class="badge">1</span></a>
                <a href="{{ url('/syarat') }}" class="{{ request()->is('syarat') ? 'active' : '' }}">Syarat dan Ketentuan</a>
                <a href="{{ url('/faq') }}" class="{{ request()->is('faq') ? 'active' : '' }}">Faq</a>
                <a href="{{ url('/#kontak') }}">Kontak</a>
            </nav>
            <div class="nav-actions">
                @auth
                    <div class="d-flex align-items-center gap-4">
                        <div class="user-profile d-flex align-items-center gap-2">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="Avatar" style="width: 32px; height: 32px; border-radius: 50%;">
                            @else
                                <i class='bx bx-user-circle' style="font-size: 24px; color: var(--primary-color);"></i>
                            @endif
                            <span class="font-weight-bold font-size-sm">{{ auth()->user()->name }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline" style="padding: 8px 20px;">Logout</button>
                        </form>
                    </div>
                @else
                    <a href="javascript:void(0)" class="btn btn-outline trigger-login-modal">Login</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <a href="/" class="brand-logo footer-logo">
                    <span class="text-pengaduan">Pengaduan</span>
                    <div class="logo-squares">
                       <span class="square blue"></span>
                       <span class="square yellow"></span>
                       <span class="square blue"></span>
                       <span class="square yellow"></span>
                    </div>
                </a>
                <p class="footer-desc">Pengaduan Badan Urusan Administrasi adalah layanan pengguna untuk pegawai atau non pegawai.</p>
            </div>
            <div class="footer-links">
                <h4 class="footer-heading">LINK TERKAIT</h4>
                <ul>
                    <li><a href="#">e-Court</a></li>
                    <li><a href="#">Direktori Putusan</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4 class="footer-heading">WEBSITE</h4>
                <ul>
                    <li><a href="#">Mahkamah Agung RI</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4 class="footer-heading">KONTAK</h4>
                <p class="text-muted">
                    Badan Urusan Administrasi<br>
                    Jl. Medan Merdeka Utara No. 9-13.<br>
                    Jakarta Pusat - DKI Jakarta Indonesia 10110
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; 2025 <a href="#">Badan Urusan Administrasi</a> All Rights Reserved.</p>
                <div class="scroll-top" onclick="window.scrollTo({top:0, behavior:'smooth'})" title="Go to top">
                    <i class='bx bx-chevron-up'></i>
                </div>
            </div>
        </div>
    </footer>
    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" id="closeModal">&times;</span>
            <h3 class="font-weight-bold font-size-xl">Login Ke Sistem</h3>
            <p class="text-muted">Pilih jenis akses yang Anda miliki untuk melanjutkan.</p>
            
            <div class="login-options">
                <div class="login-option-card" onclick="alert('Login Internal sementara dinonaktifkan.')">
                    <div class="option-icon">
                        <i class='bx bx-shield-quarter'></i>
                    </div>
                    <div class="option-text">
                        <h4 class="font-weight-bold">Internal Pegawai</h4>
                        <p>Akses khusus Administrator & Petugas Helpdesk</p>
                    </div>
                </div>

                <div class="login-option-card" onclick="window.location.href='{{ route('login.external') }}'">
                    <div class="option-icon">
                        <i class='bx bx-user'></i>
                    </div>
                    <div class="option-text">
                        <h4 class="font-weight-bold">Nasabah / Eksternal</h4>
                        <p>Akses publik untuk memantau status tiket saya</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById("loginModal");
        const triggers = document.querySelectorAll(".trigger-login-modal");
        const span = document.getElementById("closeModal");

        triggers.forEach(trigger => {
            trigger.onclick = function() {
                modal.classList.add("show");
            }
        });

        span.onclick = function() {
            modal.classList.remove("show");
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.classList.remove("show");
            }
        }
    </script>
</body>
</html>
