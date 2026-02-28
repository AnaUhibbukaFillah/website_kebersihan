<x-app-layout>
    <div class="py-12 bg-[#F0F0F0] min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-5xl font-[1000] uppercase tracking-tighter text-[#00FF7F]">📝 KRITERIA.</h1>
                    <p class="font-bold italic">Aspek penilaian kebersihan sekolah.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="bg-white border-4 border-black px-6 py-2 font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none transition-all">
                    KEMBALI
                </a>
            </div>

            <div class="bg-white border-8 border-black shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-black text-white">
                            <th class="p-4 border-b-4 border-black uppercase font-black w-20">NO</th>
                            <th class="p-4 border-b-4 border-black uppercase font-black">KRITERIA PENILAIAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-4 divide-black">
                        @forelse($semuaKriteria as $key => $kriteria)
                        <tr class="hover:bg-green-50 transition-colors">
                            <td class="p-4 font-black border-r-4 border-black">{{ $key + 1 }}</td>
                            <td class="p-4 font-black uppercase">{{ $kriteria->nama_kriteria }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="p-10 text-center font-black italic uppercase">Belum ada data kriteria. Jalankan Seeder!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>