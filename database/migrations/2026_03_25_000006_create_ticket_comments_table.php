<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel ticket_comments menggantikan/menyempurnakan `replies`
        Schema::create('ticket_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->onDelete('cascade');
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('Null hanya jika komentar dibuat sistem otomatis');
            $table->text('body')
                ->comment('Isi pesan/komentar');
            $table->boolean('is_internal')->default(false)
                ->comment('True = catatan internal, hanya dilihat staff');
            $table->boolean('is_staff_reply')->default(false)
                ->comment('True jika pengirim adalah staff/admin helpdesk');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['ticket_id', 'created_at'],  'idx_tc_ticket_time');
            $table->index(['ticket_id', 'is_internal'],  'idx_tc_ticket_internal');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_comments');
    }
};
