<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Categories
        $faqCat = \App\Models\Category::firstOrCreate(
            ['slug' => 'general'],
            ['name' => 'General', 'type' => 'faq']
        );
        
        $ticketCat = \App\Models\Category::firstOrCreate(
            ['slug' => 'technical-support'],
            ['name' => 'Technical Support', 'type' => 'ticket']
        );

        // FAQs
        \App\Models\Faq::updateOrCreate(
            ['question' => 'Bagaimana cara membuat tiket pengaduan baru?'],
            [
                'answer' => 'Untuk membuat tiket baru, silakan kembali ke halaman Home lalu klik tombol "Buat Tiket" pada bagian Hero. Anda akan diminta untuk mengisi Form yang berisi Nama Lengkap, Email, dan Nomor WhatsApp aktif agar kami dapat mengirimkan notifikasi.',
                'category_id' => $faqCat->id,
                'is_published' => true,
            ]
        );

        \App\Models\Faq::updateOrCreate(
            ['question' => 'Bagaimana cara mengecek status tiket saya?'],
            [
                'answer' => 'Pilih menu tab "Cek Status Tiket" di halaman utama. Anda perlu memasukkan Nomor Tiket yang telah diberikan ke email/WhatsApp Anda saat pertama kali membuat pengaduan.',
                'category_id' => $faqCat->id,
                'is_published' => true,
            ]
        );

        // Announcements
        \App\Models\Announcement::updateOrCreate(
            ['title' => 'Pemadaman Listrik Mahkamah Agung'],
            [
                'content' => 'Sehubungan dengan akan adanya pemadaman aliran listrik pada Mahkamah Agung RI. Maka dengan ini Biro Hukum dan Humas mengumumkan bahwa data center Mahkamah Agung beserta aplikasi-aplikasinya untuk sementara tidak bisa diakses, mulai hari ini Jum\'at, 20 Agustus 2021 pukul 15.30 WIB.',
                'published_at' => now(),
                'is_active' => true,
            ]
        );
    }
}
