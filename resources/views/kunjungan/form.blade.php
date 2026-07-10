<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasa Kepelayanan - Kesyahbandaran & Otoritas Pelabuhan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-200 min-h-screen flex flex-col items-center justify-center p-4">

@if(session('success') && session('tiket'))
    @php($tiket = session('tiket'))
    <div class="w-full max-w-[300px]">
        <div class="bg-white shadow-lg font-mono text-gray-800"
             style="clip-path: polygon(0% 0%, 100% 0%, 100% 97%, 94% 100%, 88% 97%, 82% 100%, 76% 97%, 70% 100%, 64% 97%, 58% 100%, 52% 97%, 46% 100%, 40% 97%, 34% 100%, 28% 97%, 22% 100%, 16% 97%, 10% 100%, 4% 97%, 0% 100%);">
            <div class="p-6 pb-12">

                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo KSOP.jpeg') }}" alt="Logo" class="h-10 mx-auto mb-1">
                    <p class="font-bold tracking-wide text-sm">Jasa Layanan</p>
                    <p class="text-[10px] text-gray-500 leading-tight">KESYAHBANDARAN &amp;<br>OTORITAS PELABUHAN</p>
                </div>

                <div class="border-t border-dashed border-gray-400 my-3"></div>

                <div class="text-center py-3">
                    <p class="text-[10px] tracking-widest text-gray-500">NOMOR ANTRIAN</p>
                    <p class="text-5xl font-bold tracking-wider">{{ str_pad($tiket['no_antrian'] ?? 0, 3, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="border-t border-dashed border-gray-400 my-3"></div>

                <div class="text-xs space-y-2">
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Nama</span>
                        <span class="font-semibold text-right">{{ $tiket['nama'] ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Layanan</span>
                        <span class="font-semibold text-right">{{ $tiket['layanan'] ?? '-' }}</span>
                    </div>
                    @if($tiket['keperluan'] ?? null)
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Deskripsi</span>
                        <span class="font-semibold text-right">{{ $tiket['keperluan'] }}</span>
                    </div>
                    @endif
                    @if($tiket['asal_instansi'] ?? null)
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Instansi</span>
                        <span class="font-semibold text-right">{{ $tiket['asal_instansi'] }}</span>
                    </div>
                    @endif
                    @if($tiket['no_hp'] ?? null)
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">No. HP</span>
                        <span class="font-semibold text-right">{{ $tiket['no_hp'] }}</span>
                    </div>
                    @endif
                    @if($tiket['email'] ?? null)
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Email</span>
                        <span class="font-semibold text-right break-all">{{ $tiket['email'] }}</span>
                    </div>
                    @endif
                </div>

                <div class="border-t border-dashed border-gray-400 my-3"></div>

                <div class="text-xs flex justify-between">
                    <span class="text-gray-500">Waktu</span>
                    <span class="font-semibold">{{ $tiket['waktu'] ?? '-' }}</span>
                </div>

                <div class="border-t border-dashed border-gray-400 my-3"></div>

                <p class="text-center text-[10px] text-gray-500 italic mt-3">
                    Mohon tunggu nomor Anda<br>dipanggil oleh petugas
                </p>

                <div class="mt-4 h-8" style="background-image: repeating-linear-gradient(90deg, #1e293b 0 2px, transparent 2px 5px); opacity: 0.7;"></div>
            </div>
        </div>
    </div>

    <a href="{{ route('kunjungan.form') }}"
       class="mt-6 inline-block w-full max-w-[300px] text-center bg-blue-900 text-white text-sm font-medium py-2.5 rounded-md hover:bg-blue-800 transition">
        Input Data Baru
    </a>

@else
    <div class="bg-white shadow-sm rounded-lg w-full max-w-md p-8">
        <h2 class="text-2xl font-bold text-blue-900 text-center mb-1">Jasa Layanan</h2>
        <p class="text-gray-500 text-sm text-center mb-6">Kantor Kesyahbandaran dan Otoritas Pelabuhan</p>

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
                <label class="block text-sm font-medium text-gray-700 mb-1">Layanan yang Dituju</label>
                <select name="layanan_id" required
                        class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                    <option value="">-- Pilih Layanan --</option>
                    @foreach($layanans as $l)
                        <option value="{{ $l->id }}" {{ old('layanan_id') == $l->id ? 'selected' : '' }}>{{ $l->nama }}</option>
                    @endforeach
                </select>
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
                       pattern="[0-9]{11,12}" maxlength="12" inputmode="numeric"
                       title="Nomor HP harus 11-12 digit angka"
                       value="{{ old('no_hp') }}"
                       class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                <p class="text-xs text-gray-400 mt-1">Harus 11-12 digit angka, tanpa spasi atau tanda baca.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                <input type="email" name="email" placeholder="nama@gmail.com"
                       pattern="[^\s@]+@(gmail\.com|yahoo\.com|yahoo\.co\.id|outlook\.com|hotmail\.com|icloud\.com)$"
                       title="Gunakan domain resmi: gmail.com, yahoo.com, outlook.com, hotmail.com, atau icloud.com"
                       value="{{ old('email') }}"
                       class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                <p class="text-xs text-gray-400 mt-1">Gunakan domain resmi: gmail.com, yahoo.com, outlook.com, hotmail.com, atau icloud.com</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-gray-400 font-normal">(opsional)</span></label>
                <input type="text" name="keperluan" placeholder="Contoh: Mengurus surat izin berlayar"
                       value="{{ old('keperluan') }}"
                       class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
            </div>

            <button type="submit"
                    class="w-full bg-blue-900 text-white font-medium py-2.5 rounded-md hover:bg-blue-800 transition">
                Kirim
            </button>
        </form>
    </div>
@endif

</body>
</html>