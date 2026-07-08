<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-1">
                    Selamat datang, {{ Auth::user()->name }} 👋
                </h3>
                <p class="text-gray-500 text-sm">Panel admin Buku Tamu Digital - Kesyahbandaran dan Otoritas Pelabuhan</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Kunjungan</p>
                    <p class="text-3xl font-bold text-blue-900">{{ $totalKunjungan }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Kunjungan Hari Ini</p>
                    <p class="text-3xl font-bold text-blue-900">{{ $kunjunganHariIni }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('kunjungan.daftar') }}"
                   class="inline-block px-5 py-2.5 bg-blue-900 text-white text-sm rounded-md hover:bg-blue-800">
                    Lihat Daftar Kunjungan Tamu
                </a>
            </div>

        </div>
    </div>
</x-app-layout>