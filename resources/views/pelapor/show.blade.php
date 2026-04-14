<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ticket->ticket_number }} – Pengaduan MA</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }

        /* Chat bubbles */
        .bubble-staff {
            background: linear-gradient(135deg, #1e40af, #2563eb);
            color: white;
            border-radius: 16px 16px 4px 16px;
        }
        .bubble-user {
            background: white;
            color: #1e293b;
            border-radius: 16px 16px 16px 4px;
            border: 1px solid #e2e8f0;
        }
        .bubble-internal {
            background: #fef9c3;
            color: #713f12;
            border-radius: 16px 16px 4px 16px;
            border: 1px dashed #fbbf24;
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Timeline line */
        .timeline-item { position: relative; padding-left: 28px; }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 28px;
            bottom: -16px;
            width: 1px;
            background: #e2e8f0;
        }
        .timeline-item:last-child::before { display: none; }
    </style>
</head>
<body>

{{-- ── NAVBAR ── --}}
<nav class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 flex items-center gap-4 h-14">
        <a href="{{ route('pelapor.dashboard') }}"
           class="flex items-center gap-2 text-slate-500 hover:text-slate-800 text-sm transition-colors">
            <i class="fa-solid fa-arrow-left text-xs"></i>
            <span class="hidden sm:block">Kembali ke Dashboard</span>
        </a>
        <div class="flex items-center gap-2 text-sm text-slate-400">
            <span>/</span>
            <span class="text-slate-600">Tiket</span>
            <span>/</span>
            <span class="text-blue-600 font-semibold font-mono">{{ $ticket->ticket_number }}</span>
        </div>
        <div class="ml-auto">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-blue-700 flex items-center justify-center font-bold text-white text-[10px]">MA</div>
                <span class="font-bold text-slate-800 text-sm hidden sm:block">Pengaduan<span class="text-blue-600">MA</span></span>
            </a>
        </div>
    </div>
</nav>

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">

    {{-- Flash message --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium px-4 py-3 rounded-xl mb-5">
        <i class="fa-solid fa-circle-check text-lg flex-shrink-0"></i>
        {{ session('success') }}
    </div>
    @endif

    @php
        $statusMap = [
            'open'           => ['Menunggu Penanganan', 'bg-sky-100 text-sky-700',         'bg-sky-500'],
            'customer-reply' => ['Ada Balasan Staff',   'bg-orange-100 text-orange-700',    'bg-orange-500'],
            'answered'       => ['Sudah Dijawab',       'bg-emerald-100 text-emerald-700',  'bg-emerald-500'],
            'closed'         => ['Selesai / Ditutup',   'bg-slate-100 text-slate-600',      'bg-slate-400'],
        ];
        [$sLabel, $sCls, $sDot] = $statusMap[$ticket->status] ?? [$ticket->status, 'bg-slate-100 text-slate-600', 'bg-slate-400'];
    @endphp

    {{-- ══ Status Banner ══ --}}
    @if($ticket->status === 'customer-reply')
    <div class="flex items-center gap-3 bg-orange-50 border border-orange-200 text-orange-700 text-sm font-medium px-4 py-3 rounded-xl mb-5">
        <i class="fa-solid fa-bell text-lg flex-shrink-0 animate-bounce"></i>
        <div>
            <span class="font-semibold">Petugas telah membalas!</span>
            <span class="font-normal"> Scroll ke bawah untuk membaca balasan dan kirimkan tanggapan Anda jika perlu.</span>
        </div>
    </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-5">

        {{-- ══ LEFT: Conversation ══ --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Ticket Header Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <h1 class="text-lg font-extrabold text-slate-900 leading-tight">{{ $ticket->subject }}</h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ $sCls }} flex-shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full {{ $sDot }}"></span>
                        {{ $sLabel }}
                    </span>
                </div>

                {{-- Original Description --}}
                <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-sm text-slate-700 leading-relaxed">
                    {!! nl2br(e($ticket->description)) !!}
                </div>

                {{-- Attachments --}}
                @if($ticket->attachments->count())
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($ticket->attachments as $att)
                    <a href="{{ Storage::url($att->file_path) }}" target="_blank"
                       class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-600 hover:text-blue-700 hover:border-blue-300 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                        <i class="fa-solid fa-paperclip text-slate-400"></i>
                        {{ $att->file_name ?? basename($att->file_path) }}
                    </a>
                    @endforeach
                </div>
                @endif

                <div class="mt-3 pt-3 border-t border-slate-100 flex flex-wrap gap-x-4 gap-y-1 text-[11px] text-slate-400">
                    <span><i class="fa-solid fa-hashtag mr-1"></i>{{ $ticket->ticket_number }}</span>
                    @if($ticket->category)
                    <span><i class="fa-solid fa-shapes mr-1"></i>{{ $ticket->category->name }}</span>
                    @endif
                    <span><i class="fa-regular fa-calendar mr-1"></i>{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            {{-- ── Conversation Thread ── --}}
            @if($ticket->replies->count())
            <div class="space-y-3">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest px-1">
                    Percakapan ({{ $ticket->replies->count() }} balasan)
                </p>
                @foreach($ticket->replies as $reply)
                {{-- Hide internal notes from pelapor --}}
                @if(!$reply->is_internal)
                <div class="flex {{ $reply->is_staff_reply ? 'justify-start' : 'justify-end' }} gap-3">

                    {{-- Staff avatar (left) --}}
                    @if($reply->is_staff_reply)
                    <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-1 shadow-sm">
                        <i class="fa-solid fa-headset text-sm"></i>
                    </div>
                    @endif

                    <div class="max-w-[80%]">
                        @if($reply->is_staff_reply)
                        {{-- Staff bubble --}}
                        <div class="text-[11px] font-semibold text-slate-500 mb-1 flex items-center gap-1">
                            <i class="fa-solid fa-headset text-blue-500"></i>
                            {{ $reply->user?->name ?? 'Petugas Helpdesk' }}
                        </div>
                        <div class="bubble-staff p-4 text-sm leading-relaxed shadow-sm">
                            {!! nl2br(e($reply->message)) !!}
                            <div class="text-xs text-blue-200 mt-2">{{ $reply->created_at->diffForHumans() }}</div>
                        </div>
                        @else
                        {{-- My bubble --}}
                        <div class="text-[11px] font-semibold text-slate-500 mb-1 text-right">
                            Anda
                        </div>
                        <div class="bubble-user p-4 text-sm leading-relaxed shadow-sm">
                            {!! nl2br(e($reply->message)) !!}
                            <div class="text-xs text-slate-400 mt-2">{{ $reply->created_at->diffForHumans() }}</div>
                        </div>
                        @endif
                    </div>

                    {{-- My avatar (right) --}}
                    @if(!$reply->is_staff_reply)
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-1 shadow-sm"
                         style="background: hsl({{ crc32(auth()->user()->name) % 360 }},60%,55%);">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    @endif
                </div>
                @endif
                @endforeach
            </div>
            @endif

            {{-- ── Reply Form ── --}}
            @if($ticket->status !== 'closed')
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-reply text-blue-500"></i> Tulis Balasan
                </h3>
                <form action="{{ route('pelapor.reply', $ticket->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @error('message')
                    <p class="text-red-500 text-xs flex items-center gap-1">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ $message }}
                    </p>
                    @enderror
                    <textarea name="message" rows="4" required
                              placeholder="Tuliskan balasan atau informasi tambahan yang diperlukan..."
                              class="w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition resize-none leading-relaxed">{{ old('message') }}</textarea>
                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors shadow-sm">
                            <i class="fa-solid fa-paper-plane text-xs"></i> Kirim Balasan
                        </button>
                    </div>
                </form>
            </div>
            @else
            <div class="bg-slate-100 border border-slate-200 rounded-2xl p-5 text-center text-sm text-slate-500">
                <i class="fa-solid fa-lock text-slate-400 text-2xl mb-2 block"></i>
                <p class="font-semibold text-slate-600">Tiket ini telah ditutup</p>
                <p class="text-xs text-slate-400 mt-1">Jika masalah Anda belum terselesaikan, silakan buat tiket pengaduan baru.</p>
                <a href="{{ route('tickets.create') }}"
                   class="mt-3 inline-flex items-center gap-1.5 text-xs text-blue-600 hover:underline font-semibold">
                    <i class="fa-solid fa-plus text-[10px]"></i> Buat Tiket Baru
                </a>
            </div>
            @endif
        </div>

        {{-- ══ RIGHT: Info Panel ══ --}}
        <div class="space-y-4">

            {{-- Ticket Info --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-500"></i> Detail Tiket
                </h3>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Nomor Tiket</dt>
                        <dd class="font-mono font-bold text-slate-800 bg-slate-50 px-3 py-2 rounded-lg text-xs">{{ $ticket->ticket_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Status</dt>
                        <dd>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $sCls }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $sDot }}"></span>{{ $sLabel }}
                            </span>
                        </dd>
                    </div>
                    @if($ticket->priority)
                    <div>
                        <dt class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Prioritas</dt>
                        <dd>
                            @php
                                $prioMap = ['urgent'=>['bg-red-100 text-red-700','Urgent'],'high'=>['bg-orange-100 text-orange-700','High'],'normal'=>['bg-blue-100 text-blue-700','Normal'],'low'=>['bg-green-100 text-green-700','Low']];
                                [$pCls,$pLabel] = $prioMap[$ticket->priority] ?? ['bg-slate-100 text-slate-600','Normal'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $pCls }}">{{ $pLabel }}</span>
                        </dd>
                    </div>
                    @endif
                    @if($ticket->category)
                    <div>
                        <dt class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Kategori</dt>
                        <dd class="text-slate-700 text-sm">{{ $ticket->category->name }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Tanggal Dibuat</dt>
                        <dd class="text-slate-600 text-xs">{{ $ticket->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Terakhir Diperbarui</dt>
                        <dd class="text-slate-600 text-xs">{{ $ticket->updated_at->diffForHumans() }}</dd>
                    </div>
                    @if($ticket->resolved_at)
                    <div>
                        <dt class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 mb-1">Diselesaikan</dt>
                        <dd class="text-emerald-700 font-semibold text-xs">{{ $ticket->resolved_at->format('d M Y, H:i') }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Timeline --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-blue-500"></i> Riwayat
                </h3>
                <div class="space-y-4">
                    {{-- Created --}}
                    <div class="timeline-item">
                        <div class="absolute left-0 top-0 w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            <i class="fa-solid fa-ticket text-[10px]"></i>
                        </div>
                        <div class="text-xs font-semibold text-slate-700">Tiket Dibuat</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $ticket->created_at->format('d M Y, H:i') }}</div>
                    </div>

                    {{-- Replies --}}
                    @foreach($ticket->replies->sortBy('created_at') as $reply)
                    @if(!$reply->is_internal)
                    <div class="timeline-item">
                        <div class="absolute left-0 top-0 w-6 h-6 rounded-full flex items-center justify-center {{ $reply->is_staff_reply ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500' }}">
                            <i class="fa-solid {{ $reply->is_staff_reply ? 'fa-headset' : 'fa-user' }} text-[10px]"></i>
                        </div>
                        <div class="text-xs font-semibold text-slate-700">
                            {{ $reply->is_staff_reply ? 'Dibalas Petugas' : 'Anda Membalas' }}
                        </div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $reply->created_at->diffForHumans() }}</div>
                    </div>
                    @endif
                    @endforeach

                    {{-- Closed --}}
                    @if($ticket->resolved_at)
                    <div class="timeline-item">
                        <div class="absolute left-0 top-0 w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <div class="text-xs font-semibold text-emerald-700">Tiket Ditutup</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $ticket->resolved_at->format('d M Y, H:i') }}</div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Help box --}}
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-info text-amber-500 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="text-xs font-semibold text-amber-800 mb-1">Butuh bantuan lebih lanjut?</p>
                        <p class="text-[11px] text-amber-700">Jika masalah tidak terselesaikan, Anda dapat menghubungi kami langsung atau membuat tiket baru.</p>
                        <a href="{{ route('tickets.create') }}"
                           class="mt-2 inline-flex items-center gap-1 text-[11px] font-semibold text-amber-800 hover:underline">
                            <i class="fa-solid fa-plus text-[10px]"></i> Buat Tiket Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Footer --}}
<footer class="mt-8 border-t border-slate-200 py-5 bg-white text-center text-xs text-slate-400">
    © {{ date('Y') }} Badan Urusan Administrasi Mahkamah Agung RI
</footer>

</body>
</html>
