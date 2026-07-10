<x-admin-layout>
    <x-slot name="header">Riwayat Antrian</x-slot>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 text-sm rounded-md px-4 py-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm p-6">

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
                        <th class="px-4 py-2 text-left">Layanan</th>
                        <th class="px-4 py-2 text-left">Deskripsi</th>
                        <th class="px-4 py-2 text-left">Waktu</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $item)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $i + 1 }}</td>
                        <td class="px-4 py-2">{{ str_pad($item->no_antrian, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-2">{{ $item->nama }}</td>
                        <td class="px-4 py-2">{{ $item->layanan->nama ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $item->keperluan }}</td>
                        <td class="px-4 py-2">{{ $item->created_at->format('d-m-Y H:i') }}</td>
                        <td class="px-4 py-2">
                            @php
                                $badge = [
                                    'menunggu'  => 'bg-amber-100 text-amber-700',
                                    'dipanggil' => 'bg-blue-100 text-blue-700',
                                    'diproses'  => 'bg-purple-100 text-purple-700',
                                    'selesai'   => 'bg-green-100 text-green-700',
                                ][$item->status] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ ucfirst($item->status) }}</span>
                        </td>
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
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada data kunjungan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $data->links() }}
        </div>

    </div>
</x-admin-layout>