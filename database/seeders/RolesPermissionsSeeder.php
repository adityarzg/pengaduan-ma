<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ─────────────────────────────────────────────────────────────
        $roles = [
            [
                'name'        => 'Super Admin',
                'slug'        => 'super-admin',
                'description' => 'Akses penuh ke seluruh sistem, termasuk pengaturan',
            ],
            [
                'name'        => 'Admin Helpdesk',
                'slug'        => 'admin-helpdesk',
                'description' => 'Mengelola tiket, kategori, SLA, dan user helpdesk',
            ],
            [
                'name'        => 'Petugas',
                'slug'        => 'petugas',
                'description' => 'Menangani tiket yang ditugaskan, memberi balasan',
            ],
            [
                'name'        => 'Pelapor',
                'slug'        => 'pelapor',
                'description' => 'Mengajukan pengaduan dan memantau status tiket miliknya',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // ── Permissions ───────────────────────────────────────────────────────
        $permissions = [
            // Tickets
            ['group' => 'tickets',   'name' => 'Lihat Semua Tiket',    'slug' => 'tickets.view-all'],
            ['group' => 'tickets',   'name' => 'Lihat Tiket Sendiri',   'slug' => 'tickets.view-own'],
            ['group' => 'tickets',   'name' => 'Buat Tiket',            'slug' => 'tickets.create'],
            ['group' => 'tickets',   'name' => 'Edit Tiket',            'slug' => 'tickets.edit'],
            ['group' => 'tickets',   'name' => 'Hapus Tiket',           'slug' => 'tickets.delete'],
            ['group' => 'tickets',   'name' => 'Tugaskan Tiket',        'slug' => 'tickets.assign'],
            ['group' => 'tickets',   'name' => 'Tutup Tiket',           'slug' => 'tickets.close'],
            ['group' => 'tickets',   'name' => 'Balas Tiket',           'slug' => 'tickets.reply'],
            ['group' => 'tickets',   'name' => 'Catatan Internal',      'slug' => 'tickets.internal-note'],
            ['group' => 'tickets',   'name' => 'Export Tiket',          'slug' => 'tickets.export'],
            // Users
            ['group' => 'users',     'name' => 'Kelola User',           'slug' => 'users.manage'],
            ['group' => 'users',     'name' => 'Kelola Role & Permission', 'slug' => 'roles.manage'],
            // Reports
            ['group' => 'reports',   'name' => 'Lihat Laporan',         'slug' => 'reports.view'],
            ['group' => 'reports',   'name' => 'Export Laporan',        'slug' => 'reports.export'],
            // Settings
            ['group' => 'settings',  'name' => 'Pengaturan Sistem',     'slug' => 'settings.system'],
            ['group' => 'settings',  'name' => 'Pengaturan SLA',        'slug' => 'settings.sla'],
            ['group' => 'settings',  'name' => 'Kelola Kategori',       'slug' => 'settings.categories'],
            ['group' => 'settings',  'name' => 'Kelola Pengumuman',     'slug' => 'settings.announcements'],
            ['group' => 'settings',  'name' => 'Kelola FAQ',            'slug' => 'settings.faqs'],
        ];

        foreach ($permissions as $perm) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $perm['slug']],
                array_merge($perm, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // ── SLA Policies ──────────────────────────────────────────────────────
        $slaPolicies = [
            ['name' => 'Low SLA',    'priority' => 'low',    'first_response_hours' => 48, 'resolution_hours' => 120],
            ['name' => 'Normal SLA', 'priority' => 'normal', 'first_response_hours' => 24, 'resolution_hours' => 72],
            ['name' => 'Medium SLA', 'priority' => 'medium', 'first_response_hours' => 12, 'resolution_hours' => 48],
            ['name' => 'High SLA',   'priority' => 'high',   'first_response_hours' => 4,  'resolution_hours' => 24],
            ['name' => 'Urgent SLA', 'priority' => 'urgent', 'first_response_hours' => 1,  'resolution_hours' => 8],
        ];

        foreach ($slaPolicies as $sla) {
            DB::table('sla_policies')->updateOrInsert(
                ['priority' => $sla['priority']],
                array_merge($sla, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }

        $this->command->info('✅ Roles, Permissions, dan SLA Policies berhasil di-seed.');
    }
}
