<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    // Menghubungkan model 'Kriteria' ke tabel 'criterias' di database
    protected $table = 'criterias';

    // Kolom yang boleh diisi [cite: 368, 369]
    protected $fillable = ['nama_kriteria', 'bobot'];
}