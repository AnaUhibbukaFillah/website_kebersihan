<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar akun yang bersih (Test User & Sutini sudah dihapus)
        $users = [
            [
                'name' => 'ARIMA RAHAYU',
                'email' => 'arima@siswa.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
            ],
            [
                'name' => 'OSIS',
                'email' => 'osis@admin.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'GURU PEMBINA',
                'email' => 'guru@admin.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
            [
                'name' => 'SISWA MAJA',
                'email' => 'maja@siswa.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}