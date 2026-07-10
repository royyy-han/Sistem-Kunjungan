<x-admin-layout>
    <x-slot name="header">Edit Data Kunjungan</x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-lg shadow-sm p-6">

            @if($errors->any())
                <div class="bg-red-100 text-red-700 text-sm rounded-md px-4 py-3 mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Antrian</label>
                    <input type="text" value="{{ str_pad($kunjungan->no_antrian, 3, '0', STR_PAD_LEFT) }}" disabled
                           class="w-full rounded-md border-gray-200 bg-gray-100 text-sm text-gray-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $kunjungan->nama) }}" required
                           class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Layanan yang Dituju</label>
                    <select name="layanan_id" required
                            class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                        <option value="">-- Pilih Layanan --</option>
                        @foreach($layanans as $l)
                            <option value="{{ $l->id }}" {{ old('layanan_id', $kunjungan->layanan_id) == $l->id ? 'selected' : '' }}>{{ $l->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Asal Instansi</label>
                    <input type="text" name="asal_instansi" value="{{ old('asal_instansi', $kunjungan->asal_instansi) }}"
                           class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx"
                           pattern="[0-9]{11,12}" maxlength="12" inputmode="numeric"
                           title="Nomor HP harus 11-12 digit angka"
                           value="{{ old('no_hp', $kunjungan->no_hp) }}"
                           class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Harus 11-12 digit angka, tanpa spasi atau tanda baca.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" placeholder="nama@gmail.com"
                           pattern="[^\s@]+@(gmail\.com|yahoo\.com|yahoo\.co\.id|outlook\.com|hotmail\.com|icloud\.com)$"
                           title="Gunakan domain resmi: gmail.com, yahoo.com, outlook.com, hotmail.com, atau icloud.com"
                           value="{{ old('email', $kunjungan->email) }}"
                           class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Gunakan domain resmi: gmail.com, yahoo.com, outlook.com, hotmail.com, atau icloud.com</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-gray-400 font-normal">(opsional)</span></label>
                    <input type="text" name="keperluan" value="{{ old('keperluan', $kunjungan->keperluan) }}"
                           class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="px-5 py-2.5 bg-blue-900 text-white text-sm rounded-md hover:bg-blue-800">
                        Update
                    </button>
                    <a href="{{ route('kunjungan.daftar') }}" class="px-5 py-2.5 border text-sm rounded-md text-gray-600 hover:bg-gray-50">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-admin-layout>