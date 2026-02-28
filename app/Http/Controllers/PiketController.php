<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PiketController extends Controller
{
    public function index()
    {
        $jadwal = DB::table('jadwal_piket')->get();
        return view('piket', ['semua_jadwal' => $jadwal]);
    }

    // --- MULAI COPY DARI SINI (Point Nomor 2) ---
    public function simpan(Request $request)
    {
        // Menyimpan data yang dikirim dari form ke database
        DB::table('jadwal_piket')->insert([
            'nama_siswa' => $request->nama_siswa,
            'hari' => $request->hari,
            'tugas' => $request->tugas,
            'created_at' => now(), // Mencatat waktu dibuat otomatis
            'updated_at' => now()  // Mencatat waktu diupdate otomatis
        ]);

        // Setelah berhasil simpan, arahkan kembali ke halaman jadwal
        return redirect('/jadwal');
    }
    // --- SAMPAI DI SINI ---
}