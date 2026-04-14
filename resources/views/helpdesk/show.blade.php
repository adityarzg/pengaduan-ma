<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ticket->ticket_number }} – Helpdesk Pengaduan MA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }
        #sidebar { width: 256px; min-height: 100vh; background: #0f172a; transition: width .25s ease; flex-shrink: 0; display: flex; flex-direction: column; }
        #sidebar.collapsed { width: 68px; }
        #sidebar.collapsed .nav-label, #sidebar.collapsed .nav-section,
        #sidebar.collapsed .logo-text, #sidebar.collapsed .user-info { display: none; }
        #sidebar.collapsed .nav-item { justify-content: center; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 9px 14px; border-radius: 8px; font-size: 13.5px; font-weight: 500; color: #94a3b8; transition: background .15s, color .15s; cursor: pointer; text-decoration: none; }
        .nav-item:hover { background: rgba(255,255,255,.07); color: #e2e8f0; }
        .nav-item.active { background: #1e40af; color: #fff; }
        .nav-item .icon { width: 18px; text-align: center; font-size: 15px; flex-shrink: 0; }
        ::-webkit-scrollbar { width: 5px; } ::-webkit-scrollbar-track { background: transparent; } ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Chat bubbles */
        .bubble-staff    { background: #1e40af; color: white; border-radius: 16px 16px 4px 16px; }
        .bubble-user     { background: white; color: #1e293b; border-radius: 16px 16px 16px 4px; border: 1px solid #e2e8f0; }
        .bubble-internal { background: #fef9c3; color: #713f12; border-radius: 16px 16px 4px 16px; border: 1px dashed #fbbf24; }

        /* SweetAlert2 Custom */
        .swal2-popup { border-radius: 20px !important; font-family: 'Inter', sans-serif !important; }
        .swal2-title { font-size: 1.1rem !important; font-weight: 700 !important; color: #0f172a !important; }
        .swal2-html-container { font-size: 0.875rem !important; color: #64748b !important; }
        .swal2-confirm { border-radius: 10px !important; font-weight: 600 !important; font-size: 13px !important; padding: 10px 22px !important; }
        .swal2-cancel  { border-radius: 10px !important; font-weight: 600 !important; font-size: 13px !important; padding: 10px 22px !important; }
        .swal2-icon { margin: 1.5rem auto 0.5rem !important; }
    </style>
</head>
<body x-data="{ sidebarOpen: true }">

<div class="flex" style="min-height:100vh;">

    {{-- ═ SIDEBAR ═ --}}
    <aside id="sidebar" :class="sidebarOpen ? '' : 'collapsed'" class="flex flex-col" style="position:sticky;top:0;height:100vh;overflow-y:auto;">
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10 flex-shrink-0">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center font-bold text-white text-xs flex-shrink-0">MA</div>
            <div class="logo-text"><div class="text-white font-bold text-sm">Pengaduan MA</div><div class="text-slate-400 text-[11px]">Helpdesk Admin</div></div>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mb-2">Menu Utama</div>
            <a href="{{ route('helpdesk.overview') }}" class="nav-item"><i class="fa-solid fa-chart-pie icon"></i><span class="nav-label">Overview</span></a>
            <a href="{{ route('helpdesk.dashboard') }}" class="nav-item active"><i class="fa-solid fa-ticket icon"></i><span class="nav-label">Semua Tiket</span><span class="nav-label ml-auto bg-slate-700 text-slate-300 text-[10px] px-2 py-0.5 rounded-full">{{ $counts['all'] }}</span></a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'open']) }}" class="nav-item"><i class="fa-regular fa-envelope-open icon"></i><span class="nav-label">Baru / Open</span>@if($counts['open']>0)<span class="nav-label ml-auto bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['open'] }}</span>@endif</a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'customer-reply']) }}" class="nav-item"><i class="fa-solid fa-reply icon"></i><span class="nav-label">Perlu Dibalas</span>@if($counts['customer-reply']>0)<span class="nav-label ml-auto bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full">{{ $counts['customer-reply'] }}</span>@endif</a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'answered']) }}" class="nav-item"><i class="fa-solid fa-check-circle icon"></i><span class="nav-label">Sudah Dijawab</span></a>
            <a href="{{ route('helpdesk.dashboard', ['status' => 'closed']) }}" class="nav-item"><i class="fa-solid fa-lock icon"></i><span class="nav-label">Ditutup</span></a>

            @if(in_array(auth()->user()->role, ['super-admin','admin']))
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Administrasi</div>
            <a href="{{ route('admin.users.index') }}" class="nav-item"><i class="fa-solid fa-users-gear icon"></i><span class="nav-label">Manajemen User</span></a>
            <a href="{{ route('admin.monitoring.index') }}" class="nav-item"><i class="fa-solid fa-chart-line icon"></i><span class="nav-label">Monitoring Petugas</span></a>
            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Konten</div>
            <a href="{{ route('admin.announcements.index') }}" class="nav-item"><i class="fa-solid fa-bullhorn icon"></i><span class="nav-label">Pengumuman</span></a>
            @endif

            <div class="nav-section text-slate-500 text-[10px] font-semibold uppercase tracking-widest px-2 mt-5 mb-2">Lainnya</div>
            <a href="/faq" class="nav-item"><i class="fa-regular fa-lightbulb icon"></i><span class="nav-label">FAQ</span></a>
            <a href="/syarat" class="nav-item"><i class="fa-solid fa-file-lines icon"></i><span class="nav-label">Syarat & Ketentuan</span></a>
        </nav>
        <div class="px-3 py-4 border-t border-white/10 flex-shrink-0">
            <div class="flex items-center gap-3 user-info">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
                <div class="overflow-hidden"><div class="text-white text-xs font-semibold truncate">{{ auth()->user()->name ?? 'Admin' }}</div><div class="text-slate-400 text-[11px] truncate">{{ auth()->user()->email ?? '' }}</div></div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3" id="logoutForm">@csrf
                <button type="button" onclick="confirmLogout()" class="nav-item w-full text-left hover:text-red-400">
                    <i class="fa-solid fa-right-from-bracket icon"></i><span class="nav-label">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ═ MAIN ═ --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-20">
            <button @click="sidebarOpen = !sidebarOpen" class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <i class="fa-solid fa-house text-xs"></i><span>/</span>
                <a href="{{ route('helpdesk.dashboard') }}" class="hover:text-blue-600">Helpdesk</a><span>/</span>
                <span class="text-slate-800 font-medium">Tiket</span><span>/</span>
                <span class="text-blue-600 font-medium">{{ $ticket->ticket_number }}</span>
            </div>
            <div class="ml-auto flex items-center gap-2">
                {{-- Status badge --}}
                @php
                    $statusMap = ['open'=>['Open','bg-amber-100 text-amber-700'],'customer-reply'=>['Perlu Balas','bg-red-100 text-red-700'],'answered'=>['Dijawab','bg-emerald-100 text-emerald-700'],'closed'=>['Ditutup','bg-slate-100 text-slate-600']];
                    [$sLabel,$sCls] = $statusMap[$ticket->status] ?? [$ticket->status, 'bg-slate-100 text-slate-600'];
                @endphp
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $sCls }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>{{ $sLabel }}
                </span>

                {{-- Handler info --}}
                @if($ticket->handler)
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                    <i class="fa-solid fa-user-shield text-[10px]"></i>
                    <span>{{ $ticket->handler->name }}</span>
                    @if($ticket->taken_over_at)
                    <span class="text-orange-500 ml-0.5" title="Di-takeover {{ $ticket->taken_over_at->format('d M Y H:i') }}">⇄</span>
                    @endif
                </span>
                @else
                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-50 text-slate-400 border border-slate-200">
                    <i class="fa-solid fa-user-question text-[10px]"></i> Belum ditangani
                </span>
                @endif

                {{-- Takeover button (hanya tampil jika tiket aktif, ada handler, dan bukan milik user ini) --}}
                @if($ticket->status !== 'closed' && $ticket->handled_by && $ticket->handled_by !== auth()->id())
                <button type="button" id="btnTakeover"
                        class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-right-left text-xs"></i> Takeover
                </button>
                {{-- Hidden takeover form --}}
                <form id="takeoverForm" action="{{ route('helpdesk.takeover', $ticket->id) }}" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="reason" id="takeoverReason">
                </form>
                @endif

                {{-- Close ticket button --}}
                @if($ticket->status !== 'closed')
                <form action="{{ route('helpdesk.close', $ticket->id) }}" method="POST" id="closeTicketForm">
                    @csrf
                    <button type="button" id="btnTutupTiket"
                            class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-lock text-xs"></i> Tutup Tiket
                    </button>
                </form>
                @endif

                <a href="{{ route('helpdesk.dashboard') }}" class="inline-flex items-center gap-1.5 border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
                </a>
            </div>
        </header>

        {{-- Content --}}
        <main class="p-6">

            <div class="grid lg:grid-cols-3 gap-5">

                {{-- ── LEFT: Conversation ── --}}
                <div class="lg:col-span-2 space-y-4">

                    {{-- Ticket Header Card --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-base flex-shrink-0"
                                 style="background: hsl({{ crc32($ticket->requester_name) % 360 }},60%,55%);">
                                {{ strtoupper(substr($ticket->requester_name, 0, 2)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h1 class="text-lg font-extrabold text-slate-900 leading-tight">{{ $ticket->subject }}</h1>
                                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1.5 text-xs text-slate-500">
                                    <span><i class="fa-solid fa-user mr-1"></i>{{ $ticket->requester_name }}</span>
                                    <span><i class="fa-solid fa-envelope mr-1"></i>{{ $ticket->requester_email }}</span>
                                    @if($ticket->requester_whatsapp)
                                    <span><i class="fa-brands fa-whatsapp mr-1 text-green-500"></i>{{ $ticket->requester_whatsapp }}</span>
                                    @endif
                                    <span><i class="fa-regular fa-clock mr-1"></i>{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Original message --}}
                        <div class="mt-5 pl-16">
                            <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 text-sm text-slate-700 leading-relaxed">
                                {!! nl2br(e($ticket->description)) !!}
                            </div>

                            {{-- Attachments --}}
                            @if($ticket->attachments->count())
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach($ticket->attachments as $att)
                                <a href="{{ Storage::url($att->file_path) }}" target="_blank"
                                   class="flex items-center gap-2 bg-white border border-slate-200 text-slate-600 hover:text-blue-700 hover:border-blue-300 text-xs font-medium px-3 py-1.5 rounded-lg transition-colors">
                                    <i class="fa-solid fa-paperclip text-slate-400"></i> {{ $att->file_name ?? basename($att->file_path) }}
                                </a>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- ── Replies ── --}}
                    @if($ticket->replies->count())
                    <div class="space-y-3">
                        @foreach($ticket->replies as $reply)
                        <div class="flex {{ $reply->is_staff_reply ? 'justify-end' : 'justify-start' }} gap-3">
                            @if(!$reply->is_staff_reply)
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-1"
                                 style="background: hsl({{ crc32($ticket->requester_name) % 360 }},60%,55%);">
                                {{ strtoupper(substr($ticket->requester_name, 0, 2)) }}
                            </div>
                            @endif

                            <div class="max-w-[75%]">
                                @if($reply->is_internal)
                                {{-- Internal note --}}
                                <div class="bubble-internal p-4 text-sm leading-relaxed">
                                    <div class="flex items-center gap-1.5 mb-2 text-xs font-semibold text-amber-700">
                                        <i class="fa-solid fa-lock text-xs"></i> Catatan Internal
                                    </div>
                                    {!! nl2br(e($reply->message)) !!}
                                    <div class="text-xs text-amber-600 mt-2">{{ $reply->created_at->diffForHumans() }}</div>
                                </div>
                                @elseif($reply->is_staff_reply)
                                {{-- Staff reply --}}
                                <div class="bubble-staff p-4 text-sm leading-relaxed">
                                    <div class="flex items-center gap-1.5 mb-1 text-xs font-semibold text-blue-200">
                                        <i class="fa-solid fa-headset text-xs"></i>
                                        {{ $reply->user?->name ?? 'Petugas Helpdesk' }}
                                    </div>
                                    {!! nl2br(e($reply->message)) !!}
                                    <div class="text-xs text-blue-300 mt-2">{{ $reply->created_at->diffForHumans() }}</div>
                                </div>
                                @else
                                {{-- User reply --}}
                                <div class="bubble-user p-4 text-sm leading-relaxed">
                                    <div class="flex items-center gap-1.5 mb-1 text-xs font-semibold text-slate-500">
                                        <i class="fa-solid fa-user text-xs"></i> {{ $ticket->requester_name }}
                                    </div>
                                    {!! nl2br(e($reply->message)) !!}
                                    <div class="text-xs text-slate-400 mt-2">{{ $reply->created_at->diffForHumans() }}</div>
                                </div>
                                @endif
                            </div>

                            @if($reply->is_staff_reply)
                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-1">
                                {{ strtoupper(substr($reply->user?->name ?? 'AD', 0, 2)) }}
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif

                    {{-- ── Reply Form ── --}}
                    @if($ticket->status !== 'closed')
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5" x-data="{ internal: false }">
                        <h3 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane text-blue-500"></i> Tulis Balasan
                        </h3>
                        <form action="{{ route('helpdesk.reply', $ticket->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <textarea name="message" rows="4" required
                                      :placeholder="internal ? 'Tulis catatan internal (hanya dilihat staff)...' : 'Tulis balasan kepada pengadu...'"
                                      class="w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition resize-none leading-relaxed"
                                      :class="internal ? 'border-amber-300 bg-amber-50 focus:ring-amber-400' : ''"></textarea>
                            <input type="hidden" name="is_internal" :value="internal ? '1' : '0'">
                            <div class="flex items-center justify-between">
                                <label class="flex items-center gap-2 cursor-pointer select-none text-sm">
                                    <div class="relative">
                                        <input type="checkbox" class="sr-only" x-model="internal">
                                        <div class="w-10 h-5 rounded-full transition-colors" :class="internal ? 'bg-amber-400' : 'bg-slate-200'"></div>
                                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform" :class="internal ? 'translate-x-5' : ''"></div>
                                    </div>
                                    <span class="text-slate-600" :class="internal ? 'text-amber-700 font-medium' : ''">
                                        Catatan Internal (hanya dilihat Staff)
                                    </span>
                                </label>
                                <button type="submit"
                                        class="inline-flex items-center gap-2 text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors"
                                        :class="internal ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-blue-700 hover:bg-blue-800 text-white'">
                                    <i class="fa-solid fa-paper-plane text-xs"></i> Kirim Balasan
                                </button>
                            </div>
                        </form>
                    </div>
                    @else
                    <div class="bg-slate-100 border border-slate-200 rounded-2xl p-5 text-center text-sm text-slate-500">
                        <i class="fa-solid fa-lock text-slate-400 text-xl mb-2 block"></i>
                        Tiket ini sudah ditutup. Tidak bisa menambahkan balasan baru.
                    </div>
                    @endif
                </div>

                {{-- ── RIGHT: Info Panel ── --}}
                <div class="space-y-4">

                        {{-- Panel Penanggung Jawab --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-user-shield text-blue-500"></i> Penanggung Jawab
                        </h3>
                        @if($ticket->handler)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr($ticket->handler->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800 text-sm">{{ $ticket->handler->name }}</div>
                                <div class="text-xs text-slate-400">{{ $ticket->handler->department ?? 'Helpdesk' }}</div>
                                @if($ticket->first_response_at)
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    <i class="fa-regular fa-clock mr-1"></i>Respon pertama: {{ $ticket->first_response_at->diffForHumans() }}
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Info Takeover --}}
                        @if($ticket->taken_over_at)
                        <div class="mt-3 p-3 bg-orange-50 border border-orange-100 rounded-xl text-xs">
                            <div class="font-semibold text-orange-700 flex items-center gap-1.5 mb-1">
                                <i class="fa-solid fa-right-left"></i> Riwayat Takeover
                            </div>
                            <div class="text-orange-600">
                                Diambilalih dari <strong>{{ $ticket->takenOverFrom?->name ?? 'Petugas sebelumnya' }}</strong>
                            </div>
                            <div class="text-orange-500 mt-0.5">{{ $ticket->taken_over_at->format('d M Y, H:i') }}</div>
                            @if($ticket->taken_over_reason)
                            <div class="mt-1 text-orange-600 italic">"{{ $ticket->taken_over_reason }}"</div>
                            @endif
                        </div>
                        @endif
                        @else
                        <div class="text-center py-4 text-slate-400">
                            <i class="fa-solid fa-user-question text-2xl text-slate-200 mb-2 block"></i>
                            <span class="text-sm">Belum ada penanggung jawab.</span>
                            <p class="text-xs mt-1">Balas tiket ini untuk menjadi penanggung jawab.</p>
                        </div>
                        @endif
                    </div>

                    {{-- Ticket Info --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-circle-info text-blue-500"></i> Informasi Tiket
                        </h3>
                        <dl class="space-y-3 text-sm">
                            <div>
                                <dt class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">Nomor Tiket</dt>
                                <dd class="font-mono font-semibold text-slate-800 bg-slate-50 px-3 py-1.5 rounded-lg text-xs">{{ $ticket->ticket_number }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">Status</dt>
                                <dd><span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $sCls }}"><span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>{{ $sLabel }}</span></dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">Prioritas</dt>
                                <dd>
                                    @php
                                        $prioMap = ['urgent'=>['Urgent','bg-red-100 text-red-700'],'high'=>['High','bg-orange-100 text-orange-700'],'normal'=>['Normal','bg-blue-100 text-blue-700'],'medium'=>['Normal','bg-blue-100 text-blue-700'],'low'=>['Low','bg-slate-100 text-slate-600']];
                                        [$pLabel,$pCls] = $prioMap[$ticket->priority ?? 'normal'] ?? ['Normal','bg-blue-100 text-blue-700'];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $pCls }}">{{ $pLabel }}</span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">Kategori</dt>
                                <dd class="text-slate-700">{{ $ticket->category?->name ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">Dibuat</dt>
                                <dd class="text-slate-700">{{ $ticket->created_at->format('d M Y, H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">Terakhir Update</dt>
                                <dd class="text-slate-700">{{ $ticket->updated_at->diffForHumans() }}</dd>
                            </div>
                            @if($ticket->resolved_at)
                            <div>
                                <dt class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">Diselesaikan</dt>
                                <dd class="text-emerald-700 font-medium">{{ $ticket->resolved_at->format('d M Y, H:i') }}</dd>
                            </div>
                            @endif
                        </dl>
                    </div>

                    {{-- Contact Info --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-user text-blue-500"></i> Data Pemohon
                        </h3>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-11 h-11 rounded-full flex items-center justify-center text-white font-bold text-base flex-shrink-0"
                                 style="background: hsl({{ crc32($ticket->requester_name) % 360 }},60%,55%);">
                                {{ strtoupper(substr($ticket->requester_name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800 text-sm">{{ $ticket->requester_name }}</div>
                                <div class="text-xs text-slate-400">Pengadu</div>
                            </div>
                        </div>
                        <div class="space-y-2.5 text-sm">
                            <a href="mailto:{{ $ticket->requester_email }}"
                               class="flex items-center gap-3 text-slate-600 hover:text-blue-600 group transition-colors">
                                <div class="w-7 h-7 rounded-lg bg-slate-50 group-hover:bg-blue-50 flex items-center justify-center text-slate-400 group-hover:text-blue-500 transition-colors">
                                    <i class="fa-solid fa-envelope text-xs"></i>
                                </div>
                                <span class="text-xs truncate">{{ $ticket->requester_email }}</span>
                            </a>
                            @if($ticket->requester_whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $ticket->requester_whatsapp) }}" target="_blank"
                               class="flex items-center gap-3 text-slate-600 hover:text-green-600 group transition-colors">
                                <div class="w-7 h-7 rounded-lg bg-slate-50 group-hover:bg-green-50 flex items-center justify-center text-slate-400 group-hover:text-green-500 transition-colors">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                </div>
                                <span class="text-xs">{{ $ticket->requester_whatsapp }}</span>
                            </a>
                            @endif
                        </div>
                    </div>

                    {{-- Timeline --}}
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-clock-rotate-left text-blue-500"></i> Timeline
                        </h3>
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-ticket text-xs"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-700">Tiket Dibuat</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $ticket->created_at->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                            @foreach($ticket->replies->sortBy('created_at') as $reply)
                            <div class="flex gap-3">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 {{ $reply->is_internal ? 'bg-amber-100 text-amber-600' : ($reply->is_staff_reply ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500') }}">
                                    <i class="fa-solid {{ $reply->is_internal ? 'fa-lock' : ($reply->is_staff_reply ? 'fa-headset' : 'fa-user') }} text-[10px]"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-700">
                                        {{ $reply->is_internal ? 'Catatan Internal' : ($reply->is_staff_reply ? 'Dibalas Staff' : 'Balasan Pengadu') }}
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $reply->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            @endforeach
                            @if($ticket->resolved_at)
                            <div class="flex gap-3">
                                <div class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-emerald-700">Tiket Ditutup</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $ticket->resolved_at->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script>
// ─── SweetAlert2: Tutup Tiket ─────────────────────────────────────────────────
const btnTutup = document.getElementById('btnTutupTiket');
if (btnTutup) {
    btnTutup.addEventListener('click', function () {
        Swal.fire({
            title: 'Tutup Tiket Ini?',
            html: `
                <p style="color:#64748b;font-size:14px;">Setelah ditutup, tiket tidak dapat dibalas lagi.</p>
                <div style="display:flex;align-items:center;gap:8px;background:#f1f5f9;border-radius:10px;padding:12px 14px;margin-top:12px;text-align:left;">
                    <i class="fa-solid fa-ticket" style="color:#3b82f6;font-size:16px;flex-shrink:0;"></i>
                    <div>
                        <div style="font-size:12px;font-weight:600;color:#0f172a;">{{ addslashes($ticket->subject) }}</div>
                        <div style="font-size:11px;color:#94a3b8;">{{ $ticket->ticket_number }}</div>
                    </div>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-lock" style="margin-right:6px;"></i>Ya, Tutup Tiket',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#1e293b',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            focusCancel: true,
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading state
                btnTutup.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="margin-right:6px;"></i>Menutup...';
                btnTutup.disabled = true;
                document.getElementById('closeTicketForm').submit();
            }
        });
    });
}

// ─── SweetAlert2: Takeover Tiket ──────────────────────────────────────────────
const btnTakeover = document.getElementById('btnTakeover');
if (btnTakeover) {
    btnTakeover.addEventListener('click', function () {
        Swal.fire({
            title: 'Takeover Tiket?',
            html: `
                <p style="color:#64748b;font-size:14px;margin-bottom:15px;">Anda akan mengambil alih penanganan tiket ini dari petugas sebelumnya.</p>
                <div style="text-align:left;">
                    <label style="font-size:12px;font-weight:600;color:#0f172a;margin-bottom:6px;display:block;">Alasan Takeover (opsional)</label>
                    <textarea id="swal-takeover-reason" class="swal2-textarea" style="margin:0;width:100%;font-size:13px;border-radius:10px;min-height:80px;" placeholder="Tulis alasan mengambil alih..."></textarea>
                </div>
            `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: '<i class="fa-solid fa-right-left" style="margin-right:6px;"></i>Ya, Takeover',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#f97316',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            focusConfirm: false,
            preConfirm: () => {
                return document.getElementById('swal-takeover-reason').value;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('takeoverReason').value = result.value;
                btnTakeover.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="margin-right:6px;"></i>Takeover...';
                btnTakeover.disabled = true;
                document.getElementById('takeoverForm').submit();
            }
        });
    });
}

// ─── SweetAlert2: Logout ─────────────────────────────────────────────────────
function confirmLogout() {
    Swal.fire({
        title: 'Keluar dari Sistem?',
        text: 'Anda akan logout dari panel helpdesk.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-right-from-bracket" style="margin-right:6px;"></i>Ya, Logout',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logoutForm').submit();
        }
    });
}

// ─── SweetAlert2: Flash Messages (dari Laravel session) ──────────────────────
@if(session('success'))
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'success',
    title: '{{ addslashes(session('success')) }}',
    showConfirmButton: false,
    timer: 3500,
    timerProgressBar: true,
    customClass: { popup: 'swal2-toast-custom' }
});
@endif

@if(session('error'))
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: '{{ addslashes(session('error')) }}',
    showConfirmButton: false,
    timer: 4000,
    timerProgressBar: true,
});
@endif
</script>

</body>
</html>
