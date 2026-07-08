<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Kunjungan Tamu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="bg-green-100 text-green-800 text-sm rounded-md px-4 py-3 mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
                    <form method="GET" class="flex flex-wrap gap-2">
                        <input type="text" name="keyword" placeholder="Cari nama..."
                               value="{{ request('keyword') }}"
                               class="rounded-md border-gray-300 text-sm">
                        <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                               class="rounded-md border-gray-300 text-sm">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-900 text-white text-sm rounded-md hover:bg-blue-800">
                            Filter
                        </button>
                        <a href="{{ route('kunjungan.daftar') }}"
                           class="px-4 py-2 border text-sm rounded-md text-gray-600 hover:bg-gray-50">
                            Reset
                        </a>
                    </form>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('kunjungan.create') }}"
                           class="px-4 py-2 bg-blue-900 text-white text-sm rounded-md hover:bg-blue-800">
                            + Tambah Data
                        </a>
                        <a href="{{ route('kunjungan.export.excel') }}"
                           class="px-4 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700">
                            Export Excel
                        </a>
                        <a href="{{ route('kunjungan.export.pdf') }}"
                           class="px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                            Export PDF
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border">
                        <thead>
                            <tr class="bg-blue-900 text-white">
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">No. Antrian</th>
                                <th class="px-4 py-2 text-left">Nama</th>
                                <th class="px-4 py-2 text-left">Keperluan</th>
                                <th class="px-4 py-2 text-left">Waktu</th>
                                <th class="px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $i => $item)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $i + 1 }}</td>
                                <td class="px-4 py-2">{{ str_pad($item->no_antrian, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-4 py-2">{{ $item->nama }}</td>
                                <td class="px-4 py-2">{{ $item->keperluan }}</td>
                                <td class="px-4 py-2">{{ $item->created_at->format('d-m-Y H:i') }}</td>
                                <td class="px-4 py-2">
                                    <div class="flex gap-3">
                                        <a href="{{ route('kunjungan.edit', $item->id) }}"
                                           class="text-blue-700 hover:underline">Edit</a>
                                        <form action="{{ route('kunjungan.destroy', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data {{ $item->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data kunjungan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $data->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>