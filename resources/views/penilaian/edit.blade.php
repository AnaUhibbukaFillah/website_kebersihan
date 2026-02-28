<x-app-layout>
    <div class="py-12 bg-[#F0F0F0] min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border-8 border-black shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] p-8">
                <h1 class="text-4xl font-[1000] uppercase mb-8 border-b-8 border-black pb-4 italic text-blue-600">
                    ✎ Edit Nilai Kebersihan
                </h1>
                
                <form action="{{ route('penilaian.update', $penilaian->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-8">
                        <div>
                            <label class="block text-xl font-black uppercase mb-2 text-black">Pilih Nama Kelas</label>
                            <select name="nama_kelas" class="w-full border-4 border-black p-4 font-bold shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] bg-white outline-none focus:bg-yellow-50">
                                @foreach($data_kelas as $kelas)
                                    <option value="{{ $kelas->nama_kelas }}" {{ $penilaian->nama_kelas == $kelas->nama_kelas ? 'selected' : '' }}>
                                        {{ $kelas->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="p-6 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] bg-yellow-400">
                                <label class="block font-black uppercase mb-3">✨ Lantai</label>
                                <input type="number" name="skor_lantai" value="{{ $penilaian->skor_lantai }}" 
                                       class="w-full border-4 border-black p-3 font-black text-2xl focus:ring-0 focus:bg-white outline-none" 
                                       min="0" max="100" required>
                            </div>

                            <div class="p-6 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] bg-green-400">
                                <label class="block font-black uppercase mb-3">🪑 Meja</label>
                                <input type="number" name="skor_meja" value="{{ $penilaian->skor_meja }}" 
                                       class="w-full border-4 border-black p-3 font-black text-2xl focus:ring-0 focus:bg-white outline-none" 
                                       min="0" max="100" required>
                            </div>

                            <div class="p-6 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] bg-blue-400">
                                <label class="block font-black uppercase mb-3">🪟 Jendela</label>
                                <input type="number" name="skor_jendela" value="{{ $penilaian->skor_jendela }}" 
                                       class="w-full border-4 border-black p-3 font-black text-2xl focus:ring-0 focus:bg-white outline-none" 
                                       min="0" max="100" required>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex flex-col md:flex-row gap-4">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-[1000] text-2xl py-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all uppercase">
                            Perbarui Data
                        </button>
                        <a href="{{ route('dashboard') }}" class="px-8 bg-white border-4 border-black flex items-center justify-center font-black uppercase shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all text-black no-underline">
                            ⬅️ Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>