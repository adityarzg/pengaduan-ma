<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── SLA Policies – satu kebijakan per level prioritas ───────────────────
        Schema::create('sla_policies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)
                ->comment('Contoh: Urgent SLA, Normal SLA');
            $table->enum('priority', ['low', 'normal', 'medium', 'high', 'urgent'])
                ->unique()
                ->comment('Satu SLA policy per level prioritas');
            $table->unsignedSmallInteger('first_response_hours')
                ->default(24)
                ->comment('Batas waktu respon pertama dalam jam');
            $table->unsignedSmallInteger('resolution_hours')
                ->default(72)
                ->comment('Batas waktu penyelesaian total dalam jam');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });

        // ── Ticket SLA – rekaman SLA aktif per tiket ────────────────────────────
        Schema::create('ticket_sla', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')
                ->unique()   // 1 tiket hanya punya 1 baris SLA aktif
                ->constrained('tickets')
                ->onDelete('cascade');
            $table->foreignId('sla_policy_id')
                ->nullable()
                ->constrained('sla_policies')
                ->onDelete('set null');
            $table->timestamp('response_due_at')->nullable()
                ->comment('Deadline respon pertama (dihitung dari created_at tiket)');
            $table->timestamp('resolution_due_at')->nullable()
                ->comment('Deadline penyelesaian total');
            $table->timestamp('first_responded_at')->nullable()
                ->comment('Diisi saat staff pertama kali membalas');
            $table->timestamp('resolved_at')->nullable()
                ->comment('Diisi saat status berubah ke resolved/closed');
            $table->boolean('response_breached')->default(false)
                ->comment('True jika melewati deadline respon pertama');
            $table->boolean('resolution_breached')->default(false)
                ->comment('True jika melewati deadline penyelesaian');
            $table->timestamps();

            $table->index(['response_breached', 'resolution_breached'], 'idx_sla_breached');
            $table->index('response_due_at');
            $table->index('resolution_due_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_sla');
        Schema::dropIfExists('sla_policies');
    }
};
