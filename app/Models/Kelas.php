<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    // Menghubungkan model 'Kelas' ke tabel 'classes' di database
    protected $table = 'classes';

    // Kolom yang boleh diisi [cite: 358, 359]
    protected $fillable = ['nama_kelas', 'wali_kelas'];
}