<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Support\Str;

class TicketDummySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'IT Support', 'slug' => 'it-support', 'type' => 'ticket'],
            ['name' => 'Sarana & Prasarana', 'slug' => 'sarpras', 'type' => 'ticket'],
            ['name' => 'Kepegawaian', 'slug' => 'kepegawaian', 'type' => 'ticket'],
            ['name' => 'Keuangan', 'slug' => 'keuangan', 'type' => 'ticket'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $ticketCategories = Category::where('type', 'ticket')->get();

        $dummyTickets = [
            [
                'requester_name' => 'Aditya Resky',
                'requester_email' => 'aditya@example.com',
                'requester_whatsapp' => '081234567890',
                'subject' => 'Masalah Login Portal',
                'description' => 'Saya tidak bisa login ke portal administrasi meskipun password sudah benar.',
                'status' => 'open',
                'priority' => 'high',
            ],
            [
                'requester_name' => 'Budi Santoso',
                'requester_email' => 'budi@example.com',
                'requester_whatsapp' => '082233445566',
                'subject' => 'Printer Macet di Biro Umum',
                'description' => 'Printer di lantai 3 biro umum mengalami paper jam yang parah.',
                'status' => 'answered',
                'priority' => 'medium',
            ],
            [
                'requester_name' => 'Citra Lestari',
                'requester_email' => 'citra@example.com',
                'requester_whatsapp' => '083344556677',
                'subject' => 'Update Data Kepegawaian',
                'description' => 'Saya ingin menanyakan status pembaruan SK kenaikan pangkat saya.',
                'status' => 'customer-reply',
                'priority' => 'medium',
            ],
            [
                'requester_name' => 'Dedi Kurniawan',
                'requester_email' => 'dedi@example.com',
                'requester_whatsapp' => '084455667788',
                'subject' => 'AC Ruangan Berisik',
                'description' => 'AC di ruangan 402 sangat berisik dan tidak dingin.',
                'status' => 'closed',
                'priority' => 'low',
            ],
            [
                'requester_name' => 'Eka Wijaya',
                'requester_email' => 'eka@example.com',
                'requester_whatsapp' => '085566778899',
                'subject' => 'Permintaan Reset Password Email',
                'description' => 'Mohon bantuannya untuk reset password email dinas saya.',
                'status' => 'open',
                'priority' => 'urgent',
            ],
            [
                'requester_name' => 'Fahri Hamzah',
                'requester_email' => 'fahri@example.com',
                'requester_whatsapp' => '086677889900',
                'subject' => 'Laporan Kerusakan Projector',
                'description' => 'Projector di ruang rapat utama tidak mau menyala.',
                'status' => 'answered',
                'priority' => 'high',
            ],
            [
                'requester_name' => 'Gita Gutawa',
                'requester_email' => 'gita@example.com',
                'requester_whatsapp' => '087788990011',
                'subject' => 'Pertanyaan Mengenai Tunjangan',
                'description' => 'Bagaimana cara menghitung lembur untuk bulan ini?',
                'status' => 'customer-reply',
                'priority' => 'medium',
            ],
            [
                'requester_name' => 'Hendra Setiawan',
                'requester_email' => 'hendra@example.com',
                'requester_whatsapp' => '088899001122',
                'subject' => 'Kebocoran Atap Selasar',
                'description' => 'Atap di selasar gedung B bocor saat hujan deras.',
                'status' => 'closed',
                'priority' => 'medium',
            ],
        ];

        foreach ($dummyTickets as $data) {
            $ticket = Ticket::create(array_merge($data, [
                'ticket_number' => 'TKT-' . strtoupper(Str::random(4)) . '-' . rand(1000, 9999),
                'category_id' => $ticketCategories->random()->id,
            ]));

            // Add dummy replies for answered/replied tickets
            if ($ticket->status !== 'open') {
                \App\Models\Reply::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => 1, // Default test user
                    'is_staff_reply' => true,
                    'message' => 'Halo, terima kasih telah melapor. Laporan Anda sedang kami proses.',
                ]);

                if ($ticket->status === 'customer-reply') {
                    \App\Models\Reply::create([
                        'ticket_id' => $ticket->id,
                        'is_staff_reply' => false,
                        'message' => 'Baik Pak, terima kasih informasinya. Saya tunggu perkembangan selanjutnya.',
                    ]);
                }
            }
        }
    }
}
