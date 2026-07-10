<x-admin-layout>
    <x-slot name="header">Kelola Layanan</x-slot>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 text-sm rounded-md px-4 py-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-3">Tambah Layanan Baru</h3>
        <form action="{{ route('layanan.store') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="nama" placeholder="Nama layanan, contoh: Pengurusan SIB"
                   required value="{{ old('nama') }}" class="flex-1 rounded-md border-gray-300 text-sm">
            <button type="submit" class="px-5 py-2 bg-blue-900 text-white text-sm rounded-md hover:bg-blue-800">Tambah</button>
        </form>
        @error('nama')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                    <th class="px-4 py-3 text-left">Nama Layanan</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($layanans as $layanan)
                <tr>
                    <td class="px-4 py-3">{{ $layanan->nama }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $layanan->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $layanan->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-3">
                            <a href="{{ route('layanan.edit', $layanan) }}" class="text-blue-700 hover:underline">Edit</a>
                            <form action="{{ route('layanan.destroy', $layanan) }}" method="POST"
                                  onsubmit="return confirm('Hapus layanan {{ $layanan->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-4 py-10 text-center text-gray-400">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>   