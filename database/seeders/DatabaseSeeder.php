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
        // User::factory(10)->create();
        User::updateOrCreate(
            ['email' => 'admin@helpdesk.com'],
            [
                'name' => 'Administrator', 
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
                'type' => 'internal',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin user seeded successfully with internal type and verified email.');

        $this->call([
            InitialDataSeeder::class,
            TicketDummySeeder::class,
        ]);
    }
}
