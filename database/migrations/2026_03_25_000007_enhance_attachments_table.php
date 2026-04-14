<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attachments', function (Blueprint $table) {
            // FK ke komentar tertentu (jika lampiran di comment)
            if (!Schema::hasColumn('attachments', 'comment_id')) {
                $table->foreignId('comment_id')
                    ->nullable()
                    ->after('ticket_id')
                    ->constrained('ticket_comments')
                    ->onDelete('set null')
                    ->comment('Null jika lampiran pada tiket (bukan pada komentar)');
            }
            // Siapa yang upload
            if (!Schema::hasColumn('attachments', 'uploaded_by')) {
                $table->foreignId('uploaded_by')
                    ->nullable()
                    ->after('comment_id')
                    ->constrained('users')
                    ->onDelete('set null');
            }
            // Disk storage
            if (!Schema::hasColumn('attachments', 'disk')) {
                $table->string('disk', 50)->default('public')
                    ->after('uploaded_by')
                    ->comment('Storage driver: public, s3, gcs, dll.');
            }
            // MIME type
            if (!Schema::hasColumn('attachments', 'mime_type')) {
                $table->string('mime_type', 127)->nullable()
                    ->after('file_name');
            }
            // Ukuran file
            if (!Schema::hasColumn('attachments', 'file_size')) {
                $table->unsignedBigInteger('file_size')->nullable()
                    ->after('mime_type')
                    ->comment('Ukuran file dalam bytes');
            }

            $table->index('ticket_id');
            $table->index('comment_id');
        });
    }

    public function down(): void
    {
        Schema::table('attachments', function (Blueprint $table) {
            $table->dropForeign(['comment_id', 'uploaded_by']);
            $table->dropIndex(['ticket_id']);
            $table->dropIndex(['comment_id']);
            $table->dropColumn(['comment_id', 'uploaded_by', 'disk', 'mime_type', 'file_size']);
        });
    }
};
