<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TranskripMagister extends Model
{
    use HasFactory;
    protected $table = 'transkrip_magister';
    protected $fillable = [
        'magister_id',
        'kode_matakuliah',
        'nama_matakuliah',
        'sks',
        'nilai'
    ];

    /**
     * Konversi Nilai Huruf ke Angka Bobot secara otomatis (Accessor)
     */
    public function getBobotAttribute(): float
    {
        return match (strtoupper($this->nilai)) {
            'A'   => 4.00,
            'A-'  => 3.70,
            'B+'  => 3.30,
            'B'   => 3.00,
            'B-'  => 2.70,
            'C+'  => 2.30,
            'C'   => 2.00,
            'C-'  => 1.70,
            'D'   => 1.00,
            default => 0.00,
        };
    }

    /**
     * Hitung SKS x Bobot secara otomatis (Accessor)
     */
    public function getSksBobotAttribute(): float
    {
        return $this->sks * $this->bobot;
    }
}
