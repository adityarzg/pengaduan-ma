@extends('layouts.app')

@section('content')
<!-- Header Banner Option -->
<section class="section pt-4 bg-light" style="border-bottom: 2px dashed #bfdbfe;">
    <div class="container text-center">
        <span class="text-primary text-uppercase font-weight-bold" style="letter-spacing: 2px; font-size: 14px;">BANTUAN TIKET</span>
        <h1 class="font-weight-bold mt-2" style="font-size: 36px;">Frequently Asked Questions</h1>
        <p class="text-muted mt-3 font-size-sm mx-auto" style="max-width: 600px;">
            Temukan jawaban untuk pertanyaan yang paling sering diajukan mengenai layanan pengaduan dan penggunaan aplikasi Helpdesk.
        </p>
    </div>
</section>

<!-- FAQ Accordion Area -->
<section class="section py-5 mb-5">
    <div class="container" style="max-width: 800px;">
        <div class="faq-container">
            
            @forelse($faqs as $faq)
            <!-- Item {{ $loop->iteration }} -->
            <div class="faq-item {{ $loop->first ? 'active' : '' }}">
                <button class="faq-button">
                    <span>{{ $faq->question }}</span>
                    <i class='bx bx-chevron-down faq-icon'></i>
                </button>
                <div class="faq-content">
                    <div class="text-muted line-height-lg font-size-sm m-0 p-4 pt-0">
                        {!! $faq->answer !!}
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-muted">Belum ada pertanyaan yang tersedia.</p>
            @endforelse

        </div>
    </div>
</section>

<!-- Simple vanilla JS for Accordion -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const faqButtons = document.querySelectorAll('.faq-button');
        
        faqButtons.forEach(button => {
            button.addEventListener('click', () => {
                const faqItem = button.parentElement;
                
                // Close others
                document.querySelectorAll('.faq-item').forEach(item => {
                    if (item !== faqItem) {
                        item.classList.remove('active');
                    }
                });

                // Toggle current
                faqItem.classList.toggle('active');
            });
        });
    });
</script>
@endsection
