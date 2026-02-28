<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenilaianController extends Controller
{
    public function index() {
        $semuaPenilaian = Penilaian::latest()->get();
        $totalPenilaian = Penilaian::count();
        $inputTerakhir = Penilaian::latest()->first();
        $ranking = Penilaian::selectRaw('nama_kelas, AVG((skor_lantai + skor_meja + skor_jendela) / 3) as rata_rata')
            ->groupBy('nama_kelas')
            ->orderBy('rata_rata', 'desc')
            ->take(3)
            ->get();

        return view('dashboard', compact('semuaPenilaian', 'totalPenilaian', 'inputTerakhir', 'ranking'));
    }

    public function create() {
        $data_kelas = Kelas::all(); 
        return view('penilaian.create', compact('data_kelas'));
    }

    public function store(Request $request) {
        $request->validate(['nama_kelas' => 'required']);
        Penilaian::create([
            'user_id' => Auth::id(),
            'nama_kelas' => $request->nama_kelas,
            'skor_lantai' => $request->skor_lantai,
            'skor_meja' => $request->skor_meja,
            'skor_jendela' => $request->skor_jendela,
            'tanggal_penilaian' => now(),
        ]);
        return redirect()->route('dashboard')->with('success', 'Data Berhasil Disimpan!');
    }

    // --- FIX ERROR EDIT ---
    public function edit($id) {
        $penilaian = Penilaian::findOrFail($id);
        $data_kelas = Kelas::all();
        // Tidak perlu memanggil Kriteria::all() lagi di sini
        return view('penilaian.edit', compact('penilaian', 'data_kelas'));
    }

    // --- FIX ERROR UPDATE ---
    public function update(Request $request, $id) {
        $penilaian = Penilaian::findOrFail($id);
        $penilaian->update([
            'nama_kelas' => $request->nama_kelas,
            'skor_lantai' => $request->skor_lantai,
            'skor_meja' => $request->skor_meja,
            'skor_jendela' => $request->skor_jendela,
        ]);
        return redirect()->route('dashboard')->with('success', 'Data Berhasil Diperbarui!');
    }

    public function destroy($id) {
        Penilaian::findOrFail($id)->delete();
        return redirect()->route('dashboard')->with('success', 'Data Berhasil Dihapus!');
    }

    public function switchAccount($id) {
        Auth::login(User::findOrFail($id));
        return redirect()->back()->with('success', 'Pindah Akun Berhasil!');
    }

    public function dataKelas() { return view('data-kelas', ['semuaKelas' => Kelas::all()]); }
    public function pilihCetak() { return view('penilaian.pilih-cetak', ['data_kelas' => Kelas::all()]); }
    public function prosesCetak(Request $request) {
        $laporan = Penilaian::where('nama_kelas', $request->nama_kelas)->latest()->get();
        return view('penilaian.cetak-hasil', ['laporan' => $laporan, 'nama_kelas' => $request->nama_kelas]);
    }
}