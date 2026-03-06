@extends('layouts.app')

@section('title', 'Login Eksternal')

@section('content')
<section class="section bg-subtle-gradient" style="min-height: 80vh; display: flex; align-items: center;">
    <div class="container reveal-up" style="max-width: 500px;">
        <div class="text-center mb-5">
            <h2 style="font-size: 32px; font-weight: 800; letter-spacing: -0.02em;" class="gradient-text">Akses Eksternal</h2>
            <p class="text-muted" style="font-size: 16px;">Masuk ke portal bantuan terintegrasi BUA.</p>
        </div>

        @if(session('error'))
        <div class="bg-danger text-white p-4 border-radius-xl mb-4 text-center font-size-sm shadow-sm">
            <i class='bx bx-error-circle'></i> {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="bg-danger text-white p-4 border-radius-xl mb-4 font-size-sm shadow-sm">
            <ul class="mb-0" style="list-style: none; padding-left: 0;">
                @foreach ($errors->all() as $error)
                    <li><i class='bx bx-error-circle'></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('success'))
        <div class="bg-success text-white p-4 border-radius-xl mb-4 text-center font-size-sm shadow-sm" style="background-color: #34c759;">
            <i class='bx bx-check-circle'></i> {{ session('success') }}
        </div>
        @endif

        <div class="bg-white shadow-premium border-radius-xl overflow-hidden" style="border: 1px solid #f2f2f7;">
            <!-- Tabs -->
            <div class="premium-tabs-wrapper mb-0" style="padding: 10px; background: #f5f5f7;">
                <div class="premium-segmented-control w-100">
                    <div class="premium-tab-btn active w-50 justify-content-center" id="tabLogin" onclick="switchAuth('login')">
                        <i class='bx bx-log-in'></i>
                        <span>Login</span>
                    </div>
                    <div class="premium-tab-btn w-50 justify-content-center" id="tabRegister" onclick="switchAuth('register')">
                        <i class='bx bx-user-plus'></i>
                        <span>Daftar</span>
                    </div>
                </div>
            </div>

            <div class="p-5">
                <!-- Login Form -->
                <form id="loginForm" action="{{ route('login.external.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="name@example.com" value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Security Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 mt-2" style="border-radius: 14px;">Masuk Sekarang</button>
                </form>

                <!-- Register Form -->
                <form id="registerForm" action="{{ route('register.external.submit') }}" method="POST" style="display: none;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="Enter your full name" value="{{ old('name') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="name@example.com" value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Create Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="At least 8 characters">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Repeat password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 mt-2" style="border-radius: 14px;">Daftar Akun</button>
                </form>

                <div class="divider text-center my-4 position-relative">
                    <span class="bg-white px-3 text-muted" style="font-size: 13px; font-weight: 600;">ATAU INTEGRASI</span>
                    <hr style="border: none; border-top: 1px solid #f2f2f7; position: absolute; top: 50%; width: 100%; z-index: -1;">
                </div>

                <a href="{{ route('auth.google') }}" class="btn btn-outline w-100 py-3 gap-3" style="border-radius: 14px; border-color: #d2d2d7; color: var(--text-main);">
                    <svg width="20" height="20" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24s.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/><path fill="none" d="M0 0h48v48H0z"/></svg>
                    Continue with Google
                </a>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ url('/') }}" class="text-muted font-size-sm hover:text-blue-600 transition-colors"><i class='bx bx-left-arrow-alt'></i> Kembali ke Beranda</a>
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
