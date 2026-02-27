@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="section pt-4">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-primary text-uppercase font-weight-bold" style="letter-spacing: 2px; font-size: 14px;">LAYANAN</span>
            <h1 class="font-weight-bold mt-2" style="font-size: 40px;">Pengaduan</h1>
            <h3 class="font-weight-normal text-muted" style="font-size: 28px;">Badan Urusan Administrasi</h3>
        </div>

        <!-- Custom Tabs -->
        <div class="tabs-container d-flex justify-content-center mb-5">
            <div class="tab-item active">
                <i class='bx bx-purchase-tag-alt tab-icon text-primary'></i>
                <span>Kirim Tiket</span>
            </div>
            <div class="tab-item text-muted">
                <i class='bx bx-receipt tab-icon'></i>
                <span>Cek Status Tiket</span>
            </div>
        </div>

        <div class="grid hero-grid grid-2 align-items-center">
            <div class="hero-image text-center">
                <!-- Support Illustration -->
                <img src="{{ asset('images/support_illustration.png') }}" alt="Support Illustration" class="img-fluid hero-illustration" style="max-width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); transform: translateY(-10px);">
            </div>
            <div class="hero-content pl-4">
                <h2 class="font-weight-bold mb-2">Ruang Lingkup Pengaduan</h2>
                <h3 class="font-weight-normal text-muted mb-4">Badan Urusan Administrasi</h3>
                
                <p class="text-muted mb-4 line-height-lg">
                    Pengaduan Badan Urusan Administrasi ialah pelayanan untuk membantu pengaduan terkait biro - biro yang ada di Badan Urusan Administrasi, silahkan kirimkan Tiket Pengaduan, petugas Pengaduan akan merespon anda berdasarkan antrian tiket helpdesk yang masuk. Sementara untuk pelayanan lain dalam pengembangan.
                </p>
                <p class="text-muted mb-4 line-height-lg">
                    Untuk mulai layanan, silahkan mengirimkan pertanyaan anda dengan menekan tombol Buat Tiket. Dengan anda mengirimkan tiket pertanyaan, anda setuju dengan Syarat dan Ketentuan Pengaduan.
                </p>
                @auth
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-lg mt-2">Buat Tiket</a>
                @else
                    <a href="javascript:void(0)" class="btn btn-primary btn-lg mt-2 trigger-login-modal">Buat Tiket</a>
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- Divider -->
<hr class="section-divider">

<!-- Pengumuman Section -->
<section id="pengumuman" class="section bg-light" style="padding: 60px 0;">
    <div class="container text-center">
        <h2 class="font-weight-bold mb-5 text-uppercase" style="letter-spacing: 1px;">Pengumuman</h2>
        
        @forelse($announcements as $announcement)
        <div class="pengumuman-card mx-auto text-left mb-4">
            <p class="font-weight-bold mb-2">{{ $announcement->published_at ? $announcement->published_at->format('d-m-Y h:i A') : $announcement->created_at->format('d-m-Y h:i A') }}</p>
            <div class="text-muted line-height-lg">
                {!! $announcement->content !!}
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada pengumuman saat ini.</p>
        @endforelse
    </div>
</section>

<!-- Process Section -->
<section class="section" style="padding: 80px 0;">
    <div class="container">
        <h2 class="font-weight-bold mb-5 w-50" style="font-size: 32px; line-height: 1.3;">Bagaimana <span class="text-muted font-weight-normal">proses mengajukan pertanyaan melalui Pengaduan</span></h2>
        
        <div class="process-card shadow-lg p-5 bg-white border-radius-xl">
            <div class="grid grid-3 gap-4">
                <div class="process-step">
                    <h4 class="font-weight-bold mb-3">Buat Tiket</h4>
                    <p class="text-muted font-size-sm line-height-lg">
                        Klik pada tombol Buat Tiket, tulis Nama Lengkap, email dan nomor whatsapp untuk mendapatkan notifikasi penanganan permasalahan anda.
                    </p>
                </div>
                <div class="process-step border-left pl-4">
                    <h4 class="font-weight-bold mb-3">Cek Status Tiket</h4>
                    <p class="text-muted font-size-sm line-height-lg">
                        Jika anda tidak mendapatkan notifikasi tindak lanjut permasalahan anda, anda dapat mengecek status tiket anda pada menu Cek Status Tiket.
                    </p>
                </div>
                <div class="process-step border-left pl-4">
                    <h4 class="font-weight-bold mb-3">Membalas atau Tutup Tiket</h4>
                    <p class="text-muted font-size-sm line-height-lg">
                        Setelah anda memperoleh jawaban atas permasalahan anda, anda dapat menutup tiket pengaduan atau kembali menanyakan permasalahan yang sama dengan cara menekan tombol balas. Jika permasalahan yang diajukan berbeda, anda juga dapat membuat tiket baru.
                    </p>
                </div>
            </div>
            
            <div class="text-center mt-5 pt-4">
                <a href="#" class="btn btn-outline" style="min-width: 250px;">Download Panduan Pengaduan</a>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="kontak" class="section text-center position-relative" style="padding: 80px 0 120px 0; overflow: hidden;">
    <div class="container">
        <span class="text-primary text-uppercase font-weight-bold mb-3 d-block" style="letter-spacing: 2px; font-size: 14px;">HUBUNGI KAMI</span>
        <h2 class="font-weight-bold mt-2" style="font-size: 36px;">Tim Pengaduan</h2>
        <h3 class="font-weight-normal text-muted mb-5" style="font-size: 28px;">Badan Urusan Administrasi</h3>
        
        <div class="grid grid-3 gap-4 mt-5 pt-4 text-left contact-grid">
            <div class="contact-item d-flex align-items-start gap-4">
                <div class="icon-circle bg-dark text-white shadow-sm flex-shrink-0">
                    <i class='bx bx-map font-size-xl'></i>
                </div>
                <div>
                    <p class="text-muted line-height-lg font-size-sm">
                        <strong class="text-main">Badan Urusan Administrasi</strong><br>
                        Jl. Medan Merdeka Utara No. 9-13.<br>
                        Jakarta Pusat - DKI Jakarta Indonesia 10110
                    </p>
                </div>
            </div>
            <div class="contact-item d-flex align-items-start gap-4">
                <div class="icon-circle bg-danger text-white shadow-sm flex-shrink-0">
                    <i class='bx bx-envelope font-size-xl'></i>
                </div>
                <div>
                    <p class="text-muted line-height-lg font-size-sm pt-2">
                        pengaduan.bua@mahkamahagung.go.id
                    </p>
                </div>
            </div>
            <div class="contact-item d-flex align-items-start gap-4">
                <div class="icon-circle bg-info text-white shadow-sm flex-shrink-0">
                    <i class='bx bx-phone font-size-xl'></i>
                </div>
                <div>
                    <p class="text-muted line-height-lg font-size-sm table-nums">
                        (021) 3843348 ext 591, 592, 593, 2836<br>
                        (021) 3810350 ext 591, 592, 593, 2836<br>
                        (021) 3457661 ext 591, 592, 593, 2836
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
