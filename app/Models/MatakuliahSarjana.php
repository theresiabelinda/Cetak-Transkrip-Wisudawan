<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatakuliahSarjana extends Model
{
    use HasFactory;
    protected $table = 'matakuliah_sarjanas';
    protected $fillable = [
        'kode_matakuliah',
        'nama_matakuliah',
        'sks'
    ];
}
