@props(['title' => null])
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
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex flex-col antialiased selection:bg-pln-blue selection:text-white" x-data="{ mobileMenuOpen: false }">

    <!-- Top Navigation Bar -->
    <header class="bg-slate-900/90 border-b border-slate-800 backdrop-blur-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand & Logo -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-pln-blue to-pln-cyan flex items-center justify-center font-bold text-white shadow-lg shadow-pln-blue/20">
                            ⚡
                        </div>
                        <div>
                            <span class="font-extrabold text-base tracking-tight text-white block leading-tight">SIMAGANG</span>
                            <span class="text-[10px] text-slate-400 font-medium block">PT PLN (Persero) UID S2JB</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('dashboard') ? 'bg-pln-blue/15 text-pln-cyan border border-pln-blue/30' : 'text-slate-300 hover:bg-slate-800' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('participants.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('participants.*') || request()->routeIs('verifications.*') ? 'bg-pln-blue/15 text-pln-cyan border border-pln-blue/30' : 'text-slate-300 hover:bg-slate-800' }}">
                        Peserta Magang
                    </a>
                    <a href="{{ route('attendances.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('attendances.*') ? 'bg-pln-blue/15 text-pln-cyan border border-pln-blue/30' : 'text-slate-300 hover:bg-slate-800' }}">
                        Data Absensi
                    </a>
                    <a href="{{ route('leave-requests.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('leave-requests.*') ? 'bg-pln-blue/15 text-pln-cyan border border-pln-blue/30' : 'text-slate-300 hover:bg-slate-800' }}">
                        Izin / Sakit
                    </a>

                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('master.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('master.*') ? 'bg-pln-blue/15 text-pln-cyan border border-pln-blue/30' : 'text-slate-300 hover:bg-slate-800' }}">
                            Master Data
                        </a>
                    @endif

                    <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('reports.*') ? 'bg-pln-blue/15 text-pln-cyan border border-pln-blue/30' : 'text-slate-300 hover:bg-slate-800' }}">
                        Laporan PDF
                    </a>
                </nav>

                <!-- User Profile & Logout -->
                <div class="hidden md:flex items-center space-x-3">
                    <div class="text-right">
                        <span class="block text-xs font-semibold text-white leading-tight">{{ auth()->user()->name ?? 'User' }}</span>
                        <span class="block text-[10px] text-pln-cyan uppercase font-bold tracking-wider">{{ auth()->user()->role ?? 'User' }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="p-2 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-slate-300 hover:text-rose-400 border border-slate-700 transition">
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
            <div class="mb-5 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-slate-950 py-4 text-center text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4">
            &copy; {{ date('Y') }} PT PLN (Persero) UID S2JB. Sistem Informasi Absensi Peserta Magang (SIMAGANG).
        </div>
    </footer>
</body>
</html>
