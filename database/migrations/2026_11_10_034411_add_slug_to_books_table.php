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
        // Menambahkan slug ke tabel books
        Schema::table('books', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        // Menambahkan slug ke tabel categories
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus slug dari tabel books jika rollback
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        // Menghapus slug dari tabel categories jika rollback
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};