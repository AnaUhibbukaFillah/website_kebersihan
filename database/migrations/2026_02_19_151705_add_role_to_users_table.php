<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            /** * Menambahkan kolom role dengan default 'siswa'.
             * Jadi, semua user yang baru daftar otomatis menjadi siswa.
             */
            $table->string('role')->default('siswa')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom role jika migration di-rollback
            $table->dropColumn('role');
        });
    }
};