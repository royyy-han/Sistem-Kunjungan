<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="10">
    <title>Papan Antrian - Kesyahbandaran & Otoritas Pelabuhan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 min-h-screen text-white flex flex-col items-center justify-center p-8">
    <h1 class="text-2xl font-bold mb-1">Papan Antrian</h1>
    <p class="text-slate-400 mb-10">Kantor Kesyahbandaran dan Otoritas Pelabuhan</p>

    <div class="w-full max-w-3xl">
        <p class="text-center text-slate-400 mb-4">Sedang Dipanggil</p>

        @forelse($dipanggil as $item)
        <div class="bg-slate-800 rounded-xl p-6 mb-4 flex items-center justify-between">
            <div>
                <div class="text-5xl font-bold text-teal-400">{{ str_pad($item->no_antrian, 3, '0', STR_PAD_LEFT) }}</div>
                <div class="text-slate-300 mt-1">{{ $item->nama }}</div>
            </div>
            <div class="text-right">
                <div class="text-slate-400 text-sm">Layanan</div>
                <div class="text-lg font-medium">{{ $item->layanan->nama ?? '-' }}</div>
            </div>
        </div>
        @empty
        <div class="text-center text-slate-500 py-10">Belum ada nomor yang dipanggil.</div>
        @endforelse

        <p class="text-center text-slate-400 mt-8">
            Antrian menunggu: <span class="font-semibold text-white">{{ $menunggu }}</span>
        </p>
    </div>
</body>
</html>