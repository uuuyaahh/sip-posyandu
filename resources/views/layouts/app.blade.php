<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIP-Posyandu Terpadu') - Pemantauan Tumbuh Kembang & SKDN</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        posyandu: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-emerald-700 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-lg tracking-wide hover:opacity-90">
                        <span class="bg-white text-emerald-700 p-2 rounded-lg shadow-sm">
                            <i class="fa-solid fa-baby text-xl"></i>
                        </span>
                        <div>
                            <span class="block text-white leading-tight font-extrabold text-base">SIP-POSYANDU</span>
                            <span class="block text-emerald-200 text-xs font-normal">Sistem Pelayanan 5 Meja Terpadu</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-emerald-800 text-white shadow-inner' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        <i class="fa-solid fa-chart-pie mr-1.5"></i> Dashboard
                    </a>
                    <a href="{{ route('pelayanan.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('pelayanan.*') ? 'bg-emerald-800 text-white shadow-inner' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        <i class="fa-solid fa-users-line mr-1.5"></i> 5 Meja Pelayanan
                    </a>
                    <a href="{{ route('logistik.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('logistik.*') ? 'bg-emerald-800 text-white shadow-inner' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        <i class="fa-solid fa-boxes-stacked mr-1.5"></i> Logistik FEFO
                    </a>
                    <a href="{{ route('sweeping.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('sweeping.*') ? 'bg-emerald-800 text-white shadow-inner' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        <i class="fa-solid fa-person-walking mr-1.5"></i> Sweeping
                    </a>
                    <a href="{{ route('laporan.skdn') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('laporan.*') ? 'bg-emerald-800 text-white shadow-inner' : 'text-emerald-100 hover:bg-emerald-600' }}">
                        <i class="fa-solid fa-file-invoice mr-1.5"></i> Laporan SKDN
                    </a>
                </div>

                <!-- Right Action -->
                <div class="flex items-center gap-2">
                    <a href="{{ route('portal.index') }}" target="_blank" class="bg-amber-400 hover:bg-amber-500 text-amber-950 px-3.5 py-1.5 rounded-lg text-xs font-bold transition shadow flex items-center gap-1.5">
                        <i class="fa-solid fa-mobile-screen-button"></i> Portal Cek KMS Ortu
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile subnav -->
        <div class="md:hidden bg-emerald-800 px-4 py-2 flex overflow-x-auto gap-2 text-xs">
            <a href="{{ route('dashboard') }}" class="whitespace-nowrap px-2.5 py-1 rounded {{ request()->routeIs('dashboard') ? 'bg-emerald-900 text-white font-bold' : 'text-emerald-200' }}">Dashboard</a>
            <a href="{{ route('pelayanan.index') }}" class="whitespace-nowrap px-2.5 py-1 rounded {{ request()->routeIs('pelayanan.*') ? 'bg-emerald-900 text-white font-bold' : 'text-emerald-200' }}">Pelayanan</a>
            <a href="{{ route('logistik.index') }}" class="whitespace-nowrap px-2.5 py-1 rounded {{ request()->routeIs('logistik.*') ? 'bg-emerald-900 text-white font-bold' : 'text-emerald-200' }}">Logistik</a>
            <a href="{{ route('sweeping.index') }}" class="whitespace-nowrap px-2.5 py-1 rounded {{ request()->routeIs('sweeping.*') ? 'bg-emerald-900 text-white font-bold' : 'text-emerald-200' }}">Sweeping</a>
            <a href="{{ route('laporan.skdn') }}" class="whitespace-nowrap px-2.5 py-1 rounded {{ request()->routeIs('laporan.*') ? 'bg-emerald-900 text-white font-bold' : 'text-emerald-200' }}">SKDN</a>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Flash Message -->
        @if(session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-sm font-bold">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600 text-lg"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 text-sm font-bold">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-12 py-4 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>
                <strong>SIP-Posyandu Terpadu</strong> &copy; 2026. Standar Antropometri Permenkes RI No. 2/2020 & WHO Child Growth Standards.
            </div>
            <div class="text-emerald-700 font-medium">
                Prototype Tugas Rekayasa Perangkat Lunak (RPL)
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

