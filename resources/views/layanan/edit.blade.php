<x-admin-layout>
    <x-slot name="header">Edit Layanan</x-slot>

    <div class="bg-white rounded-lg shadow-sm p-6 max-w-lg">
        @if($errors->any())
            <div class="bg-red-100 text-red-700 text-sm rounded-md px-4 py-3 mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('layanan.update', $layanan) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan</label>
                <input type="text" name="nama" value="{{ old('nama', $layanan->nama) }}" required
                       class="w-full rounded-md border-gray-300 text-sm">
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="aktif" value="1" {{ old('aktif', $layanan->aktif) ? 'checked' : '' }}>
                Layanan aktif (bisa dipilih tamu di form)
            </label>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-blue-900 text-white text-sm rounded-md hover:bg-blue-800">Update</button>
                <a href="{{ route('layanan.index') }}" class="px-5 py-2.5 border text-sm rounded-md text-gray-600 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
</x-admin-layout>