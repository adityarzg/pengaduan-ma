@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="section pt-4">
    <div class="container">
        <div class="text-center header-modern-v3 reveal-up">
            <div class="hero-pill">
                <i class='bx bx-check-shield' style="margin-right: 6px;"></i>
                OFFICIAL HELP CENTER
            </div>
            <h1 class="hero-title-max">
                <span class="gradient-text">Pengaduan</span> Terpadu
            </h1>
            <h3 class="hero-subtitle-max">
                Badan Urusan Administrasi <span style="color: var(--primary-color)">Mahkamah Agung</span>
            </h3>
        </div>

        <!-- Premium Tabs -->
        <div class="premium-tabs-wrapper reveal-up" style="animation-delay: 0.2s;">
            <div class="premium-segmented-control">
                <div class="premium-tab-btn active" data-target="kirim">
                    <i class='bx bx-paper-plane'></i>
                    <span>Kirim Tiket</span>
                </div>
                <div class="premium-tab-btn" data-target="lacak">
                    <i class='bx bx-search-alt'></i>
                    <span>Lacak Status</span>
                </div>
            </div>
        </div>

        <!-- Tab Panels -->
        <div id="panel-kirim" class="tab-panel active">
            <div class="grid hero-grid grid-2 align-items-center">
                <div class="hero-image text-center">
                    <img src="{{ asset('images/support_illustration.png') }}" alt="Support Illustration" class="img-fluid hero-illustration" style="max-width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); transform: translateY(-10px);">
                </div>
                <div class="hero-content pl-4 reveal-up" style="animation-delay: 0.4s;">
                    <h2 style="font-size: 38px; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 24px;">Transformasi Layanan <br><span class="text-primary">Masa Depan Administrasi</span></h2>
                    
                    <p class="text-muted mb-4" style="font-size: 17px; line-height: 1.6;">
                        Kami memahami bahwa waktu Anda sangat berharga. Platform Pengaduan BUA dirancang dengan standar teknologi termutakhir untuk memastikan setiap aspirasi dan kendala Anda tertangani secara presisi.
                    </p>
                    <div style="display: flex; gap: 16px; align-items: center;">
                        @auth
                            <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-lg" style="padding: 14px 32px; border-radius: 14px;">Mulai Pengaduan</a>
                        @else
                            <a href="javascript:void(0)" class="btn btn-primary btn-lg trigger-login-modal" style="padding: 14px 32px; border-radius: 14px;">Mulai Pengaduan</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <div id="panel-lacak" class="tab-panel">
            <div class="grid hero-grid grid-2 align-items-center">
                <div class="hero-image text-center">
                    <div style="background: #f5f5f7; border-radius: 40px; padding: 60px; display: inline-block;">
                        <i class='bx bx-radar bx-tada' style="font-size: 120px; color: var(--primary-color);"></i>
                    </div>
                </div>
                <div class="hero-content pl-4">
                    <h2 style="font-size: 38px; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 24px;">Cek Status <br><span class="text-primary">Pengaduan Anda</span></h2>
                    <p class="text-muted mb-4" style="font-size: 17px; line-height: 1.6;">
                        Masukkan nomor tiket yang Anda terima melalui email atau WhatsApp untuk memantau sejauh mana proses penanganan telah dilakukan oleh tim kami.
                    </p>
                    <div class="tracking-input-wrapper">
                        <input type="text" class="tracking-input" placeholder="TKT-XXXX-XXXX">
                        <button class="tracking-btn">Lacak Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Tab Navigation Logic
    document.querySelectorAll('.premium-tab-btn').forEach(button => {
        button.addEventListener('click', () => {
            const target = button.getAttribute('data-target');
            
            // Toggle Buttons
            document.querySelectorAll('.premium-tab-btn').forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            // Toggle Panels
            document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.remove('active'));
            document.getElementById(`panel-${target}`).classList.add('active');
        });
    });
</script>

<!-- Divider -->
<hr class="section-divider">

<!-- Updates Section -->
<section id="pengumuman" class="section" style="padding: 100px 0; background: #fff;">
    <div class="container">
        <div class="text-center mb-5 reveal-up">
            <h2 style="font-size: 42px; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px;">Pengumuman & <span class="text-primary">Update</span></h2>
            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 18px;">Tetap terinformasi dengan pembaruan sistem dan kebijakan terbaru kami.</p>
        </div>
        
        <div class="mx-auto reveal-up" style="max-width: 800px; animation-delay: 0.2s;">
            @forelse($announcements as $announcement)
            <div class="update-card-premium">
                <div class="update-date-badge">
                    <i class='bx bx-calendar' style="margin-right: 4px;"></i>
                    {{ $announcement->published_at ? $announcement->published_at->format('d M Y') : $announcement->created_at->format('d M Y') }}
                </div>
                <div class="update-content">
                    <div class="text-muted line-height-lg" style="font-size: 15px;">
                        {!! $announcement->content !!}
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class='bx bx-news' style="font-size: 64px; color: #f2f2f7; margin-bottom: 20px; display: block;"></i>
                <p class="text-muted">Belum ada pengumuman saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section bg-subtle-gradient" style="padding: 100px 0;">
    <div class="container">
        <div class="text-center mb-5 reveal-up">
            <h2 style="font-size: 42px; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 16px;">Sistem Kerja <span class="text-primary">Terintegrasi</span></h2>
            <p class="text-muted mx-auto" style="max-width: 600px; font-size: 18px;">Alur penanganan pengaduan yang transparan untuk kepastian layanan yang lebih baik.</p>
        </div>
        
        <div class="process-card-v3 reveal-up" style="animation-delay: 0.2s;">
            <div class="grid grid-3 gap-4">
                <div class="step-card-premium">
                    <div class="step-icon-wrapper"><i class='bx bx-edit-alt'></i></div>
                    <h4 style="font-weight: 800; font-size: 20px; margin-bottom: 12px;">Draft Tiket</h4>
                    <p class="text-muted" style="font-size: 15px; line-height: 1.6;">
                        Sampaikan detail permasalahan Anda secara lengkap untuk mempermudah tim kami melakukan identifikasi awal.
                    </p>
                </div>
                <div class="step-card-premium">
                    <div class="step-icon-wrapper" style="color: #ff9500;"><i class='bx bx-sync'></i></div>
                    <h4 style="font-weight: 800; font-size: 20px; margin-bottom: 12px;">Monitoring Aktif</h4>
                    <p class="text-muted" style="font-size: 15px; line-height: 1.6;">
                        Pantau status penanganan secara real-time melalui sistem tracking kami yang tersedia 24/7.
                    </p>
                </div>
                <div class="step-card-premium">
                    <div class="step-icon-wrapper" style="color: #34c759;"><i class='bx bx-check-double'></i></div>
                    <h4 style="font-weight: 800; font-size: 20px; margin-bottom: 12px;">Resolusi Tuntas</h4>
                    <p class="text-muted" style="font-size: 15px; line-height: 1.6;">
                        Dapatkan jawaban resmi dan solusi teknis langsung dari biro terkait dalam waktu singkat.
                    </p>
                </div>
            </div>
            
            <div class="text-center mt-5 pt-4">
                <a href="#" class="btn btn-outline" style="min-width: 280px; padding: 16px; border-radius: 12px; font-weight: 700;">
                    <i class='bx bx-download' style="margin-right: 8px;"></i> Download User Manual (PDF)
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="kontak" class="section text-center position-relative" style="padding: 120px 0; overflow: hidden; background: #fafafa;">
    <div class="container">
        <div class="reveal-up">
            <h2 style="font-size: 42px; font-weight: 800; letter-spacing: -0.03em; margin-bottom: 12px;">Hubungi Tim Kami</h2>
            <p class="text-muted mb-5" style="font-size: 18px;">Expertise Support dari Badan Urusan Administrasi Mahkamah Agung</p>
        </div>
        
        <div class="grid grid-3 gap-4 mt-5 reveal-up" style="animation-delay: 0.2s;">
            <div class="contact-pill-card">
                <div style="width: 48px; height: 48px; background: #000; color: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class='bx bx-map-pin'></i>
                </div>
                <div class="text-left">
                    <h5 style="font-weight: 800; margin-bottom: 8px;">Kantor Pusat</h5>
                    <p class="text-muted" style="font-size: 14px; line-height: 1.6;">
                        Jl. Medan Merdeka Utara No. 9-13.<br>
                        Jakarta Pusat - 10110
                    </p>
                </div>
            </div>
            <div class="contact-pill-card">
                <div style="width: 48px; height: 48px; background: #ff3b30; color: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class='bx bx-envelope'></i>
                </div>
                <div class="text-left">
                    <h5 style="font-weight: 800; margin-bottom: 8px;">Support Email</h5>
                    <p class="text-muted" style="font-size: 14px;">pengaduan.bua@mahkamahagung.go.id</p>
                </div>
            </div>
            <div class="contact-pill-card">
                <div style="width: 48px; height: 48px; background: #34c759; color: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class='bx bx-phone'></i>
                </div>
                <div class="text-left">
                    <h5 style="font-weight: 800; margin-bottom: 8px;">Hotline</h5>
                    <p class="text-muted" style="font-size: 14px; line-height: 1.6;">
                        (021) 3843348<br>
                        (021) 3810350
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
