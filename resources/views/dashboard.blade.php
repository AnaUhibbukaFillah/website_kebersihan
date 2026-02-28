<x-app-layout>
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 mt-6">
        <div class="bg-[#00FF7F] border-4 border-black p-4 font-black uppercase shadow-[6px_6px_0px_0px_rgba(0,0,0,1)]">
            ✅ {{ session('success') }}
        </div>
    </div>
    @endif

    <div class="py-12 bg-[#F0F0F0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-10 border-b-8 border-black pb-6">
                <h1 class="text-6xl font-[1000] uppercase tracking-tighter mb-6">PAPAN <span class="text-blue-600">SKOR</span> KELAS.</h1>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('penilaian.create') }}" class="bg-[#00FF7F] border-4 border-black px-6 py-3 font-black uppercase shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">+ Input Nilai</a>
                    <a href="{{ route('data-kelas') }}" class="bg-blue-400 border-4 border-black px-6 py-3 font-black uppercase shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all text-black">🏫 Data Kelas</a>
                    <a href="{{ route('penilaian.pilihCetak') }}" class="bg-orange-500 border-4 border-black px-6 py-3 font-black uppercase shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all text-white">🖨️ Cetak Laporan</a>
                </div>
            </div>

            <div class="mb-16">
                <h2 class="text-center text-3xl font-black uppercase mb-8 italic underline">🏆 Top 3 Terbersih</h2>
                
                <div class="flex flex-col md:flex-row items-end justify-center gap-0">
                    @if(isset($ranking[1]))
                    <div class="flex flex-col items-center">
                        <span class="font-black mb-2 uppercase">{{ $ranking[1]->nama_kelas }}</span>
                        <div class="bg-gray-300 border-x-8 border-t-8 border-black w-48 h-32 flex flex-col justify-center items-center">
                            <span class="text-5xl font-black text-gray-600">2</span>
                            <span class="font-black italic">{{ round($ranking[1]->rata_rata) }}/100</span>
                        </div>
                    </div>
                    @endif

                    @if(isset($ranking[0]))
                    <div class="flex flex-col items-center">
                        <span class="font-black mb-2 uppercase text-xl text-orange-600">👑 {{ $ranking[0]->nama_kelas }}</span>
                        <div class="bg-[#FFD700] border-x-8 border-t-8 border-black w-56 h-48 flex flex-col justify-center items-center">
                            <span class="text-8xl font-black">1</span>
                            <span class="font-black italic text-lg">{{ round($ranking[0]->rata_rata) }}/100</span>
                        </div>
                    </div>
                    @endif

                    @if(isset($ranking[2]))
                    <div class="flex flex-col items-center">
                        <span class="font-black mb-2 uppercase">{{ $ranking[2]->nama_kelas }}</span>
                        <div class="bg-[#FF4500] border-x-8 border-t-8 border-black w-48 h-24 flex flex-col justify-center items-center">
                            <span class="text-4xl font-black text-white">3</span>
                            <span class="font-black italic text-white">{{ round($ranking[2]->rata_rata) }}/100</span>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="w-full max-w-[800px] mx-auto h-5 bg-black shadow-[0_8px_0_0_rgba(0,0,0,0.1)]"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <div class="bg-white border-8 border-black p-6 shadow-[12px_12px_0px_0px_rgba(0,0,0,1)]">
                    <h2 class="text-2xl font-black mb-4 uppercase italic">📝 Status Terbaru</h2>
                    <p class="font-bold">Total <span class="text-blue-600">{{ $totalPenilaian }}</span> penilaian telah diverifikasi.</p>
                </div>
                <div class="bg-white border-8 border-black p-6 shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] flex justify-between items-center">
                    <span class="text-2xl font-black uppercase">Total Penilaian</span>
                    <span class="text-8xl font-[1000]">{{ $totalPenilaian }}</span>
                </div>
            </div>

            <h2 class="text-4xl font-black uppercase mb-6 italic">📋 Daftar Penilaian</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($semuaPenilaian as $item)
                <div class="bg-white border-[6px] border-black p-6 shadow-[10px_10px_0px_0px_rgba(0,0,0,1)] relative flex flex-col justify-between">
                    <div>
                        <div class="absolute top-0 right-0 bg-blue-600 text-white border-l-4 border-b-4 border-black px-4 py-2 font-black text-2xl">
                            {{ round(($item->skor_lantai + $item->skor_meja + $item->skor_jendela) / 3) }}
                        </div>
                        
                        <h3 class="text-3xl font-black uppercase mb-4 border-b-4 border-black inline-block">{{ $item->nama_kelas }}</h3>
                        
                        <div class="space-y-3 mb-6 font-black uppercase text-sm">
                            <p class="flex items-center">
                                <span class="w-24">🧹 LANTAI</span> 
                                <span class="bg-yellow-300 px-3 py-1 border-2 border-black ml-1">{{ $item->skor_lantai }}</span>
                            </p>
                            <p class="flex items-center">
                                <span class="w-24">🪑 MEJA</span> 
                                <span class="bg-green-300 px-3 py-1 border-2 border-black ml-1">{{ $item->skor_meja }}</span>
                            </p>
                            <p class="flex items-center">
                                <span class="w-24">🪟 Jendela</span> 
                                <span class="bg-blue-300 px-3 py-1 border-2 border-black ml-1">{{ $item->skor_jendela }}</span>
                            </p>
                        </div>
                    </div>

                    @if(Auth::user()->role !== 'siswa')
                    <div class="grid grid-cols-2 gap-3 border-t-4 border-black pt-4">
                        <a href="{{ route('penilaian.edit', $item->id) }}" class="bg-blue-400 border-4 border-black py-2 text-center font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none transition-all">EDIT</a>
                        <form action="{{ route('penilaian.destroy', $item->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="w-full bg-red-500 border-4 border-black py-2 text-center font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] text-white hover:shadow-none transition-all">HAPUS</button>
                        </form>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>