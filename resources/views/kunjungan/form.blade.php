<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - Kesyahbandaran & Otoritas Pelabuhan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white shadow-sm rounded-lg w-full max-w-md p-8">
        <h2 class="text-2xl font-bold text-blue-900 text-center mb-1">Buku Tamu Digital</h2>
        <p class="text-gray-500 text-sm text-center mb-6">Kantor Kesyahbandaran dan Otoritas Pelabuhan</p>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 text-sm rounded-md px-4 py-3 mb-4 text-center">
                <p>{{ session('success') }}</p>
                @if(session('no_antrian'))
                    <p class="text-3xl font-bold text-green-900 mt-2">
                        No. Antrian: {{ str_pad(session('no_antrian'), 3, '0', STR_PAD_LEFT) }}
                    </p>
                @endif
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 text-sm rounded-md px-4 py-3 mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kunjungan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama Anda" required
                       value="{{ old('nama') }}"
                       class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Asal Instansi</label>
                <input type="text" name="asal_instansi" placeholder="Contoh: PT Pelayaran Nusantara"
                       value="{{ old('asal_instansi') }}"
                       class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                       value="{{ old('no_hp') }}"
                       class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keperluan</label>
                <input type="text" name="keperluan" placeholder="Contoh: Mengurus surat izin berlayar" required
                       value="{{ old('keperluan') }}"
                       class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
            </div>

            <button type="submit"
                    class="w-full bg-blue-900 text-white font-medium py-2.5 rounded-md hover:bg-blue-800 transition">
                Kirim
            </button>
        </form>
    </div>
</body>
</html>