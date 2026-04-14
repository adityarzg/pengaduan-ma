<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Enhance existing categories table ───────────────────────────────────
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'icon')) {
                $table->string('icon', 100)->nullable()->after('description');
            }
            if (!Schema::hasColumn('categories', 'color')) {
                $table->string('color', 7)->nullable()->default('#3b82f6')->after('icon')
                    ->comment('Hex color, contoh: #3b82f6');
            }
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('color');
            }
            if (!Schema::hasColumn('categories', 'sort_order')) {
                $table->unsignedSmallInteger('sort_order')->default(0)->after('is_active');
            }
            if (!Schema::hasColumn('categories', 'deleted_at')) {
                $table->softDeletes();
            }

            $table->index(['type', 'is_active']);
        });

        // ── Ticket Subcategories (baru) ─────────────────────────────────────────
        Schema::create('ticket_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade');
            $table->string('name', 150);
            $table->string('slug', 170)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
            $table->index(['category_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_subcategories');

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['type', 'is_active']);
            $table->dropColumn(['icon', 'color', 'is_active', 'sort_order', 'deleted_at']);
        });
    }
};
