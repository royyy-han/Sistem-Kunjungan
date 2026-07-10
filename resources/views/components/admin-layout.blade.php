<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $header ?? 'Admin Panel' }} - Tata Usaha Pelayanan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed z-30 inset-y-0 left-0 w-64 bg-slate-900 text-white flex flex-col transition-transform duration-200 lg:translate-x-0 lg:static">
            <div class="flex items-start gap-2 px-3 py-5 border-b border-slate-700">
            <div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center overflow-hidden flex-shrink-0">
            <img src="{{ asset('images/logo KSOP.jpeg') }}" alt="Logo" class="w-7 h-7 object-contain">
            </div>
            <div>
        <div class="font-bold text-sm leading-snug whitespace-nowrap">Kantor Kesyahbandaran<br>dan Otoritas Pelabuhan</div>
        <div class="text-xs text-slate-400 leading-tight mt-1">Tata Usaha Pelayanan</div>
    </div>
</div>
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>🕐</span> Dashboard
                </a>
                <a href="{{ route('kunjungan.daftar') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm {{ request()->routeIs('kunjungan.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>📜</span> Riwayat Antrian
                </a>
                <a href="{{ route('layanan.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm {{ request()->routeIs('layanan.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span>☰</span> Kelola Layanan
                </a>
                <a href="{{ route('papan.antrian') }}" target="_blank"
                   class="flex items-center gap-3 px-3 py-2 rounded-md text-sm text-slate-300 hover:bg-slate-800">
                    <span>🖥️</span> Papan Antrian
                </a>
            </nav>

            <div class="px-3 py-4 border-t border-slate-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm text-red-400 hover:bg-slate-800 w-full text-left">
                        <span>↩️</span> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 z-20 lg:hidden"></div>

        <!-- Main content -->
        <div class="flex-1">
            <header class="bg-white border-b px-4 sm:px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800">{{ $header ?? '' }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-gray-400">{{ '@' . strtolower(explode(' ', Auth::user()->name)[0]) }}</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-blue-900 text-white flex items-center justify-center text-sm font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6">
                {{ $slot }}
            </main>

            <footer class="text-center text-xs text-gray-400 py-6">
                © {{ date('Y') }} Seksi Tata Usaha Pelayanan — Kesyahbandaran dan Otoritas Pelabuhan
            </footer>
        </div>
    </div>
</body>
</html>