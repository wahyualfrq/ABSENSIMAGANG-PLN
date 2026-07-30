<aside class="w-64 bg-white border-r border-slate-200/80 min-h-screen flex flex-col justify-between py-6 px-4 shrink-0 font-sans">
    <div class="space-y-8">
        <!-- Brand / Logo Section (Matching Wireframe) -->
        <div class="px-3 py-2 flex items-center space-x-3">
            <img src="{{ asset('images/logopln.png') }}" alt="Logo PLN" class="h-9 w-auto object-contain">
            <span class="font-extrabold text-2xl tracking-tight text-pln-blue">PLN</span>
        </div>

        <!-- Navigation Menu List (Exact 4 Items Matching UI Wireframe) -->
        <nav class="space-y-2">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-pln-blue text-white shadow-md shadow-pln-blue/20' : 'text-slate-800 hover:bg-slate-100/80 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- 2. Konfirmasi Pengajuan -->
            <a href="{{ route('leave-requests.index') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('leave-requests.*') ? 'bg-pln-blue text-white shadow-md shadow-pln-blue/20' : 'text-slate-800 hover:bg-slate-100/80 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('leave-requests.*') ? 'text-white' : 'text-slate-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Konfirmasi Pengajuan</span>
            </a>

            <!-- 3. Data Peserta Magang -->
            <a href="{{ route('participants.index') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('participants.*') || request()->routeIs('verifications.*') || request()->routeIs('attendances.*') ? 'bg-pln-blue text-white shadow-md shadow-pln-blue/20' : 'text-slate-800 hover:bg-slate-100/80 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('participants.*') || request()->routeIs('verifications.*') || request()->routeIs('attendances.*') ? 'text-white' : 'text-slate-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span>Data Peserta Magang</span>
            </a>

            <!-- 4. Laporan -->
            <a href="{{ route('reports.index') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-pln-blue text-white shadow-md shadow-pln-blue/20' : 'text-slate-800 hover:bg-slate-100/80 hover:text-slate-900' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('reports.*') ? 'text-white' : 'text-slate-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Laporan</span>
            </a>
        </nav>
    </div>

    <!-- Bottom Action: Logout Button (Matching Wireframe) -->
    <div class="pt-6 border-t border-slate-100 px-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center space-x-3 px-4 py-3 rounded-2xl text-sm font-bold text-slate-800 hover:bg-rose-50 hover:text-rose-600 transition-all duration-200 cursor-pointer">
                <svg class="w-5 h-5 shrink-0 text-slate-800 hover:text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
