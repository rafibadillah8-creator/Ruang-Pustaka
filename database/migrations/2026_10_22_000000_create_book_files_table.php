<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->string('type');                 // 'cover' atau 'pdf'
            $table->string('mime');
            $table->string('original_name')->nullable();
            $table->timestamps();

            $table->index(['book_id', 'type']);
        });

        // Isi file (gambar / PDF) disimpan sebagai LONGBLOB
        DB::statement('ALTER TABLE book_files ADD data LONGBLOB NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('book_files');
    }
};
