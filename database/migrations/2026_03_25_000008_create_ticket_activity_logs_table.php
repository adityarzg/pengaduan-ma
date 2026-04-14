<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->onDelete('cascade');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('Null jika aksi dilakukan sistem (scheduler, otomasi)');
            $table->string('event', 100)
                ->comment('Contoh: created, status_changed, assigned, commented, closed, sla_breached');
            $table->json('old_values')->nullable()
                ->comment('Snapshot nilai sebelum perubahan (untuk auditing)');
            $table->json('new_values')->nullable()
                ->comment('Snapshot nilai setelah perubahan');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            // Indexes untuk timeline dan filtering
            $table->index(['ticket_id', 'event'],       'idx_tal_ticket_event');
            $table->index(['ticket_id', 'created_at'],  'idx_tal_ticket_time');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_activity_logs');
    }
};
