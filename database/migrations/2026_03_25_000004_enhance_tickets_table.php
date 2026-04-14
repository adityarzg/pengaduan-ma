<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // ── Tambah FK ke tabel baru ────────────────────────────────────────
            if (!Schema::hasColumn('tickets', 'subcategory_id')) {
                $table->foreignId('subcategory_id')
                    ->nullable()
                    ->after('category_id')
                    ->constrained('ticket_subcategories')
                    ->onDelete('set null');
            }
            if (!Schema::hasColumn('tickets', 'reporter_id')) {
                $table->foreignId('reporter_id')
                    ->nullable()
                    ->after('subcategory_id')
                    ->constrained('users')
                    ->onDelete('set null')
                    ->comment('User yang login saat membuat tiket');
            }
            if (!Schema::hasColumn('tickets', 'assigned_to')) {
                $table->foreignId('assigned_to')
                    ->nullable()
                    ->after('reporter_id')
                    ->constrained('users')
                    ->onDelete('set null')
                    ->comment('Petugas yang sedang menangani');
            }

            // ── Tambah kolom metadata ──────────────────────────────────────────
            if (!Schema::hasColumn('tickets', 'requester_department')) {
                $table->string('requester_department', 100)->nullable()
                    ->after('requester_whatsapp');
            }
            if (!Schema::hasColumn('tickets', 'due_at')) {
                $table->timestamp('due_at')->nullable()
                    ->after('resolved_at')
                    ->comment('Deadline berdasarkan SLA');
            }
            if (!Schema::hasColumn('tickets', 'first_response_at')) {
                $table->timestamp('first_response_at')->nullable()
                    ->after('due_at')
                    ->comment('Waktu respon pertama dari staff');
            }
            if (!Schema::hasColumn('tickets', 'closed_at')) {
                $table->timestamp('closed_at')->nullable()
                    ->after('first_response_at');
            }
            if (!Schema::hasColumn('tickets', 'closed_by')) {
                $table->foreignId('closed_by')
                    ->nullable()
                    ->after('closed_at')
                    ->constrained('users')
                    ->onDelete('set null');
            }
            if (!Schema::hasColumn('tickets', 'satisfaction_rating')) {
                $table->unsignedTinyInteger('satisfaction_rating')
                    ->nullable()
                    ->after('closed_by')
                    ->comment('Rating kepuasan 1-5 dari pelapor');
            }
            if (!Schema::hasColumn('tickets', 'satisfaction_note')) {
                $table->text('satisfaction_note')->nullable()
                    ->after('satisfaction_rating');
            }
            if (!Schema::hasColumn('tickets', 'deleted_at')) {
                $table->softDeletes();
            }

            // ── Composite indexes untuk query dashboard ──────────────────────
            $table->index(['status', 'priority'],        'idx_tickets_status_priority');
            $table->index(['assigned_to', 'status'],     'idx_tickets_assigned_status');
            $table->index(['category_id', 'status'],     'idx_tickets_category_status');
            $table->index('created_at',                  'idx_tickets_created_at');
            $table->index('due_at',                      'idx_tickets_due_at');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['subcategory_id', 'reporter_id', 'assigned_to', 'closed_by']);
            $table->dropIndex('idx_tickets_status_priority');
            $table->dropIndex('idx_tickets_assigned_status');
            $table->dropIndex('idx_tickets_category_status');
            $table->dropIndex('idx_tickets_created_at');
            $table->dropIndex('idx_tickets_due_at');
            $table->dropColumn([
                'subcategory_id', 'reporter_id', 'assigned_to',
                'requester_department', 'due_at', 'first_response_at',
                'closed_at', 'closed_by',
                'satisfaction_rating', 'satisfaction_note',
                'deleted_at',
            ]);
        });
    }
};
