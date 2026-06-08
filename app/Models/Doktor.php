<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doktor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'nik',
        'no_seri_transkrip',
        'no_seri_ijazah',
        'tanggal_lulus',
        'judul_disertasi'
    ];
}
