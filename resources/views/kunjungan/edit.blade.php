<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Kunjungan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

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
                        <label class="block text-sm font-medium text-gray-700 mb-1">Asal Instansi</label>
                        <input type="text" name="asal_instansi" value="{{ old('asal_instansi', $kunjungan->asal_instansi) }}"
                        class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $kunjungan->no_hp) }}"
                        class="w-full rounded-md border-gray-300 focus:border-blue-900 focus:ring-blue-900 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keperluan</label>
                        <input type="text" name="keperluan" value="{{ old('keperluan', $kunjungan->keperluan) }}" required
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
    </div>
</x-app-layout>