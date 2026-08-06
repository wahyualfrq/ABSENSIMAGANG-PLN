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
            <input type="text" placeholder="Cari peserta..."
                class="w-full py-2.5 pl-11 pr-4 bg-white border border-slate-200/90 rounded-full text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
        </div>
    </div>

    <!-- Right Section: Notification & Admin Profile Dropdown (Matching Wireframe) -->
    <div class="flex items-center space-x-3.5 pl-4" x-data="{ profileOpen: false, hasNotification: true }">
        <!-- Notification Bell with Red Badge Dot -->
        <button type="button" 
            @click="hasNotification = false"
            class="relative p-2.5 rounded-full bg-white border border-slate-200/90 text-slate-700 hover:bg-slate-50 transition shadow-2xs cursor-pointer focus:outline-none"
            aria-label="Notifikasi">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <!-- Red Notification Dot Badge (Visible when hasNotification is true) -->
            <template x-if="hasNotification">
                <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white animate-pulse"></span>
            </template>
        </button>

        <!-- Admin Profile Pill Button + Dropdown Menu -->
        <div class="relative">
            <button type="button"
                @click="profileOpen = !profileOpen"
                @click.away="profileOpen = false"
                class="flex items-center space-x-2.5 bg-white border border-slate-200/90 rounded-full px-3.5 py-1.5 shadow-2xs hover:bg-slate-50 transition cursor-pointer focus:outline-none">
                <div class="w-7 h-7 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-700 font-bold shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-800 pr-1 truncate max-w-[120px]">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
                <svg class="w-3.5 h-3.5 text-slate-500 transition-transform duration-200" :class="profileOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Dropdown Menu items (Profil, Pengaturan, Logout) -->
            <div x-show="profileOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                 class="absolute right-0 mt-2 w-48 bg-white border border-slate-200/90 rounded-2xl shadow-xl py-2 z-50 divide-y divide-slate-100 font-sans"
                 style="display: none;">
                
                <div class="px-4 py-2 text-xs">
                    <p class="font-extrabold text-slate-900 truncate">{{ auth()->user()->name ?? 'Admin PLN' }}</p>
                    <p class="text-slate-500 text-[11px] font-semibold truncate">{{ auth()->user()->email ?? 'admin@pln.co.id' }}</p>
                </div>

                <div class="py-1 text-xs font-bold text-slate-700 space-y-0.5">
                    <a href="{{ route('master.index') }}" class="flex items-center space-x-2 px-4 py-2 hover:bg-slate-50 hover:text-pln-blue transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Profil</span>
                    </a>
                    <a href="{{ route('master.index') }}" class="flex items-center space-x-2 px-4 py-2 hover:bg-slate-50 hover:text-pln-blue transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Pengaturan</span>
                    </a>
                </div>

                <div class="py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center space-x-2 px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
