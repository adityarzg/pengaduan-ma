@extends('layouts.app')

@section('title', 'Beranda – Pengaduan Badan Urusan Administrasi MA')
@section('meta_description', 'Kirim dan lacak pengaduan Anda ke Badan Urusan Administrasi Mahkamah Agung secara mudah, cepat, dan transparan.')

@push('head')
<style>
    .hero-gradient {
        background: linear-gradient(135deg, #eff6ff 0%, #f8faff 40%, #ffffff 100%);
    }
    .step-line::after {
        content: '';
        position: absolute;
        top: 50%;
        left: calc(100% + 8px);
        width: calc(100% - 16px);
        height: 2px;
        background: repeating-linear-gradient(90deg, #bfdbfe 0, #bfdbfe 6px, transparent 6px, transparent 14px);
    }
    @media (max-width: 768px) { .step-line::after { display: none; } }
    .tab-btn { position: relative; }
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 2px;
        background: #1e40af;
        border-radius: 2px;
    }
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }
    .tracking-input:focus { outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,.2); }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════════════════════════════════
     HERO SECTION
══════════════════════════════════════════════════════════ --}}
<section class="hero-gradient py-20 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-5">

        <!-- Badge -->
        <div class="text-center mb-8 reveal">
            <span class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold px-4 py-1.5 rounded-full uppercase tracking-wider">
                <i class="fa-solid fa-shield-halved"></i> Official Help Center
            </span>
        </div>

        <!-- Headline -->
        <div class="text-center mb-10 reveal">
            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 leading-tight tracking-tight mb-4">
                <span class="text-blue-700">Pengaduan</span> Terpadu
            </h1>
            <h2 class="text-xl md:text-2xl font-medium text-slate-500">
                Badan Urusan Administrasi <span class="text-blue-700 font-semibold">Mahkamah Agung</span>
            </h2>
        </div>

        <!-- Segmented Tabs -->
        <div class="flex justify-center mb-10 reveal">
            <div class="bg-white border border-slate-200 rounded-xl p-1 flex shadow-sm">
                <button id="btn-kirim" onclick="switchTab('kirim')"
                        class="tab-btn active flex items-center gap-2 px-6 py-2.5 rounded-lg text-sm font-semibold text-slate-700 transition-all">
                    <i class="fa-solid fa-paper-plane text-blue-600"></i> Kirim Tiket
                </button>
                <button id="btn-lacak" onclick="switchTab('lacak')"
                        class="tab-btn flex items-center gap-2 px-6 py-2.5 rounded-lg text-sm font-semibold text-slate-500 hover:text-slate-700 transition-all">
                    <i class="fa-solid fa-magnifying-glass"></i> Lacak Status
                </button>
            </div>
        </div>

        <!-- Tab: Kirim Tiket -->
        <div id="panel-kirim" class="tab-panel active reveal">
            <div class="grid md:grid-cols-2 gap-12 items-center max-w-5xl mx-auto">
                <div class="text-center order-2 md:order-1">
                    <img src="{{ asset('images/support_illustration.png') }}" alt="Support Illustration"
                         class="max-w-sm w-full mx-auto rounded-2xl shadow-lg"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div style="display:none;" class="w-full max-w-sm mx-auto h-72 bg-blue-50 rounded-2xl items-center justify-center">
                        <i class="fa-solid fa-headset text-7xl text-blue-200"></i>
                    </div>
                </div>
                <div class="order-1 md:order-2">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight mb-4">
                        Transformasi Layanan <br>
                        <span class="text-blue-700">Masa Depan Administrasi</span>
                    </h2>
                    <p class="text-slate-500 text-base leading-relaxed mb-6">
                        Platform Pengaduan BUA dirancang dengan standar teknologi termutakhir untuk memastikan setiap aspirasi dan kendala Anda tertangani secara presisi dan tepat waktu.
                    </p>
                    <div class="flex gap-3 flex-wrap">
                        @auth
                        <a href="{{ route('tickets.create') }}"
                           class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-3 rounded-xl shadow-sm transition-colors">
                            <i class="fa-solid fa-paper-plane"></i> Mulai Pengaduan
                        </a>
                        @else
                        <button onclick="document.querySelector('[x-data]').__x.$data.loginModalOpen = true"
                                class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-3 rounded-xl shadow-sm transition-colors">
                            <i class="fa-solid fa-paper-plane"></i> Mulai Pengaduan
                        </button>
                        @endauth
                        <a href="{{ url('/#pengumuman') }}"
                           class="inline-flex items-center gap-2 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold px-6 py-3 rounded-xl transition-colors">
                            <i class="fa-regular fa-bell"></i> Lihat Pengumuman
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab: Lacak Status -->
        <div id="panel-lacak" class="tab-panel {{ isset($ticket) || isset($error) ? 'active' : '' }}">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-8">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight mb-3">
                        Cek Status <span class="text-blue-700">Pengaduan Anda</span>
                    </h2>
                    <p class="text-slate-500 text-base">
                        Masukkan nomor tiket yang Anda terima untuk memantau status penanganan.
                    </p>
                </div>

                {{-- Search Form --}}
                <form action="{{ route('ticket.track') }}" method="GET" id="form-lacak"
                      class="flex rounded-xl border border-slate-200 overflow-hidden shadow-sm bg-white mb-6">
                    <div class="flex items-center px-4 text-slate-400 border-r border-slate-200">
                        <i class="fa-solid fa-hashtag text-sm"></i>
                    </div>
                    <input type="text"
                           name="nomor"
                           id="input-lacak"
                           value="{{ $ticketNumber ?? '' }}"
                           placeholder="Contoh: TKT-SJRZ-7975"
                           autocomplete="off"
                           spellcheck="false"
                           class="tracking-input flex-1 px-4 py-3.5 text-sm font-medium text-slate-800 border-none focus:outline-none uppercase">
                    <button type="submit"
                            class="bg-blue-700 hover:bg-blue-800 text-white px-6 font-semibold text-sm transition-colors whitespace-nowrap flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Lacak</span>
                    </button>
                </form>

                {{-- Error State --}}
                @if(isset($error) && $error)
                <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-4 rounded-xl">
                    <i class="fa-solid fa-circle-xmark text-lg flex-shrink-0 mt-0.5"></i>
                    <div>
                        <div class="font-semibold mb-0.5">Tiket Tidak Ditemukan</div>
                        <div>{{ $error }}</div>
                    </div>
                </div>
                @endif

                {{-- Result Card --}}
                @if(isset($ticket) && $ticket)
                @php
                    $statusMap = [
                        'open'           => ['Menunggu Penanganan', 'bg-sky-100 text-sky-700',          'bg-sky-500',      'fa-clock'],
                        'customer-reply' => ['Ada Balasan Staff',   'bg-orange-100 text-orange-700',    'bg-orange-500',   'fa-comment-dots'],
                        'answered'       => ['Sudah Dijawab',       'bg-emerald-100 text-emerald-700',  'bg-emerald-500',  'fa-check'],
                        'closed'         => ['Selesai / Ditutup',   'bg-slate-100 text-slate-600',      'bg-slate-400',    'fa-lock'],
                    ];
                    $prioMap = [
                        'urgent' => ['bg-red-100 text-red-700',    'Urgent'],
                        'high'   => ['bg-orange-100 text-orange-700','High'],
                        'normal' => ['bg-blue-100 text-blue-700',  'Normal'],
                        'low'    => ['bg-green-100 text-green-700', 'Low'],
                    ];
                    [$sLabel, $sCls, $sDot, $sIcon] = $statusMap[$ticket->status] ?? [$ticket->status, 'bg-slate-100 text-slate-600', 'bg-slate-400', 'fa-circle'];
                    [$pCls, $pLabel] = $prioMap[$ticket->priority ?? 'normal'] ?? ['bg-slate-100 text-slate-600', 'Normal'];
                @endphp

                <div class="bg-white border border-blue-200 rounded-2xl shadow-md overflow-hidden">

                    {{-- Card Header --}}
                    <div class="bg-gradient-to-r from-blue-700 to-blue-600 px-6 py-4 flex items-center justify-between">
                        <div>
                            <p class="text-blue-200 text-xs font-semibold uppercase tracking-wider mb-0.5">Nomor Tiket</p>
                            <p class="text-white font-mono font-bold text-lg tracking-wide">{{ $ticket->ticket_number }}</p>
                        </div>
                        <span class="inline-flex items-center gap-2 bg-white/20 text-white px-4 py-2 rounded-xl text-sm font-bold">
                            <i class="fa-solid {{ $sIcon }}"></i>
                            {{ $sLabel }}
                        </span>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-6 space-y-5">

                        {{-- Subject --}}
                        <div>
                            <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Subjek Pengaduan</p>
                            <p class="font-bold text-slate-800 text-base">{{ $ticket->subject }}</p>
                        </div>

                        {{-- Meta row --}}
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div>
                                <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1.5">Status</p>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $sCls }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sDot }}"></span>{{ $sLabel }}
                                </span>
                            </div>
                            @if($ticket->priority)
                            <div>
                                <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1.5">Prioritas</p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $pCls }}">{{ $pLabel }}</span>
                            </div>
                            @endif
                            @if($ticket->category)
                            <div>
                                <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1.5">Kategori</p>
                                <p class="text-sm font-semibold text-slate-700">{{ $ticket->category->name }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1.5">Tanggal Masuk</p>
                                <p class="text-sm font-semibold text-slate-700">{{ $ticket->created_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        {{-- Progress bar --}}
                        @php
                            $progress = ['open' => 25, 'customer-reply' => 50, 'answered' => 75, 'closed' => 100];
                            $pct = $progress[$ticket->status] ?? 25;
                            $pctColors = [25 => 'bg-sky-500', 50 => 'bg-orange-500', 75 => 'bg-emerald-500', 100 => 'bg-slate-400'];
                        @endphp
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400">Progress Penanganan</p>
                                <span class="text-xs font-bold text-slate-600">{{ $pct }}%</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $pctColors[$pct] }} rounded-full transition-all duration-700"
                                     style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="flex justify-between text-[10px] text-slate-400 mt-1.5">
                                <span>Masuk</span>
                                <span>Diproses</span>
                                <span>Dijawab</span>
                                <span>Selesai</span>
                            </div>
                        </div>

                        {{-- Latest reply --}}
                        @if($ticket->replies->isNotEmpty())
                        @php $latest = $ticket->replies->first(); @endphp
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                            <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-2">Balasan Terbaru</p>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-headset text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-700 mb-1">
                                        {{ $latest->user?->name ?? 'Petugas Helpdesk' }}
                                        <span class="text-slate-400 font-normal ml-2">{{ $latest->created_at->diffForHumans() }}</span>
                                    </p>
                                    <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">{{ $latest->message }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Update time + CTA --}}
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 pt-2 border-t border-slate-100">
                            <p class="text-xs text-slate-400">
                                <i class="fa-regular fa-clock mr-1"></i>
                                Terakhir diperbarui: {{ \Carbon\Carbon::parse($ticket->updated_at)->diffForHumans() }}
                                @if($ticket->resolved_at)
                                &bull; Diselesaikan: {{ $ticket->resolved_at->format('d M Y, H:i') }}
                                @endif
                            </p>
                            @auth
                            <a href="{{ route('pelapor.show', $ticket->id) }}"
                               class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">
                                <i class="fa-solid fa-arrow-right text-[10px]"></i> Lihat Detail Lengkap
                            </a>
                            @else
                            <a href="{{ route('login.external') }}"
                               class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors">
                                <i class="fa-solid fa-sign-in-alt text-[10px]"></i> Login untuk Detail Lengkap
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════════════════ --}}
<section class="border-b border-slate-100 bg-white py-10">
    <div class="max-w-5xl mx-auto px-5 grid grid-cols-2 md:grid-cols-4 gap-6 text-center reveal">
        @foreach([
            ['fa-ticket',         'Total Layanan',      '1,200+'],
            ['fa-clock',          'Rata-rata Respon',   '< 2 Jam'],
            ['fa-check-circle',   'Terselesaikan',      '98%'],
            ['fa-star',           'Kepuasan Pengguna',  '4.8/5'],
        ] as [$icon, $label, $value])
        <div>
            <div class="text-2xl font-extrabold text-blue-700 mb-1">{{ $value }}</div>
            <div class="text-xs text-slate-500 font-medium uppercase tracking-wider">{{ $label }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════
     PENGUMUMAN
══════════════════════════════════════════════════════════ --}}
<section id="pengumuman" class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        <div class="text-center mb-12 reveal">
            <span class="text-blue-700 text-xs font-semibold uppercase tracking-wider">Update Resmi</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2 mb-3">
                Pengumuman & <span class="text-blue-700">Update</span>
            </h2>
            <p class="text-slate-500 max-w-lg mx-auto text-base">Tetap terinformasi dengan pembaruan sistem dan kebijakan terbaru kami.</p>
        </div>

        <div class="max-w-3xl mx-auto space-y-4">
            @forelse($announcements as $announcement)
            <div class="reveal bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-md transition-all duration-200">
                {{-- Header: badge + tanggal --}}
                <div class="flex items-center justify-between gap-3 mb-3 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-[11px] font-bold px-3 py-1 rounded-full border border-blue-100">
                        <i class="fa-solid fa-bullhorn text-[10px]"></i> Pengumuman
                    </span>
                    <span class="text-xs text-slate-400 font-medium flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar text-blue-400"></i>
                        {{ $announcement->published_at
                            ? $announcement->published_at->translatedFormat('d F Y')
                            : $announcement->created_at->translatedFormat('d F Y') }}
                    </span>
                </div>
                {{-- Judul --}}
                @if($announcement->title)
                <h3 class="text-base font-bold text-slate-800 mb-2">{{ $announcement->title }}</h3>
                @endif
                {{-- Konten (HTML dari Markdown) --}}
                <div class="text-slate-600 text-sm leading-relaxed prose prose-sm max-w-none
                            prose-a:text-blue-600 prose-strong:text-slate-800 prose-ul:ps-4 prose-ol:ps-4">
                    {!! $announcement->content_html !!}
                </div>
            </div>
            @empty
            <div class="text-center py-12 reveal">
                <div class="w-20 h-20 mx-auto bg-slate-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-regular fa-newspaper text-3xl text-slate-300"></i>
                </div>
                <p class="text-slate-500">Belum ada pengumuman saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════
     CARA KERJA
══════════════════════════════════════════════════════════ --}}
<section class="py-20 bg-slate-50 border-y border-slate-100">
    <div class="max-w-5xl mx-auto px-5">
        <div class="text-center mb-14 reveal">
            <span class="text-blue-700 text-xs font-semibold uppercase tracking-wider">Alur Layanan</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2 mb-3">
                Sistem Kerja <span class="text-blue-700">Terintegrasi</span>
            </h2>
            <p class="text-slate-500 max-w-lg mx-auto text-base">Alur penanganan yang transparan untuk kepastian layanan yang lebih baik.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 reveal">
            @foreach([
                ['fa-pen-to-square', 'text-blue-600', 'bg-blue-50',    '01', 'Kirim Tiket',        'Sampaikan detail permasalahan Anda secara lengkap untuk mempermudah tim kami.'],
                ['fa-rotate',        'text-amber-600', 'bg-amber-50',   '02', 'Monitoring Aktif',   'Pantau status penanganan secara real-time melalui sistem tracking 24/7.'],
                ['fa-check-double',  'text-emerald-600','bg-emerald-50','03', 'Resolusi Tuntas',    'Dapatkan jawaban resmi dan solusi teknis dari biro terkait dalam waktu singkat.'],
            ] as [$icon, $iconColor, $iconBg, $num, $title, $desc])
            <div class="bg-white border border-slate-200 rounded-2xl p-7 hover:shadow-lg transition-shadow group">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-12 h-12 rounded-xl {{ $iconBg }} flex items-center justify-center {{ $iconColor }} group-hover:scale-110 transition-transform">
                        <i class="fa-solid {{ $icon }} text-lg"></i>
                    </div>
                    <span class="text-4xl font-extrabold text-slate-100">{{ $num }}</span>
                </div>
                <h3 class="font-bold text-slate-800 text-lg mb-2">{{ $title }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10 reveal">
            <a href="#" class="inline-flex items-center gap-2 border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 font-semibold px-8 py-3 rounded-xl transition-colors shadow-sm">
                <i class="fa-solid fa-file-arrow-down text-blue-600"></i> Download User Manual (PDF)
            </a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════
     KONTAK
══════════════════════════════════════════════════════════ --}}
<section id="kontak" class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-5">
        <div class="text-center mb-14 reveal">
            <span class="text-blue-700 text-xs font-semibold uppercase tracking-wider">Hubungi Kami</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2 mb-3">Tim Siap Membantu Anda</h2>
            <p class="text-slate-500 max-w-lg mx-auto text-base">Expert Support dari Badan Urusan Administrasi Mahkamah Agung.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-5 reveal">
            @foreach([
                ['fa-map-location-dot', 'bg-slate-900', 'Kantor Pusat',    'Jl. Medan Merdeka Utara No. 9-13,<br>Jakarta Pusat – 10110'],
                ['fa-envelope',         'bg-red-500',   'Support Email',   'pengaduan.bua@<br>mahkamahagung.go.id'],
                ['fa-phone',            'bg-emerald-500','Hotline',        '(021) 3843348<br>(021) 3810350'],
            ] as [$icon, $bg, $title, $detail])
            <div class="flex items-start gap-4 bg-slate-50 border border-slate-200 rounded-2xl p-6 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 rounded-xl {{ $bg }} flex items-center justify-center text-white flex-shrink-0">
                    <i class="fa-solid {{ $icon }}"></i>
                </div>
                <div>
                    <div class="font-bold text-slate-800 mb-1">{{ $title }}</div>
                    <div class="text-sm text-slate-500 leading-relaxed">{!! $detail !!}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
<script>
function switchTab(type) {
    ['kirim','lacak'].forEach(t => {
        document.getElementById('panel-' + t).classList.remove('active');
        document.getElementById('btn-' + t).classList.remove('active');
    });
    document.getElementById('panel-' + type).classList.add('active');
    document.getElementById('btn-' + type).classList.add('active');
}

// Auto-switch to lacak tab if result or error is present
document.addEventListener('DOMContentLoaded', function () {
    @if(isset($ticket) || isset($error))
    switchTab('lacak');
    @endif

    // Auto-uppercase ticket number input
    const input = document.getElementById('input-lacak');
    if (input) {
        input.addEventListener('input', function () {
            const pos = this.selectionStart;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(pos, pos);
        });
    }
});
</script>
@endpush

@endsection
