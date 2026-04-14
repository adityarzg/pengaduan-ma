@extends('layouts.app')

@section('title', 'Login / Daftar – Pengaduan MA')
@section('meta_description', 'Masuk atau daftar akun Pelapor untuk menggunakan layanan pengaduan Badan Urusan Administrasi Mahkamah Agung.')

@push('head')
<style>
    /* ── Tab System via CSS (tanpa Alpine, bebas FOUC) ─────────────── */
    #tab-login:checked ~ .card-wrap #panel-login  { display: block; }
    #tab-login:checked ~ .card-wrap #panel-daftar { display: none;  }
    #tab-daftar:checked ~ .card-wrap #panel-login  { display: none;  }
    #tab-daftar:checked ~ .card-wrap #panel-daftar { display: block; }

    /* Active tab indicator */
    #tab-login:checked  ~ .card-wrap label[for="tab-login"]  { border-bottom: 2px solid #1d4ed8; color: #1d4ed8; background: #fff; }
    #tab-daftar:checked ~ .card-wrap label[for="tab-daftar"] { border-bottom: 2px solid #1d4ed8; color: #1d4ed8; background: #fff; }

    .input-field {
        width: 100%; padding: 10px 14px; font-size: 14px;
        border: 1.5px solid #e2e8f0; border-radius: 10px;
        background: #f8fafc; color: #1e293b;
        transition: border-color .18s, background .18s, box-shadow .18s;
        outline: none;
    }
    .input-field:focus { border-color: #1d4ed8; background: #fff; box-shadow: 0 0 0 3px rgba(29,78,216,.1); }
    .input-field.is-error { border-color: #f87171; background: #fef2f2; }
    .btn-primary {
        width:100%; padding:11px; font-size:.875rem; font-weight:700;
        background:#1d4ed8; color:#fff; border:none; border-radius:10px;
        cursor:pointer; letter-spacing:.01em;
        transition: background .18s, transform .1s;
    }
    .btn-primary:hover { background:#1e40af; }
    .btn-primary:active { transform: scale(.98); }
</style>
@endpush

@section('content')

{{-- Determine which tab should be active on page load --}}
@php
    $activeTab = 'login'; // default
    // Jika ada error registrasi (name/password_confirmation), buka tab daftar
    if ($errors->has('name') || $errors->has('password_confirmation')) {
        $activeTab = 'daftar';
    }
@endphp

<section class="min-h-[calc(100vh-4rem)] bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">

        {{-- Logo & Heading --}}
        <div class="text-center mb-7">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 font-extrabold text-slate-900 text-xl mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-700 flex items-center justify-center">
                    <i class="fa-solid fa-scale-balanced text-white text-sm"></i>
                </div>
                Pengaduan<span class="text-blue-700">MA</span>
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Portal Pelapor / Eksternal</h1>
            <p class="text-slate-500 text-sm mt-1">Masuk atau buat akun baru untuk melanjutkan</p>
        </div>

        {{-- Global Alerts --}}
        @if(session('error'))
        <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 text-sm font-medium px-4 py-3 rounded-xl mb-4">
            <i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl mb-4">
            <i class="fa-solid fa-circle-check flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-xl mb-4">
            <div class="font-semibold mb-1 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-xs"></i> Terdapat kesalahan:
            </div>
            <ul class="space-y-0.5 text-red-600">
                @foreach($errors->all() as $err)
                <li class="flex items-start gap-1.5"><i class="fa-solid fa-circle-exclamation text-xs mt-0.5 flex-shrink-0"></i> {{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- CSS Tab Controller (hidden radio inputs) --}}
        <input type="radio" name="tab-ctrl" id="tab-login"  class="hidden" {{ $activeTab === 'login'  ? 'checked' : '' }}>
        <input type="radio" name="tab-ctrl" id="tab-daftar" class="hidden" {{ $activeTab === 'daftar' ? 'checked' : '' }}>

        {{-- Card + Panels --}}
        <div class="card-wrap bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- Tab Labels --}}
            <div class="flex border-b border-slate-100 bg-slate-50/70">
                <label for="tab-login"
                       class="flex-1 flex items-center justify-center gap-2 py-3.5 text-sm font-semibold text-slate-500 hover:text-slate-700 cursor-pointer transition-colors border-b-2 border-transparent">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </label>
                <label for="tab-daftar"
                       class="flex-1 flex items-center justify-center gap-2 py-3.5 text-sm font-semibold text-slate-500 hover:text-slate-700 cursor-pointer transition-colors border-b-2 border-transparent">
                    <i class="fa-solid fa-user-plus"></i> Daftar
                </label>
            </div>

            {{-- ─── LOGIN PANEL ─────────────────────────────────────── --}}
            <div id="panel-login" class="p-6">
                <form action="{{ route('login.external.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="login-email" class="block text-xs font-semibold text-slate-600 mb-1.5">
                            Alamat Email
                        </label>
                        <input type="email" id="login-email" name="email" required
                               value="{{ old('email') }}"
                               placeholder="nama@contoh.com"
                               autocomplete="email"
                               class="input-field {{ $errors->has('email') && $activeTab === 'login' ? 'is-error' : '' }}">
                    </div>

                    <div>
                        <label for="login-password" class="block text-xs font-semibold text-slate-600 mb-1.5">
                            Password
                        </label>
                        <input type="password" id="login-password" name="password" required
                               placeholder="••••••••"
                               autocomplete="current-password"
                               class="input-field">
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk Sekarang
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative my-5">
                    <hr class="border-slate-200">
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white px-3 text-xs text-slate-400 font-semibold uppercase">Atau</span>
                </div>

                {{-- Google Login --}}
                <a href="{{ route('auth.google') }}"
                   class="w-full flex items-center justify-center gap-3 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-medium py-2.5 rounded-xl text-sm transition-colors">
                    <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24s.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    Lanjut dengan Google
                </a>

                <p class="text-center text-xs text-slate-400 mt-5">
                    Belum punya akun?
                    <label for="tab-daftar" class="text-blue-600 font-semibold cursor-pointer hover:underline">Daftar di sini</label>
                </p>
            </div>

            {{-- ─── DAFTAR PANEL ─────────────────────────────────────── --}}
            <div id="panel-daftar" class="p-6">
                <div class="bg-blue-50 border border-blue-200 text-blue-800 text-xs font-medium px-4 py-2.5 rounded-xl mb-5 flex items-start gap-2">
                    <i class="fa-solid fa-circle-info mt-0.5 flex-shrink-0"></i>
                    <span>Akun ini digunakan untuk <strong>pelapor / pengguna eksternal</strong>. Jika Anda staff/admin, gunakan <a href="{{ route('login.internal') }}" class="underline font-bold">login internal</a>.</span>
                </div>

                <form action="{{ route('register.external.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="reg-name" class="block text-xs font-semibold text-slate-600 mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="reg-name" name="name" required
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap Anda"
                               autocomplete="name"
                               class="input-field {{ $errors->has('name') ? 'is-error' : '' }}">
                        @error('name')
                        <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg-email" class="block text-xs font-semibold text-slate-600 mb-1.5">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="reg-email" name="email" required
                               value="{{ old('email') }}"
                               placeholder="nama@contoh.com"
                               autocomplete="email"
                               class="input-field {{ $errors->has('email') && $activeTab === 'daftar' ? 'is-error' : '' }}">
                        @error('email')
                        <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg-password" class="block text-xs font-semibold text-slate-600 mb-1.5">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="reg-password" name="password" required
                               placeholder="Minimal 8 karakter"
                               autocomplete="new-password"
                               class="input-field {{ $errors->has('password') ? 'is-error' : '' }}">
                        @error('password')
                        <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label for="reg-password-confirm" class="block text-xs font-semibold text-slate-600 mb-1.5">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="reg-password-confirm" name="password_confirmation" required
                               placeholder="Ulangi password"
                               autocomplete="new-password"
                               class="input-field {{ $errors->has('password_confirmation') ? 'is-error' : '' }}">
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-user-plus mr-2"></i> Buat Akun Pelapor
                    </button>
                </form>

                <p class="text-center text-xs text-slate-400 mt-5">
                    Sudah punya akun?
                    <label for="tab-login" class="text-blue-600 font-semibold cursor-pointer hover:underline">Masuk di sini</label>
                </p>
            </div>

        </div>{{-- end .card-wrap --}}

        <div class="text-center mt-5 flex items-center justify-center gap-4">
            <a href="{{ url('/') }}" class="text-sm text-slate-500 hover:text-blue-700 transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Beranda
            </a>
            <span class="text-slate-300">|</span>
            <a href="{{ route('login.internal') }}" class="text-sm text-slate-500 hover:text-blue-700 transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-shield-halved text-xs"></i> Login Admin/Petugas
            </a>
        </div>

    </div>
</section>
@endsection
