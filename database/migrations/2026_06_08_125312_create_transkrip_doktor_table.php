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
        Schema::create('transkrip_doktor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doktor_id')->constrained('doktors')->onDelete('cascade');

            $table->string('kode_matakuliah');
            $table->unique(['doktor_id', 'kode_matakuliah']);
            $table->string('nama_matakuliah');
            $table->integer('sks');
            $table->string('nilai', 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transkrip_doktor');
    }
};
