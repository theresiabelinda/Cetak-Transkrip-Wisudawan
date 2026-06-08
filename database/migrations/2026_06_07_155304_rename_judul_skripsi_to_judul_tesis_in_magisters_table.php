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
        // Menggunakan SQL mentah untuk mengubah nama sekaligus tipe kolom
        DB::statement("ALTER TABLE magisters CHANGE judul_skripsi judul_tesis TEXT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE magisters CHANGE judul_tesis judul_skripsi TEXT NULL");
    }
};
