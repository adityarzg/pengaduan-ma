<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin / Petugas – Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } } }</script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .input-field {
            width: 100%; padding: 10px 16px; font-size: 14px;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            background: #f8fafc; color: #1e293b;
            transition: border-color .2s, background .2s, box-shadow .2s;
            outline: none;
        }
        .input-field:focus { border-color: #1d4ed8; background: #fff; box-shadow: 0 0 0 3px rgba(29,78,216,.12); }
        .input-field.error { border-color: #f87171; background: #fef2f2; }
        .btn-primary {
            width: 100%; padding: 11px; font-size: 14px; font-weight: 700;
            background: #1d4ed8; color: #fff; border: none; border-radius: 10px;
            cursor: pointer; transition: background .2s, transform .1s;
        }
        .btn-primary:hover { background: #1e40af; }
        .btn-primary:active { transform: scale(.98); }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 flex items-center justify-center px-4">

    {{-- Background decoration --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-700/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-indigo-700/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-md">

        {{-- Card --}}
        <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl overflow-hidden">

            {{-- Header banner --}}
            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 px-8 py-7 text-center">
                <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center mx-auto mb-3 border border-white/30">
                    <i class="fa-solid fa-shield-halved text-white text-2xl"></i>
                </div>
                <h1 class="text-white font-extrabold text-xl">Portal Admin & Petugas</h1>
                <p class="text-blue-200 text-sm mt-1">Pengaduan Mahkamah Agung</p>
            </div>

            {{-- Badge role --}}
            <div class="flex justify-center -mt-4 mb-2">
                <div class="flex rounded-full bg-slate-800 border border-white/10 p-1 gap-1">
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-600 text-white text-xs font-bold">
                        <i class="fa-solid fa-user-tie text-[10px]"></i> Admin
                    </span>
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full text-slate-400 text-xs font-medium">
                        <i class="fa-solid fa-headset text-[10px]"></i> Petugas
                    </span>
                </div>
            </div>

            {{-- Form --}}
            <div class="px-8 py-6">

                {{-- Error global --}}
                @if ($errors->any())
                <div class="flex items-start gap-3 bg-red-500/10 border border-red-500/20 text-red-300 text-sm px-4 py-3 rounded-xl mb-5">
                    <i class="fa-solid fa-circle-xmark mt-0.5 flex-shrink-0"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
                @endif

                @if(session('error'))
                <div class="flex items-start gap-3 bg-red-500/10 border border-red-500/20 text-red-300 text-sm px-4 py-3 rounded-xl mb-5">
                    <i class="fa-solid fa-circle-xmark mt-0.5 flex-shrink-0"></i>
                    <div>{{ session('error') }}</div>
                </div>
                @endif

                <form action="{{ route('login.internal.submit') }}" method="POST">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="block text-slate-300 text-xs font-semibold mb-1.5">
                            Email Akun Internal
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-sm">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="admin@helpdesk.com"
                                   required
                                   autocomplete="email"
                                   class="input-field pl-10 @error('email') error @enderror
                                          bg-slate-800/60 border-slate-700 text-slate-100 placeholder-slate-500
                                          focus:border-blue-500 focus:bg-slate-800">
                        </div>
                        @error('email')
                        <p class="text-red-400 text-[11px] mt-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-6">
                        <label for="password" class="block text-slate-300 text-xs font-semibold mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-sm">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="current-password"
                                   class="input-field pl-10 bg-slate-800/60 border-slate-700 text-slate-100 placeholder-slate-500 focus:border-blue-500 focus:bg-slate-800">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk ke Panel Admin
                    </button>
                </form>

                {{-- Divider --}}
                <div class="flex items-center gap-3 my-5">
                    <div class="flex-1 h-px bg-white/10"></div>
                    <span class="text-slate-500 text-xs">Bukan Admin / Petugas?</span>
                    <div class="flex-1 h-px bg-white/10"></div>
                </div>

                <a href="{{ route('login.external') }}"
                   class="flex items-center justify-center gap-2 w-full border border-slate-700 text-slate-300 hover:bg-white/5 font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
                    <i class="fa-solid fa-user text-blue-400 text-xs"></i>
                    Login sebagai Pelapor
                </a>

            </div>

            {{-- Footer --}}
            <div class="px-8 py-4 border-t border-white/10 text-center">
                <p class="text-slate-500 text-xs">
                    Akses terbatas. Sistem Panel Internal Helpdesk BUA MA.<br>
                    Masalah login? Hubungi <span class="text-blue-400">IT Support</span>.
                </p>
            </div>
        </div>

        {{-- Watermark --}}
        <p class="text-center text-slate-600 text-xs mt-6">© 2026 Badan Urusan Administrasi Mahkamah Agung RI.</p>
    </div>

</body>
</html>
