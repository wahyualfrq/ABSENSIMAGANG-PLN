<aside class="w-64 bg-white border-r border-slate-200/80 h-screen sticky top-0 flex flex-col justify-start py-6 px-4 shrink-0 font-sans shadow-2xs select-none">
    <div class="space-y-6">
        <!-- 1. Logo Header dengan Divider Tipis -->
        <div class="px-2 pt-1 pb-4 flex items-center space-x-3 border-b border-slate-200/80">
            <img src="{{ asset('images/logopln.png') }}" alt="Logo PLN" class="h-9 w-auto object-contain">
            <span class="font-black text-2xl tracking-tight text-[#00A2E9]">PLN</span>
        </div>

        <!-- 2. Menu Navigasi Utama (5 Item Terstruktur) -->
        <nav class="space-y-2">
            <!-- 1. Dashboard -->
            <a href="{{ route('dashboard') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-[#00A2E9] text-white shadow-md shadow-[#00A2E9]/20' : 'text-slate-800 hover:bg-[#EBF8FF] hover:text-[#00A2E9]' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-800 group-hover:text-[#00A2E9]' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- 2. Konfirmasi Akun -->
            <a href="{{ route('verifications.index') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 group {{ request()->routeIs('verifications.*') ? 'bg-[#00A2E9] text-white shadow-md shadow-[#00A2E9]/20' : 'text-slate-800 hover:bg-[#EBF8FF] hover:text-[#00A2E9]' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('verifications.*') ? 'text-white' : 'text-slate-800 group-hover:text-[#00A2E9]' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Konfirmasi Akun</span>
            </a>

            <!-- 3. Konfirmasi Izin -->
            <a href="{{ route('leave-requests.index') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 group {{ request()->routeIs('leave-requests.*') ? 'bg-[#00A2E9] text-white shadow-md shadow-[#00A2E9]/20' : 'text-slate-800 hover:bg-[#EBF8FF] hover:text-[#00A2E9]' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('leave-requests.*') ? 'text-white' : 'text-slate-800 group-hover:text-[#00A2E9]' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Konfirmasi Izin</span>
            </a>

            <!-- 4. Data Peserta Magang -->
            <a href="{{ route('participants.index') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 group {{ request()->routeIs('participants.*') || request()->routeIs('attendances.*') ? 'bg-[#00A2E9] text-white shadow-md shadow-[#00A2E9]/20' : 'text-slate-800 hover:bg-[#EBF8FF] hover:text-[#00A2E9]' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('participants.*') || request()->routeIs('attendances.*') ? 'text-white' : 'text-slate-800 group-hover:text-[#00A2E9]' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span>Data Peserta Magang</span>
            </a>

            <!-- 5. Laporan -->
            <a href="{{ route('reports.index') }}"
                class="flex items-center space-x-3.5 px-4 py-3 rounded-2xl text-sm font-bold transition-all duration-200 group {{ request()->routeIs('reports.*') ? 'bg-[#00A2E9] text-white shadow-md shadow-[#00A2E9]/20' : 'text-slate-800 hover:bg-[#EBF8FF] hover:text-[#00A2E9]' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('reports.*') ? 'text-white' : 'text-slate-800 group-hover:text-[#00A2E9]' }} transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Laporan</span>
            </a>
        </nav>
    </div>
</aside>
