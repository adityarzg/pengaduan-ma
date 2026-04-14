<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Super Admin ───────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'superadmin@helpdesk.com'],
            [
                'name'             => 'Super Administrator',
                'password'         => \Illuminate\Support\Facades\Hash::make('superadmin123'),
                'role'             => 'super-admin',
                'type'             => 'internal',
                'is_active'        => true,
                'email_verified_at' => now(),
            ]
        );

        // ── Admin ─────────────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@helpdesk.com'],
            [
                'name'             => 'Administrator',
                'password'         => \Illuminate\Support\Facades\Hash::make('password'),
                'role'             => 'admin',
                'type'             => 'internal',
                'is_active'        => true,
                'email_verified_at' => now(),
            ]
        );

        // ── Sample Petugas ────────────────────────────────────────────────────
        $petugasList = [
            ['name' => 'Ahmad Fauzi',   'email' => 'fauzi@helpdesk.com',   'department' => 'Bagian Kepegawaian'],
            ['name' => 'Siti Rahayu',   'email' => 'siti@helpdesk.com',    'department' => 'Bagian Keuangan'],
            ['name' => 'Budi Santoso',  'email' => 'budi@helpdesk.com',    'department' => 'Sub-bagian IT'],
        ];

        foreach ($petugasList as $petugas) {
            User::updateOrCreate(
                ['email' => $petugas['email']],
                [
                    'name'             => $petugas['name'],
                    'password'         => \Illuminate\Support\Facades\Hash::make('password'),
                    'role'             => 'staff',
                    'type'             => 'internal',
                    'department'       => $petugas['department'],
                    'is_active'        => true,
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->command->info('✅ Super Admin, Admin, dan sample Petugas berhasil di-seed.');
        $this->command->info('   • Super Admin  : superadmin@helpdesk.com / superadmin123');
        $this->command->info('   • Admin        : admin@helpdesk.com / password');
        $this->command->info('   • Petugas      : fauzi/siti/budi@helpdesk.com / password');

        $this->call([
            InitialDataSeeder::class,
            TicketDummySeeder::class,
        ]);
    }
}
