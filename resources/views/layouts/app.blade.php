<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Manager - Kelola Jadwal Anda</title>
    @vite('resources/css/app.css')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50 backdrop-blur-sm bg-opacity-95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo & Brand -->
                <div class="flex items-center">
                    <!-- Logo Gambar -->
                    <div class="flex items-center gap-2 mr-4 pr-4 border-r-2 border-gray-300">
                        <img src="{{ asset('image/logokotabogor.png') }}" alt="Logo Kota Bogor" class="h-12">
                        <img src="{{ asset('image/logobapperida.png') }}" alt="Logo Bapperida" class="h-12">
                        <img src="{{ asset('image/logoberahlak.png') }}" alt="Logo Bapperida" class="h-12">
                    </div>
                    <div class="min-w-0">
                                <h1 class="text-base sm:text-lg lg:text-2xl font-bold text-gray-900 truncate">AGENDA
                                    KEGIATAN BAPPERIDA</h1>
                                <p class="text-xs sm:text-sm text-gray-600 mt-0.5 truncate">
                                    {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                                </p>
                            </div>

                </div>
                <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0 ml-auto">
                        <div class="text-right">
                            <div class="text-xl sm:text-2xl lg:text-3xl font-bold text-blue-600" id="clock">00:00</div>
                            <div class="text-xs text-gray-500">WIB</div>
                        </div>
                    </div>




                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-1">
                    {{-- <a href="{{ route('agenda.index') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all {{ request()->routeIs('agenda.index') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <svg class="w-4 h-4 inline-block mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a> --}}
                    {{-- <a href="{{ route('agenda.create') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition-all {{ request()->routeIs('agenda.create') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <svg class="w-4 h-4 inline-block mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Agenda
                    </a> --}}
                </div>

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-gray-600 text-sm">© 2026 Agenda Manager. All rights reserved.</span>
                </div>
                {{-- <div class="flex gap-6 text-sm text-gray-600">
                    <a href="#" class="hover:text-blue-600 transition-colors">Tentang</a>
                    <a href="#" class="hover:text-blue-600 transition-colors">Bantuan</a>
                    <a href="#" class="hover:text-blue-600 transition-colors">Kontak</a>
                </div> --}}
            </div>
        </div>
    </footer>

    <!-- Mobile Navigation -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50">
        <div class="flex justify-around items-center h-16">
            <a href="{{ route('agenda.index') }}"
               class="flex flex-col items-center justify-center flex-1 h-full {{ request()->routeIs('agenda.index') ? 'text-blue-600' : 'text-gray-500' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Beranda</span>
            </a>
            <a href="{{ route('agenda.create') }}"
               class="flex flex-col items-center justify-center flex-1 h-full {{ request()->routeIs('agenda.create') ? 'text-blue-600' : 'text-gray-500' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Tambah</span>
            </a>
            <button class="flex flex-col items-center justify-center flex-1 h-full text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-xs mt-1 font-medium">Profil</span>
            </button>
        </div>
    </div>

</body>
</html>
