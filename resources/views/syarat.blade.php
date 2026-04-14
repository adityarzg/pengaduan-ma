@extends('layouts.app')

@section('title', 'Syarat & Ketentuan – Pengaduan MA')
@section('meta_description', 'Syarat dan ketentuan penggunaan aplikasi Helpdesk Mahkamah Agung Republik Indonesia.')

@section('content')

{{-- ── Page Header ── --}}
<section class="bg-gradient-to-br from-slate-800 to-slate-900 py-16 text-white">
    <div class="max-w-4xl mx-auto px-5 text-center">
        <span class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-semibold px-4 py-1.5 rounded-full uppercase tracking-wider mb-5">
            <i class="fa-solid fa-file-lines"></i> Dokumen Resmi
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-4">
            Syarat & Ketentuan
        </h1>
        <p class="text-slate-400 text-base max-w-xl mx-auto leading-relaxed">
            Syarat dan Ketentuan Penggunaan Aplikasi Helpdesk Mahkamah Agung Republik Indonesia.
        </p>
    </div>
</section>

{{-- ── Content ── --}}
<section class="py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-5">

        {{-- Quick Nav --}}
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="#ketentuan-pengguna"
               class="inline-flex items-center gap-1.5 bg-white border border-slate-200 text-slate-600 hover:text-blue-700 hover:border-blue-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-user-check text-xs"></i> Ketentuan Pengguna
            </a>
            <a href="#ketentuan-penutup"
               class="inline-flex items-center gap-1.5 bg-white border border-slate-200 text-slate-600 hover:text-blue-700 hover:border-blue-300 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-gavel text-xs"></i> Ketentuan Penutup
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">

            {{-- Section A --}}
            <div id="ketentuan-pengguna" class="p-8 border-b border-slate-100">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-sm">A</div>
                    <h2 class="text-xl font-bold text-slate-800">Ketentuan Pengguna Helpdesk</h2>
                </div>
                <ol class="space-y-4 text-sm text-slate-600 leading-relaxed">
                    @foreach([
                        'Ketentuan ini berlaku untuk semua Pengguna di Aplikasi Helpdesk.',
                        'Aplikasi Helpdesk adalah aplikasi layanan bantuan dari Petugas Helpdesk Mahkamah Agung sesuai ruang lingkup dan batasan Aplikasi e-Court.',
                        'Pengguna Aplikasi Helpdesk hanya diperkenankan untuk menggunakan Aplikasi Helpdesk untuk tujuan yang dimaksud, yaitu mendapatkan bantuan penyelesaian atas permasalahan penggunaan aplikasi e-Court.',
                        'Pengguna Helpdesk bertanggung jawab sepenuhnya atas semua kegiatan yang dilakukan dengan <em>username</em> mereka masing-masing.',
                        'Pengguna Helpdesk dilarang untuk melakukan kegiatan apa pun yang bisa membahayakan keamanan dan stabilitas aplikasi Helpdesk, teknologi pendukung atau data yang tersimpan di dalamnya.',
                        'Pengguna Helpdesk harus memastikan penggunaan bahasa Indonesia yang sopan dan pantas dalam komunikasi lisan maupun tulisan pada setiap pengiriman Tiket Helpdesk.',
                        'Pengguna Helpdesk dilarang untuk menggunakan Aplikasi Helpdesk untuk melakukan tindakan-tindakan ilegal.',
                        'Pengguna Helpdesk dianjurkan untuk tidak membagi <em>username</em> dan <em>password</em> akses ke aplikasi Helpdesk kepada orang lain.',
                        'Seluruh transaksi data pada Aplikasi Helpdesk hanya dapat dilakukan pada hari dan jam kerja resmi. Transaksi di luar jam kerja akan dihitung efektif pada hari kerja selanjutnya.',
                    ] as $i => $point)
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-blue-50 text-blue-700 text-xs flex items-center justify-center font-bold mt-0.5">{{ $i+1 }}</span>
                        <span>{!! $point !!}</span>
                    </li>
                    @endforeach
                </ol>
            </div>

            {{-- Section B --}}
            <div id="ketentuan-penutup" class="p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-slate-700 flex items-center justify-center text-white font-bold text-sm">B</div>
                    <h2 class="text-xl font-bold text-slate-800">Ketentuan Penutup</h2>
                </div>
                <div class="space-y-5 text-sm text-slate-600 leading-relaxed">
                    <p>
                        <strong class="text-slate-800">1.</strong> Setiap tindakan yang dianggap bertentangan dengan Ketentuan Penggunaan Aplikasi ini akan dikenakan sanksi:
                    </p>
                    <ul class="ml-6 space-y-2 list-none">
                        @foreach([
                            ['bg-yellow-100 text-yellow-700', 'Sanksi Ringan', 'Berupa teguran tertulis dari pihak berwenang.'],
                            ['bg-orange-100 text-orange-700', 'Sanksi Sedang', 'Berupa pencabutan hak akses untuk sementara.'],
                            ['bg-red-100 text-red-700',    'Sanksi Berat',  'Berupa pencabutan hak akses secara permanen sesuai bobot pelanggaran.'],
                        ] as [$cls, $type, $desc])
                        <li class="flex items-start gap-3 p-3 rounded-xl {{ $cls }} bg-opacity-50">
                            <i class="fa-solid fa-triangle-exclamation mt-0.5"></i>
                            <span><strong>{{ $type }}</strong> — {{ $desc }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <p>
                        <strong class="text-slate-800">2.</strong> Pemberian sanksi tidak menutup kemungkinan dilakukannya gugatan ganti rugi perdata dan/atau penuntutan hukum pidana kepada Pengguna Helpdesk.
                    </p>

                    <p>
                        <strong class="text-slate-800">3.</strong> Jika Anda memiliki pertanyaan tentang Ketentuan Penggunaan Aplikasi ini, silakan hubungi Administrator sistem melalui halaman
                        <a href="{{ url('/#kontak') }}" class="text-blue-600 font-semibold hover:underline">Kontak</a>.
                    </p>
                </div>
            </div>
        </div>

        {{-- Footer Note --}}
        <div class="mt-8 text-center text-xs text-slate-400">
            Dokumen ini dikeluarkan oleh <strong>Mahkamah Agung Republik Indonesia</strong>
        </div>
    </div>
</section>

@endsection
