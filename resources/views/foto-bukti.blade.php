<x-app-layout>
    <div class="py-12 bg-[#F0F0F0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-10 flex justify-between items-center border-b-8 border-black pb-6">
                <h1 class="text-5xl font-[1000] uppercase italic">📸 GALERI <span class="text-purple-600">BUKTI</span></h1>
                <a href="{{ route('dashboard') }}" class="bg-white border-4 border-black px-6 py-2 font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none transition-all">KEMBALI</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @forelse($semuaFoto as $foto)
                    <div class="bg-white border-4 border-black p-4 shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
                        <div class="border-4 border-black h-48 overflow-hidden mb-4 bg-gray-200">
                            <img src="{{ asset('uploads/bukti/' . $foto->foto) }}" class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-black uppercase text-lg border-b-2 border-black inline-block mb-2">{{ $foto->nama_kelas }}</h3>
                        <p class="text-sm font-bold text-gray-600 italic">"{{ $foto->catatan ?? 'Tanpa catatan' }}"</p>
                        <p class="text-[10px] mt-2 font-black text-gray-400 uppercase">{{ $foto->created_at->format('d M Y') }}</p>
                    </div>
                @empty
                    <div class="col-span-4 bg-yellow-200 border-4 border-black p-10 text-center shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]">
                        <h2 class="text-2xl font-black uppercase italic italic">Belum ada foto bukti yang diupload!</h2>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>