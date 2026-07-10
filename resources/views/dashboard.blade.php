<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 text-sm rounded-md px-4 py-3 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-5">
            <div class="text-3xl font-bold text-slate-800">{{ $totalHariIni }}</div>
            <div class="text-sm text-gray-500 mt-1">Total Hari Ini</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5">
            <div class="text-3xl font-bold text-amber-500">{{ $menunggu }}</div>
            <div class="text-sm text-gray-500 mt-1">Menunggu</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5">
            <div class="text-3xl font-bold text-blue-600">{{ $dipanggil }}</div>
            <div class="text-sm text-gray-500 mt-1">Dipanggil</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5">
            <div class="text-3xl font-bold text-purple-600">{{ $diproses }}</div>
            <div class="text-sm text-gray-500 mt-1">Diproses</div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5">
            <div class="text-3xl font-bold text-green-600">{{ $selesai }}</div>
            <div class="text-sm text-gray-500 mt-1">Selesai</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
        <form method="GET" class="flex flex-wrap gap-3 items-center">
            <select name="layanan_id" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua Layanan</option>
                @foreach($layananList as $l)
                    <option value="{{ $l->id }}" {{ request('layanan_id') == $l->id ? 'selected' : '' }}>{{ $l->nama }}</option>
                @endforeach
            </select>

            <select name="status" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="dipanggil" {{ request('status') == 'dipanggil' ? 'selected' : '' }}>Dipanggil</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <input type="text" name="keyword" placeholder="Cari nama / HP..."
                   value="{{ request('keyword') }}"
                   class="rounded-md border-gray-300 text-sm flex-1 min-w-[180px]">

            <button type="submit" class="px-5 py-2 bg-blue-900 text-white text-sm rounded-md hover:bg-blue-800">Terapkan</button>
            <a href="{{ route('dashboard') }}" class="px-5 py-2 border text-sm rounded-md text-gray-600 hover:bg-gray-50">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <th class="px-4 py-3 text-left">No. Antrian</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Nama PT</th>
                        <th class="px-4 py-3 text-left">Layanan</th>
                        <th class="px-4 py-3 text-left">No. HP</th>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($antrian as $item)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ str_pad($item->no_antrian, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3">{{ $item->nama }}</td>
                        <td class="px-4 py-3">{{ $item->asal_instansi ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->layanan->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->no_hp }}</td>
                        <td class="px-4 py-3">{{ $item->created_at->format('H:i') }}</td>
                        <td class="px-4 py-3">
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
                        <td class="px-4 py-3">
                            @if($item->status == 'menunggu')
                                <form action="{{ route('kunjungan.panggil', $item) }}" method="POST">
                                    @csrf
                                    <button class="text-blue-700 hover:underline text-xs">Panggil</button>
                                </form>
                            @elseif($item->status == 'dipanggil')
                                <form action="{{ route('kunjungan.proses', $item) }}" method="POST">
                                    @csrf
                                    <button class="text-purple-700 hover:underline text-xs">Proses</button>
                                </form>
                            @elseif($item->status == 'diproses')
                                <form action="{{ route('kunjungan.selesai', $item) }}" method="POST">
                                    @csrf
                                    <button class="text-green-700 hover:underline text-xs">Selesai</button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-gray-400">Tidak ada data antrian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>