<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Petugas yang pertama kali membalas (menentukan tanggung jawab)
            if (!Schema::hasColumn('tickets', 'handled_by')) {
                $table->foreignId('handled_by')
                    ->nullable()
                    ->after('assigned_to')
                    ->constrained('users')
                    ->onDelete('set null')
                    ->comment('Staff yang pertama kali membalas — pemilik completion rate');
            }

            // Takeover: petugas lama sebelum di-takeover
            if (!Schema::hasColumn('tickets', 'taken_over_from')) {
                $table->foreignId('taken_over_from')
                    ->nullable()
                    ->after('handled_by')
                    ->constrained('users')
                    ->onDelete('set null')
                    ->comment('Staff yang digantikan saat takeover');
            }

            // Waktu takeover dilakukan
            if (!Schema::hasColumn('tickets', 'taken_over_at')) {
                $table->timestamp('taken_over_at')
                    ->nullable()
                    ->after('taken_over_from');
            }

            // Alasan takeover
            if (!Schema::hasColumn('tickets', 'taken_over_reason')) {
                $table->text('taken_over_reason')
                    ->nullable()
                    ->after('taken_over_at');
            }

            // Index untuk query monitoring
            $table->index('handled_by', 'idx_tickets_handled_by');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('idx_tickets_handled_by');
            $table->dropForeign(['handled_by']);
            $table->dropForeign(['taken_over_from']);
            $table->dropColumn(['handled_by', 'taken_over_from', 'taken_over_at', 'taken_over_reason']);
        });
    }
};
