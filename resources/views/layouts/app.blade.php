<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard SIMAGANG - PT PLN UID S2JB' }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pln: {
                            blue: '#00A2E9',
                            dark: '#0B2545',
                            navy: '#134074',
                            cyan: '#00C8FF',
                            yellow: '#FFF000',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col antialiased selection:bg-pln-blue selection:text-white" x-data="{ mobileMenuOpen: false }">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200/80 backdrop-blur-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand & Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-9 bg-amber-400 border border-amber-500 rounded flex items-center justify-center shadow-sm relative overflow-hidden group-hover:scale-105 transition-transform">
                                <svg class="w-5 h-6 text-red-600 drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M13 2L3 14h7v8l10-12h-7z"/>
                                </svg>
                            </div>
                            <span class="font-extrabold text-xl tracking-tight text-slate-900">PLN</span>
                        </div>
                        <span class="text-slate-300 font-light text-xl">|</span>
                        <span class="font-bold text-lg tracking-wider text-slate-800">SIMAGANG</span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-sky-50 text-pln-blue font-bold border border-sky-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('participants.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('participants.*') ? 'bg-sky-50 text-pln-blue font-bold border border-sky-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Peserta Magang
                    </a>
                    <a href="{{ route('attendances.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('attendances.*') ? 'bg-sky-50 text-pln-blue font-bold border border-sky-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Data Absensi
                    </a>
                    <a href="{{ route('leave-requests.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('leave-requests.*') ? 'bg-sky-50 text-pln-blue font-bold border border-sky-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Izin / Sakit
                    </a>

                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('master.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('master.*') ? 'bg-sky-50 text-pln-blue font-bold border border-sky-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Master Data
                        </a>
                    @endif

                    <a href="{{ route('reports.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ request()->routeIs('reports.*') ? 'bg-sky-50 text-pln-blue font-bold border border-sky-200' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Laporan PDF
                    </a>
                </nav>

                <!-- User Profile & Logout -->
                <div class="hidden md:flex items-center space-x-3">
                    <div class="text-right">
                        <span class="block text-xs font-bold text-slate-900 leading-tight">{{ auth()->user()->name ?? 'User' }}</span>
                        <span class="block text-[10px] text-pln-blue uppercase font-bold tracking-wider">{{ auth()->user()->role ?? 'User' }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="p-2 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if (session('success'))
            <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-4 text-center text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-center space-x-1">
            <span>&copy; Copyright PLN 2026 | Semua hak dilindungi</span>
        </div>
    </footer>
</body>
</html>
