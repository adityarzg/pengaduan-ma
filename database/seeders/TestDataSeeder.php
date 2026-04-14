<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Ticket;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── Test Users ──────────────────────────────────────────────────────────
        $adminRoleId   = DB::table('roles')->where('slug', 'admin-helpdesk')->value('id');
        $petugasRoleId = DB::table('roles')->where('slug', 'petugas')->value('id');
        $pelaporRoleId = DB::table('roles')->where('slug', 'pelapor')->value('id');

        User::updateOrCreate(['email' => 'admin@helpdesk.com'], [
            'name'       => 'Administrator',
            'password'   => Hash::make('password'),
            'type'       => 'internal',
            'role_id'    => $adminRoleId,
            'is_active'  => true,
        ]);

        User::updateOrCreate(['email' => 'petugas@helpdesk.com'], [
            'name'       => 'Budi Petugas',
            'password'   => Hash::make('password'),
            'type'       => 'internal',
            'role_id'    => $petugasRoleId,
            'is_active'  => true,
        ]);

        User::updateOrCreate(['email' => 'pelapor@example.com'], [
            'name'       => 'Citra Pelapor',
            'password'   => Hash::make('password'),
            'type'       => 'external',
            'role_id'    => $pelaporRoleId,
            'is_active'  => true,
        ]);

        // Also update existing test@example.com
        User::where('email', 'test@example.com')->update([
            'password'  => Hash::make('password'),
            'role_id'   => $pelaporRoleId,
            'is_active' => true,
        ]);

        $this->command->info('✅ Test users seeded.');
        $this->command->table(['Email', 'Role', 'Password'], [
            ['admin@helpdesk.com',   'Admin Helpdesk', 'password'],
            ['petugas@helpdesk.com', 'Petugas',        'password'],
            ['pelapor@example.com',  'Pelapor',        'password'],
            ['test@example.com',     'Pelapor',        'password'],
        ]);
    }
}
