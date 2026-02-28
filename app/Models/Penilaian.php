<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi
    protected $fillable = [
        'nama_kelas', 
        'skor_lantai', 
        'skor_meja', 
        'skor_jendela', 
        'catatan', 
        'user_id'
    ];

    /**
     * Relasi ke model User.
     * Artinya: Satu data penilaian ini dimiliki oleh satu User (Admin/Guru).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}