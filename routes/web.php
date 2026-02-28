<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () { return view('welcome'); });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PenilaianController::class, 'index'])->name('dashboard');
    
    // Rute Penilaian
    Route::get('/penilaian/create', [PenilaianController::class, 'create'])->name('penilaian.create');
    Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');
    Route::delete('/penilaian/{id}', [PenilaianController::class, 'destroy'])->name('penilaian.destroy');

    // Rute Data Master (Yang memperbaiki error Data Kelas)
    Route::get('/data-kelas', [PenilaianController::class, 'dataKelas'])->name('data-kelas');
    Route::get('/data-kriteria', [PenilaianController::class, 'dataKriteria'])->name('data-kriteria');

    // Rute Cetak
    Route::get('/cetak-laporan', [PenilaianController::class, 'pilihCetak'])->name('penilaian.pilihCetak');
    Route::get('/cetak-proses', [PenilaianController::class, 'prosesCetak'])->name('penilaian.prosesCetak');
});

Route::middleware('auth')->group(function () {
    Route::get('/switch-account/{id}', [App\Http\Controllers\PenilaianController::class, 'switchAccount'])->name('switch.account');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
// Tambahkan ini di routes/web.php (di dalam group auth)
Route::get('/penilaian/{id}/edit', [App\Http\Controllers\PenilaianController::class, 'edit'])->name('penilaian.edit');
Route::put('/penilaian/{id}', [App\Http\Controllers\PenilaianController::class, 'update'])->name('penilaian.update');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PenilaianController::class, 'index'])->name('dashboard');
    Route::resource('penilaian', PenilaianController::class); // Menangani create, store, edit, update, destroy secara otomatis
    
    Route::get('/data-kelas', [PenilaianController::class, 'dataKelas'])->name('data-kelas');
    Route::get('/data-kriteria', [PenilaianController::class, 'dataKriteria'])->name('data-kriteria');
    
    // Rute Cetak (Wajib ada!)
    Route::get('/cetak-laporan', [PenilaianController::class, 'pilihCetak'])->name('penilaian.pilihCetak');
    Route::get('/cetak-proses', [PenilaianController::class, 'prosesCetak'])->name('penilaian.prosesCetak');
});