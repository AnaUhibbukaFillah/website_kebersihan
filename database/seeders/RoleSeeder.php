<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // 1. Membuat Role agar Spatie mengenali jabatan user
        $roleAdmin = Role::updateOrCreate(['name' => 'admin']);
        $roleGuru  = Role::updateOrCreate(['name' => 'guru']);
        $roleSiswa = Role::updateOrCreate(['name' => 'siswa']);

        // 2. Membuat Akun Admin (Password: 444)
        $admin = User::updateOrCreate(
            ['email' => 'admin@maja.com'],
            ['name' => 'Admin SMKN 1 Maja', 'password' => Hash::make('444')]
        );
        $admin->assignRole($roleAdmin);

        // 3. Membuat Akun Guru (Password: 555)
        $guru = User::updateOrCreate(
            ['email' => 'guru@maja.com'],
            ['name' => 'Guru Maja', 'password' => Hash::make('555')]
        );
        $guru->assignRole($roleGuru);

        // 4. Membuat Akun Siswa (Password: 666)
        $siswa = User::updateOrCreate(
            ['email' => 'siswa@maja.com'],
            ['name' => 'Siswa Maja', 'password' => Hash::make('666')]
        );
        $siswa->assignRole($roleSiswa);
    }
}