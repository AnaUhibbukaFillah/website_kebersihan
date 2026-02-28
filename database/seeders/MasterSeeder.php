<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        // Isi Data Kelas
        $kelas = [
            ['nama_kelas' => 'X RPL 1'], ['nama_kelas' => 'X RPL 2'],
            ['nama_kelas' => 'XI RPL 1'], ['nama_kelas' => 'XI RPL 2'],
            ['nama_kelas' => 'XII RPL 1'], ['nama_kelas' => 'XII RPL 2'],
            ['nama_kelas' => 'XIII RPL 1'], ['nama_kelas' => 'XIII RPL 2'],
            ['nama_kelas' => 'XII ATPH 1'], ['nama_kelas' => 'XIII ATPH 2'],
            ['nama_kelas' => 'X TKRO 1'], ['nama_kelas' => 'XI TKRO 2'],
        ];

        // Isi Data Kriteria
        $kriteria = [
            ['nama_kriteria' => 'Kebersihan Lantai & Kolong Meja'],
            ['nama_kriteria' => 'Kerapihan Meja & Kursi'],
            ['nama_kriteria' => 'Kebersihan Kaca Jendela & Ventilasi'],
            ['nama_kriteria' => 'Kelengkapan Alat Kebersihan'],
            ['nama_kriteria' => 'Pembuangan Sampah di Depan Kelas'],
        ];

        // Masukkan ke Database
        DB::table('classes')->insert($kelas);
        DB::table('criterias')->insert($kriteria);
    }
}