<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Notifications sudah dibuat oleh migration sebelumnya (uuid primary key)
        // Kita hanya menambahkan composite index untuk performa query
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                // Index agar query "notif belum dibaca milik user X" sangat cepat
                $table->index(
                    ['notifiable_id', 'notifiable_type', 'read_at'],
                    'idx_notif_user_read'
                );
            });
        }

        // ── Enhanced FAQs ── ─────────────────────────────────────────────────────
        if (Schema::hasTable('faqs')) {
            Schema::table('faqs', function (Blueprint $table) {
                if (!Schema::hasColumn('faqs', 'sort_order')) {
                    $table->unsignedSmallInteger('sort_order')->default(0)->after('answer');
                }
                if (!Schema::hasColumn('faqs', 'is_published')) {
                    $table->boolean('is_published')->default(true)->after('sort_order');
                }
                $table->index(['category_id', 'is_published'], 'idx_faqs_cat_pub');
            });
        }

        // ── Enhanced Announcements ───────────────────────────────────────────────
        if (Schema::hasTable('announcements')) {
            Schema::table('announcements', function (Blueprint $table) {
                if (!Schema::hasColumn('announcements', 'created_by')) {
                    $table->foreignId('created_by')
                        ->nullable()
                        ->after('id')
                        ->constrained('users')
                        ->onDelete('set null');
                }
                if (!Schema::hasColumn('announcements', 'published_at')) {
                    $table->timestamp('published_at')->nullable()->after('content');
                }
                if (!Schema::hasColumn('announcements', 'expired_at')) {
                    $table->timestamp('expired_at')->nullable()->after('published_at');
                }
                if (!Schema::hasColumn('announcements', 'is_active')) {
                    $table->boolean('is_active')->default(true)->after('expired_at');
                }
                $table->index(['is_active', 'published_at'], 'idx_ann_active_pub');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('idx_notif_user_read');
            });
        }

        if (Schema::hasTable('faqs')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->dropIndex('idx_faqs_cat_pub');
                $table->dropColumn(['sort_order', 'is_published']);
            });
        }

        if (Schema::hasTable('announcements')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->dropForeign(['created_by']);
                $table->dropIndex('idx_ann_active_pub');
                $table->dropColumn(['created_by', 'published_at', 'expired_at', 'is_active']);
            });
        }
    }
};
