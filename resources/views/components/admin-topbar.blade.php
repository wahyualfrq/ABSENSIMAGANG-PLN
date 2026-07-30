<header class="bg-transparent py-4 px-4 sm:px-6 lg:px-8 flex items-center justify-between font-sans">
    <!-- Left Section: Mobile Drawer Toggle & Search Bar -->
    <div class="flex items-center space-x-3 flex-1 max-w-md">
        <!-- Mobile Drawer Hamburger Toggle -->
        <button type="button" @click="sidebarOpen = true"
            class="lg:hidden p-2.5 rounded-2xl bg-white border border-slate-200 text-slate-700 hover:text-slate-900 focus:outline-none cursor-pointer shadow-2xs">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Search Bar Component (Matching Wireframe) -->
        <div class="relative w-full">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="text" placeholder="Search ..."
                class="w-full py-2.5 pl-11 pr-4 bg-white border border-slate-200/90 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
        </div>
    </div>

    <!-- Right Section: Notification & Admin Profile (Matching Wireframe) -->
    <div class="flex items-center space-x-3.5 pl-4">
        <!-- Notification Bell with Red Badge Dot -->
        <button type="button" class="relative p-2.5 rounded-full bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-50 transition shadow-2xs cursor-pointer" aria-label="Notifikasi">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <!-- Red Notification Dot Badge -->
            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white"></span>
        </button>

        <!-- Admin Profile Pill Button (Matching Wireframe) -->
        <div class="flex items-center space-x-2.5 bg-white border border-slate-200/90 rounded-full px-3.5 py-1.5 shadow-2xs">
            <div class="w-7 h-7 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-700 font-bold shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-slate-800 pr-1 truncate max-w-[120px]">
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </div>
    </div>
</header>
