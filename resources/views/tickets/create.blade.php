@extends('layouts.app')

@section('title', 'Buat Tiket Pengaduan Baru')

@section('content')
<section class="section">
    <div class="container" style="max-width: 800px;">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold text-uppercase">Buat Tiket Pengaduan</h2>
            <p class="text-muted">Silakan isi formulir di bawah ini untuk mengirimkan pengaduan Anda.</p>
        </div>

        @if(session('success'))
        <div class="pengumuman-card mb-5" style="background-color: #f0fdf4; border-color: #bbf7d0;">
            <div class="d-flex align-items-center gap-4">
                <div class="option-icon" style="background-color: #22c55e; color: white;">
                    <i class='bx bx-check-circle'></i>
                </div>
                <div>
                    <h4 class="font-weight-bold" style="color: #166534;">Berhasil!</h4>
                    <p style="color: #166534;">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white p-5 shadow-lg border-radius-xl">
            <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="grid grid-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="requester_name" class="form-control @error('requester_name') is-invalid @enderror" value="{{ old('requester_name') }}" required placeholder="Contoh: Aditya Rzg">
                        @error('requester_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="requester_email" class="form-control @error('requester_email') is-invalid @enderror" value="{{ old('requester_email') }}" required placeholder="email@contoh.com">
                        @error('requester_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-2 gap-4">
                    <div class="form-group">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="requester_whatsapp" class="form-control @error('requester_whatsapp') is-invalid @enderror" value="{{ old('requester_whatsapp') }}" required placeholder="0812xxxxxxxx">
                        @error('requester_whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori Layanan</label>
                        <select name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Subjek Pengaduan</label>
                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required placeholder="Contoh: Masalah login e-Court">
                    @error('subject')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Masalah</label>
                    <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required placeholder="Jelaskan secara detail masalah yang Anda alami...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Lampiran (Opsional)</label>
                    <input type="file" name="attachments[]" class="form-control @error('attachments.*') is-invalid @enderror" multiple accept="image/*,.pdf">
                    <small class="text-muted d-block mt-2">Dapat mengunggah lebih dari 1 file (Format: JPG, PNG, PDF. Maks: 2MB per file)</small>
                    @error('attachments.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-5 text-center">
                    <button type="submit" class="btn btn-primary" style="padding: 14px 40px; width: 100%;">Kirim Pengaduan Sekarang</button>
                    <a href="{{ url('/') }}" class="d-block mt-4 text-muted font-size-sm">Kembali ke Beranda</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
