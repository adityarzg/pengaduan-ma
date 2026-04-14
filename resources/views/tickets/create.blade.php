@extends('layouts.app')

@section('title', 'Buat Tiket Pengaduan – Pengaduan MA')
@section('meta_description', 'Kirimkan tiket pengaduan Anda ke Badan Urusan Administrasi Mahkamah Agung.')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-14 px-4">
    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto bg-blue-700 rounded-2xl flex items-center justify-center mb-4 shadow-md">
                <i class="fa-solid fa-paper-plane text-white text-xl"></i>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">Buat Tiket Pengaduan</h1>
            <p class="text-slate-500 text-sm mt-2">Isi formulir di bawah ini dengan lengkap dan jelas agar pengaduan Anda dapat ditangani dengan cepat.</p>
        </div>

        {{-- Success Alert --}}
        @if(session('success'))
        <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-5 py-3.5 rounded-xl mb-6 shadow-sm">
            <i class="fa-solid fa-circle-check text-lg flex-shrink-0"></i>
            <div>
                <div class="font-semibold">Berhasil!</div>
                <div class="text-emerald-600">{{ session('success') }}</div>
            </div>
        </div>
        @endif

        {{-- Error Summary --}}
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3.5 rounded-xl mb-6 shadow-sm">
            <div class="font-semibold mb-2 flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Terdapat kesalahan:</div>
            <ul class="space-y-1 list-disc list-inside text-red-600">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Form Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

            {{-- Progress Steps --}}
            <div class="bg-slate-50 border-b border-slate-100 px-8 py-4">
                <div class="flex items-center gap-2 text-xs font-medium">
                    <div class="flex items-center gap-1.5 text-blue-700">
                        <span class="w-5 h-5 rounded-full bg-blue-700 text-white flex items-center justify-center text-[10px] font-bold">1</span>
                        Data Pemohon
                    </div>
                    <div class="flex-1 h-px bg-slate-200 mx-1"></div>
                    <div class="flex items-center gap-1.5 text-blue-700">
                        <span class="w-5 h-5 rounded-full bg-blue-700 text-white flex items-center justify-center text-[10px] font-bold">2</span>
                        Detail Pengaduan
                    </div>
                    <div class="flex-1 h-px bg-slate-200 mx-1"></div>
                    <div class="flex items-center gap-1.5 text-slate-400">
                        <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center text-[10px] font-bold">3</span>
                        Kirim
                    </div>
                </div>
            </div>

            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                @csrf

                {{-- Section: Data Pemohon --}}
                <div>
                    <h2 class="text-sm font-bold text-slate-700 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-user text-blue-600 w-4"></i> Data Pemohon
                    </h2>
                    <div class="grid md:grid-cols-2 gap-4">

                        {{-- Auto-fill dari sesi login --}}
                        @auth
                        <div class="md:col-span-2">
                            <div class="flex items-center gap-2.5 bg-blue-50 border border-blue-200 rounded-xl px-4 py-2.5 text-sm text-blue-800">
                                <i class="fa-solid fa-circle-user text-blue-500 text-lg flex-shrink-0"></i>
                                <div>
                                    <span class="font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="text-blue-500 mx-1.5">·</span>
                                    <span class="text-blue-600">{{ auth()->user()->email }}</span>
                                </div>
                                <span class="ml-auto text-[10px] bg-blue-100 text-blue-600 font-semibold px-2 py-0.5 rounded-full border border-blue-200">Terverifikasi</span>
                            </div>
                            {{-- Hidden fields auto-filled --}}
                            <input type="hidden" name="requester_name" value="{{ auth()->user()->name }}">
                            <input type="hidden" name="requester_email" value="{{ auth()->user()->email }}">
                        </div>
                        @else
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="requester_name" required
                                   value="{{ old('requester_name') }}"
                                   placeholder="Contoh: Budi Santoso"
                                   class="w-full px-4 py-2.5 border @error('requester_name') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                            @error('requester_name')
                            <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="requester_email" required
                                   value="{{ old('requester_email') }}"
                                   placeholder="email@contoh.com"
                                   class="w-full px-4 py-2.5 border @error('requester_email') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                            @error('requester_email')
                            <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>
                            @enderror
                        </div>
                        @endauth

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400 border-r border-slate-200 pr-2.5">+62</span>
                                <input type="text" name="requester_whatsapp" required
                                       value="{{ old('requester_whatsapp') }}"
                                       placeholder="812xxxxxxxx"
                                       class="w-full pl-14 pr-4 py-2.5 border @error('requester_whatsapp') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                            </div>
                            @error('requester_whatsapp')
                            <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Kategori Layanan <span class="text-red-500">*</span>
                            </label>
                            <select name="category_id" required
                                    class="w-full px-4 py-2.5 border @error('category_id') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition cursor-pointer">
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                {{-- Section: Detail Pengaduan --}}
                <div>
                    <h2 class="text-sm font-bold text-slate-700 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-file-lines text-blue-600 w-4"></i> Detail Pengaduan
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Subjek Pengaduan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="subject" required
                                   value="{{ old('subject') }}"
                                   placeholder="Contoh: Masalah login e-Court, Data pengadilan tidak muncul"
                                   class="w-full px-4 py-2.5 border @error('subject') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition">
                            @error('subject')
                            <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Deskripsi Masalah <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" rows="5" required
                                      placeholder="Jelaskan secara detail masalah yang Anda alami, termasuk langkah-langkah yang sudah dilakukan..."
                                      class="w-full px-4 py-2.5 border @error('description') border-red-400 bg-red-50 @else border-slate-200 bg-slate-50 @enderror rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition resize-none leading-relaxed">{{ old('description') }}</textarea>
                            @error('description')
                            <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Lampiran <span class="text-slate-400 font-normal">(Opsional)</span>
                            </label>
                            <div class="relative">
                                <input type="file" name="attachments[]" multiple accept="image/*,.pdf"
                                       class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-200 rounded-xl p-2 transition cursor-pointer">
                            </div>
                            <p class="text-xs text-slate-400 mt-1.5">
                                <i class="fa-solid fa-circle-info mr-1"></i>
                                Format: JPG, PNG, PDF. Maks. 2MB per file. Bisa lebih dari 1 file.
                            </p>
                            @error('attachments.*')
                            <p class="text-red-500 text-[11px] mt-1 flex items-center gap-1"><i class="fa-solid fa-circle-exclamation text-xs"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="pt-2">
                    <button type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3.5 rounded-xl text-sm transition-colors shadow-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        Kirim Pengaduan Sekarang
                    </button>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-4">
                        @auth
                        @php
                            $backRoute = in_array(auth()->user()->role, ['admin','staff'])
                                ? route('helpdesk.dashboard')
                                : route('pelapor.dashboard');
                        @endphp
                        <a href="{{ $backRoute }}" class="text-sm text-blue-600 hover:text-blue-800 transition-colors flex items-center gap-1.5 font-semibold">
                            <i class="fa-solid fa-gauge text-xs"></i> Kembali ke Dashboard
                        </a>
                        <span class="text-slate-200 hidden sm:inline">|</span>
                        @endauth
                        <a href="{{ url('/') }}" class="text-sm text-slate-500 hover:text-blue-700 transition-colors flex items-center gap-1.5">
                            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Info note --}}
        <div class="mt-5 flex items-start gap-3 bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium px-4 py-3 rounded-xl">
            <i class="fa-solid fa-clock-rotate-left flex-shrink-0 mt-0.5"></i>
            <span>Pengaduan yang masuk di luar jam kerja (Senin–Jumat, 08.00–16.00 WIB) akan diproses pada hari kerja berikutnya.</span>
        </div>
    </div>
</section>
@endsection
