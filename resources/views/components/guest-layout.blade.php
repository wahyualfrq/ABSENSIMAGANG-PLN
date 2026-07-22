@props(['title' => null])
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
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen flex flex-col justify-between antialiased selection:bg-pln-blue selection:text-white">
    <!-- Top Bar / Brand Header -->
    <header class="border-b border-slate-800 bg-slate-950/60 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-pln-blue to-pln-cyan flex items-center justify-center font-bold text-white shadow-lg shadow-pln-blue/20 text-xl">
                    ⚡
                </div>
                <div>
                    <h1 class="font-extrabold text-lg leading-tight tracking-tight text-white">SIMAGANG</h1>
                    <p class="text-xs text-slate-400 font-medium">PT PLN (Persero) UID S2JB</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-slate-400">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-800 text-pln-cyan border border-slate-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 mr-2 animate-pulse"></span> Sistema Online
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow flex items-center justify-center p-4 sm:p-6 lg:p-8">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-950/80 py-4 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4">
            &copy; {{ date('Y') }} PT PLN (Persero) UID S2JB. Sistem Absensi Peserta Magang. All rights reserved.
        </div>
    </footer>
</body>
</html>
