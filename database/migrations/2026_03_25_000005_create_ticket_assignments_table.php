<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->onDelete('cascade');
            $table->foreignId('assigned_to')
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
            $table->text('note')->nullable()
                ->comment('Catatan/instruksi saat penugasan');
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamp('unassigned_at')->nullable()
                ->comment('Diisi saat di-reassign ke petugas lain atau tiket ditutup');
            $table->timestamps();

            $table->index(['ticket_id', 'assigned_to'], 'idx_ta_ticket_assignee');
            $table->index('assigned_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_assignments');
    }
};
