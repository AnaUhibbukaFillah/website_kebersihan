<x-app-layout>
    <div class="py-12 bg-[#F0F0F0] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border-8 border-black shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] p-8 text-center">
                <h1 class="text-4xl font-[1000] uppercase mb-8 border-b-8 border-black pb-4 italic text-black">🖨️ Cetak Laporan</h1>
                
                <form action="{{ route('penilaian.prosesCetak') }}" method="GET">
                    <div class="mb-8 text-left">
                        <label class="block text-2xl font-black uppercase mb-2 text-black text-center">Pilih Nama Kelas</label>
                        <select name="nama_kelas" class="w-full border-4 border-black p-4 font-bold shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] bg-white outline-none">
                            @foreach($data_kelas as $kelas)
                                <option value="{{ $kelas->nama_kelas }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-4">
                        <button type="submit" class="w-full bg-black text-white font-[1000] text-2xl py-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(249,115,22,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all uppercase">
                            LIHAT LAPORAN
                        </button>

                        <a href="{{ route('dashboard') }}" class="w-full bg-white text-black font-[1000] text-2xl py-4 border-4 border-black shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all uppercase flex items-center justify-center no-underline">
                            ⬅️ KEMBALI
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>