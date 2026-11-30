<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Struktur kolom sudah tersedia di database.
        // Tidak perlu melakukan perubahan lagi.
    }

    public function down(): void
    {
        // Tidak menghapus kolom karena sudah digunakan aplikasi.
    }
};