@extends('layouts.app')

@section('title', 'Login Eksternal')

@section('content')
<section class="section">
    <div class="container" style="max-width: 500px;">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold text-uppercase">Akses Eksternal</h2>
            <p class="text-muted">Masuk atau daftar untuk memantau pengaduan Anda.</p>
        </div>

        @if(session('error'))
        <div class="bg-danger text-white p-4 border-radius-xl mb-4 text-center font-size-sm">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-danger text-white p-4 border-radius-xl mb-4 font-size-sm">
            <ul class="mb-0" style="list-style: none; padding-left: 0;">
                @foreach ($errors->all() as $error)
                    <li><i class='bx bx-error-circle'></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('success'))
        <div class="bg-success text-white p-4 border-radius-xl mb-4 text-center font-size-sm" style="background-color: #22c55e;">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white shadow-lg border-radius-xl overflow-hidden">
            <!-- Tabs -->
            <div class="d-flex border-bottom">
                <div class="tab-item active w-50 justify-content-center" id="tabLogin" onclick="switchAuth('login')">
                    <i class='bx bx-log-in tab-icon'></i>
                    <span>Login</span>
                </div>
                <div class="tab-item w-50 justify-content-center" id="tabRegister" onclick="switchAuth('register')">
                    <i class='bx bx-user-plus tab-icon'></i>
                    <span>Daftar</span>
                </div>
            </div>

            <div class="p-5">
                <!-- Login Form -->
                <form id="loginForm" action="{{ route('login.external.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required placeholder="email@contoh.com" value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 mt-2">Masuk Sekarang</button>
                </form>

                <!-- Register Form -->
                <form id="registerForm" action="{{ route('register.external.submit') }}" method="POST" style="display: none;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required placeholder="Masukan nama lengkap" value="{{ old('name') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required placeholder="email@contoh.com" value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Buat password">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 mt-2">Daftar Akun</button>
                </form>

                <div class="divider text-center my-4 position-relative">
                    <span class="bg-white px-3 text-muted font-size-sm">ATAU</span>
                    <hr style="border: none; border-top: 1px solid var(--border-color); position: absolute; top: 50%; width: 100%; z-index: -1;">
                </div>

                <a href="{{ route('auth.google') }}" class="btn btn-outline w-100 py-3 gap-3">
                    <i class='bx bxl-google' style="font-size: 20px;"></i>
                    Lanjutkan dengan Google
                </a>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ url('/') }}" class="text-muted font-size-sm"><i class='bx bx-left-arrow-alt'></i> Kembali ke Beranda</a>
        </div>
    </div>
</section>

<script>
    function switchAuth(type) {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const tabLogin = document.getElementById('tabLogin');
        const tabRegister = document.getElementById('tabRegister');

        if (type === 'login') {
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
            tabLogin.classList.add('active');
            tabRegister.classList.remove('active');
        } else {
            loginForm.style.display = 'none';
            registerForm.style.display = 'block';
            tabLogin.classList.remove('active');
            tabRegister.classList.add('active');
        }
    }
</script>
@endsection
