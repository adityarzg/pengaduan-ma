@extends('layouts.app')

@section('title', 'FAQ – Pengaduan MA')
@section('meta_description', 'Pertanyaan yang sering diajukan seputar layanan pengaduan Helpdesk Mahkamah Agung.')

@section('content')

{{-- ── Page Header ── --}}
<section class="bg-gradient-to-br from-blue-700 to-blue-900 py-16 text-white">
    <div class="max-w-3xl mx-auto px-5 text-center">
        <span class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-semibold px-4 py-1.5 rounded-full uppercase tracking-wider mb-5">
            <i class="fa-solid fa-circle-question"></i> Pusat Bantuan
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-4">Frequently Asked<br>Questions</h1>
        <p class="text-blue-200 text-base max-w-xl mx-auto leading-relaxed">
            Temukan jawaban atas pertanyaan yang paling sering diajukan mengenai layanan pengaduan dan penggunaan aplikasi Helpdesk.
        </p>
    </div>
</section>

{{-- ── FAQ Content ── --}}
<section class="py-16 bg-slate-50">
    <div class="max-w-3xl mx-auto px-5">

        @if($faqs->isEmpty())
        <div class="text-center py-16">
            <div class="w-20 h-20 mx-auto bg-white border border-slate-200 rounded-full flex items-center justify-center mb-4">
                <i class="fa-regular fa-face-frown-open text-3xl text-slate-300"></i>
            </div>
            <p class="text-slate-500 font-medium">Belum ada pertanyaan yang tersedia.</p>
        </div>
        @else
        <div class="space-y-3">
            @foreach($faqs as $faq)
            <div class="faq-item bg-white border border-slate-200 rounded-2xl overflow-hidden hover:shadow-sm transition-shadow">
                <button class="faq-trigger w-full flex items-center justify-between gap-4 px-6 py-4 text-left"
                        onclick="toggleFaq(this)">
                    <span class="font-semibold text-slate-800 text-sm leading-snug">{{ $faq->question }}</span>
                    <div class="faq-icon w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 flex-shrink-0 transition-transform duration-300">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </button>
                <div class="faq-answer px-6 pb-0">
                    <div class="text-slate-500 text-sm leading-relaxed pb-5 border-t border-slate-100 pt-4">
                        {!! $faq->answer !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Contact CTA --}}
        <div class="mt-12 text-center bg-blue-50 border border-blue-100 rounded-2xl p-8">
            <div class="w-14 h-14 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <i class="fa-solid fa-headset text-xl text-blue-600"></i>
            </div>
            <h3 class="font-bold text-slate-800 text-lg mb-2">Belum menemukan jawaban?</h3>
            <p class="text-slate-500 text-sm mb-5">Tim kami siap membantu Anda secara langsung.</p>
            <div class="flex flex-wrap justify-center gap-3">
                @auth
                <a href="{{ route('tickets.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition-colors">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Tiket
                </a>
                @else
                <a href="{{ route('login.external') }}"
                   class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition-colors">
                    <i class="fa-solid fa-paper-plane"></i> Kirim Tiket
                </a>
                @endauth
                <a href="{{ url('/#kontak') }}"
                   class="inline-flex items-center gap-2 border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 font-semibold px-5 py-2.5 rounded-xl text-sm transition-colors">
                    <i class="fa-solid fa-phone"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    const answer = item.querySelector('.faq-answer');
    const icon = btn.querySelector('.faq-icon');
    const isOpen = answer.classList.contains('open');

    // Close all
    document.querySelectorAll('.faq-answer.open').forEach(a => a.classList.remove('open'));
    document.querySelectorAll('.faq-icon.rotate-180').forEach(i => i.classList.remove('rotate-180'));

    if (!isOpen) {
        answer.classList.add('open');
        icon.classList.add('rotate-180');
    }
}

// Open first by default
document.addEventListener('DOMContentLoaded', () => {
    const first = document.querySelector('.faq-trigger');
    if (first) toggleFaq(first);
});
</script>
@endpush

@endsection
