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
        Schema::table('doktors', function (Blueprint $table) {
            $table->string('tempat_lahir')->nullable()->after('nama');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('nik', 16)->nullable()->after('tanggal_lahir');
            $table->string('no_seri_transkrip')->nullable()->after('nik');
            $table->string('no_seri_ijazah')->nullable()->after('no_seri_transkrip');
            $table->date('tanggal_lulus')->nullable()->after('no_seri_ijazah');
            $table->text('judul_disertasi')->nullable()->after('tanggal_lulus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doktors', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir', 'tanggal_lahir', 'nik',
                'no_seri_transkrip', 'no_seri_ijazah',
                'tanggal_lulus', 'judul_disertasi'
            ]);
        });
    }
};
