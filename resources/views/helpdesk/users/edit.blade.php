<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User – Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Inter',sans-serif; background:#f1f5f9; }
        .form-label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
        .form-input { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:10px; font-size:14px; background:white; transition:border-color .15s,box-shadow .15s; outline:none; }
        .form-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }
        .form-input.error { border-color:#ef4444; }
        .error-msg { color:#ef4444; font-size:12px; margin-top:4px; }
    </style>
</head>
<body x-data="{ sidebarOpen: true, changePassword: false }">
<div class="flex" style="min-height:100vh;">
    <aside id="sidebar" :class="sidebarOpen ? 'w-64' : 'w-16'" style="background:#0f172a; transition:width .25s; flex-shrink:0; display:flex; flex-direction:column;">
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">MA</div>
            <div x-show="sidebarOpen" class="overflow-hidden">
                <div class="text-white font-bold text-sm">Pengaduan MA</div>
                <div class="text-slate-400 text-[11px]">Helpdesk Admin</div>
            </div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1">
            <a href="{{ route('helpdesk.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 text-sm">
                <i class="fa-solid fa-ticket w-5 text-center"></i><span x-show="sidebarOpen">Tiket</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-600 text-white text-sm">
                <i class="fa-solid fa-users-gear w-5 text-center"></i><span x-show="sidebarOpen">Manajemen User</span>
            </a>
            <a href="{{ route('admin.monitoring.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 text-sm">
                <i class="fa-solid fa-chart-line w-5 text-center"></i><span x-show="sidebarOpen">Monitoring</span>
            </a>
        </nav>
        <div class="px-3 py-4 border-t border-white/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-400 hover:text-red-400 w-full text-sm">
                    <i class="fa-solid fa-right-from-bracket w-5 text-center"></i><span x-show="sidebarOpen">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-20">
            <button @click="sidebarOpen = !sidebarOpen" class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('admin.users.index') }}" class="hover:text-blue-600">Manajemen User</a>
                <span>/</span><span class="text-blue-600 font-medium">Edit: {{ $user->name }}</span>
            </div>
        </header>

        <main class="flex-1 p-6">
            <div class="max-w-2xl mx-auto space-y-5">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Edit Akun Pengguna</h1>
                    <p class="text-sm text-slate-500 mt-1">Perbarui informasi akun <strong>{{ $user->name }}</strong>.</p>
                </div>

                {{-- Profile Card --}}
                <div class="bg-blue-600 rounded-2xl p-5 text-white flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center text-white text-xl font-bold flex-shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="font-bold text-lg">{{ $user->name }}</div>
                        <div class="text-blue-200 text-sm">{{ $user->email }}</div>
                        <div class="text-blue-100 text-xs mt-1">
                            Bergabung {{ $user->created_at->format('d M Y') }}
                            @if($user->last_login_at) · Login terakhir {{ \Carbon\Carbon::parse($user->last_login_at)->diffForHumans() }} @endif
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
                        @csrf @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                       class="form-input {{ $errors->has('name') ? 'error' : '' }}" required>
                                @error('name')<p class="error-msg">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                       class="form-input {{ $errors->has('email') ? 'error' : '' }}" required>
                                @error('email')<p class="error-msg">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="form-label">Role <span class="text-red-500">*</span></label>
                                <select name="role" class="form-input" required>
                                    @if(auth()->user()->role === 'super-admin')
                                    <option value="super-admin" {{ old('role', $user->role) === 'super-admin' ? 'selected' : '' }}>Super Admin</option>
                                    @endif
                                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Petugas</option>
                                </select>
                                @error('role')<p class="error-msg">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="form-label">No. Telepon / WhatsApp</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                       placehoder="08xxxxxxxxxx" class="form-input">
                            </div>
                        </div>

                        <div>
                            <label class="form-label">Departemen / Unit Kerja</label>
                            <input type="text" name="department" value="{{ old('department', $user->department) }}"
                                   class="form-input">
                        </div>

                        <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl">
                            <label class="flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ ($user->is_active ?? true) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-slate-300 text-blue-600">
                                Akun Aktif
                            </label>
                            <span class="text-xs text-slate-400">Nonaktifkan untuk memblokir akses login user ini.</span>
                        </div>

                        {{-- Change Password Toggle --}}
                        <div class="border border-slate-200 rounded-xl overflow-hidden">
                            <button type="button" @click="changePassword = !changePassword"
                                    class="w-full flex items-center justify-between px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                                <span><i class="fa-solid fa-key text-slate-400 mr-2"></i> Ganti Password</span>
                                <i class="fa-solid fa-chevron-down text-slate-400 transition-transform" :class="changePassword ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="changePassword" x-transition class="px-4 pb-4 space-y-4 border-t border-slate-100 pt-4">
                                <div>
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" name="password" placeholder="Minimal 8 karakter"
                                           class="form-input {{ $errors->has('password') ? 'error' : '' }}">
                                    @error('password')<p class="error-msg">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                           class="form-input">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                            <a href="{{ route('admin.users.index') }}"
                               class="px-5 py-2.5 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-xl text-sm font-medium transition-colors">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                                <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
