<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kebersihan - {{ $nama_kelas }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .print-border { border: 2px solid black !important; }
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white border-8 border-black p-10 shadow-[12px_12px_0px_0px_rgba(0,0,0,1)] print-border">
        
        <div class="text-center border-b-8 border-black pb-6 mb-8">
            <h1 class="text-4xl font-[1000] uppercase italic">Laporan Monitoring Kebersihan</h1>
            <h2 class="text-2xl font-black text-blue-600 uppercase mt-2">Kelas: {{ $nama_kelas }}</h2>
        </div>

        <table class="w-full border-4 border-black font-bold">
            <thead class="bg-black text-white">
                <tr class="uppercase">
                    <th class="border-2 border-black p-3">No</th>
                    <th class="border-2 border-black p-3 text-left">Tanggal</th>
                    <th class="border-2 border-black p-3">🧹 Lantai</th>
                    <th class="border-2 border-black p-3">🪑 Meja</th>
                    <th class="border-2 border-black p-3">🪟 Jendela</th>
                    <th class="border-2 border-black p-3 bg-yellow-400 text-black">Rata-Rata</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $index => $data)
                <tr class="text-center hover:bg-gray-50">
                    <td class="border-2 border-black p-3">{{ $index + 1 }}</td>
                    <td class="border-2 border-black p-3 text-left">{{ $data->created_at->format('d/m/Y') }}</td>
                    <td class="border-2 border-black p-3">{{ $data->skor_lantai }}</td>
                    <td class="border-2 border-black p-3">{{ $data->skor_meja }}</td>
                    <td class="border-2 border-black p-3">{{ $data->skor_jendela }}</td>
                    <td class="border-2 border-black p-3 font-black">
                        {{ round(($data->skor_lantai + $data->skor_meja + $data->skor_jendela) / 3) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border-2 border-black p-10 text-center font-black uppercase text-red-500">
                        Belum ada data penilaian untuk kelas ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-12 flex justify-between items-end">
            <div>
                <p class="font-black uppercase">Dicetak pada: {{ date('d M Y H:i') }}</p>
            </div>
            <div class="text-center border-t-4 border-black pt-2 w-48">
                <p class="font-black uppercase italic text-sm">Tim Kebersihan</p>
            </div>
        </div>

        <div class="mt-10 flex gap-4 no-print">
            <a href="{{ route('penilaian.pilihCetak') }}" class="flex-1 bg-white border-4 border-black py-3 text-center font-black uppercase shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:shadow-none transition-all">
                ⬅️ Kembali
            </a>
            <button onclick="window.print()" class="flex-1 bg-black text-white py-3 font-black uppercase shadow-[6px_6px_0px_0px_rgba(0,255,127,1)] hover:shadow-none transition-all">
                🖨️ Cetak Dokumen
            </button>
        </div>
    </div>
</body>
</html>