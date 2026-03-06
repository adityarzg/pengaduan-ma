<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            // Note: Since SQLite (if used) has limitations on modifying ENUM/String constraints,
            // we'll just update the comment/documentation context in the app layer,
            // but for MySQL/PostgreSQL, this change represents the new valid values.
            $table->string('status')->default('open')->change(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status')->default('open')->change();
        });
    }
};
