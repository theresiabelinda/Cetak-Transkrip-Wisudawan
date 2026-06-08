<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatakuliahMagister extends Model
{
    use HasFactory;
    protected $table = 'matakuliah_magisters';
    protected $fillable = [
        'kode_matakuliah',
        'nama_matakuliah',
        'sks'
    ];
}
