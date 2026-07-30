@props(['title' => null, 'hideHeader' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIMAGANG - PT PLN UID S2JB' }}</title>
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
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col justify-between antialiased selection:bg-pln-blue selection:text-white">
    @unless($hideHeader)
        <!-- Top Bar / Brand Header -->
        <header class="bg-white/90 border-b border-slate-200/80 backdrop-blur-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <!-- Brand Left -->
                <a href="{{ route('attendance.show') }}" class="flex items-center space-x-3 group">
                    <!-- PLN Official Logo Image -->
                    <div class="flex items-center space-x-2.5">
                        <img src="{{ asset('images/logopln.png') }}" alt="Logo PLN" class="h-9 w-auto object-contain rounded group-hover:scale-105 transition-transform">
                        <span class="font-extrabold text-xl tracking-tight text-pln-blue">PLN</span>
                    </div>
                    <span class="text-slate-300 font-light text-xl">|</span>
                    <span class="font-bold text-lg tracking-wider text-slate-800">SIMAGANG</span>
                </a>

                <!-- Right Status Indicator -->
                <div class="hidden sm:flex items-center space-x-2 text-xs font-medium text-slate-500">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span> Sistem Presensi Online
                    </span>
                </div>
            </div>
        </header>
    @endunless

    <!-- Main Content Container -->
    <main class="{{ $hideHeader ? 'w-full min-h-screen flex items-center justify-center p-0' : 'flex-grow flex items-center justify-center p-4 sm:p-6 lg:p-8' }}">
        {{ $slot }}
    </main>

    @unless($hideHeader)
        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200/80 py-4 text-center text-xs text-slate-500">
            <div class="max-w-7xl mx-auto px-4 flex items-center justify-center space-x-1">
                <span>&copy; Copyright PLN 2026 | Semua hak dilindungi</span>
            </div>
        </footer>
    @endunless
</body>
</html>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-4 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-center space-x-1">
            <span>&copy; Copyright PLN 2026 | Semua hak dilindungi</span>
        </div>
    </footer>
</body>
</html>
