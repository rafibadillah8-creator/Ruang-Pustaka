<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Foto disimpan sebagai base64 (bisa beberapa MB), jadi kolom harus LONGTEXT.
        // Pakai SQL langsung agar tidak butuh paket doctrine/dbal.
        DB::statement('ALTER TABLE user_photos MODIFY path LONGTEXT NULL');

        // Data lama terpotong di 255 karakter dan tidak bisa dipulihkan. Hapus agar user upload ulang.
        DB::table('user_photos')->delete();
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE user_photos MODIFY path VARCHAR(255) NULL');
    }
};