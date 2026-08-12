<header class="bg-[#9BA0A6] py-3.5 px-4 sm:px-6 lg:px-8 flex items-center justify-between font-sans shadow-xs">
    <!-- Left Section: Mobile Drawer Toggle & Search Bar (Matching Wireframe Image Exactly) -->
    <div class="flex items-center space-x-3 flex-1 max-w-md">
        <!-- Mobile Drawer Hamburger Toggle -->
        <button type="button" @click="sidebarOpen = true"
            class="lg:hidden p-2 rounded-xl bg-white border border-slate-300 text-slate-700 hover:text-slate-900 focus:outline-none cursor-pointer shadow-2xs"
            aria-label="Buka Menu Sidebar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Search Bar Component (Search ...) -->
        <form method="GET" action="{{ route('dashboard') }}" class="w-full relative flex items-center">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ..."
                aria-label="Pencarian Data Peserta"
                class="w-full py-2.5 pl-10 pr-4 bg-white border border-slate-300/90 rounded-2xl text-xs font-bold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
        </form>
    </div>

    <!-- Right Section: Notification & Admin Profile Dropdown -->
    <div class="flex items-center space-x-3 pl-4">

        <!-- 1. DYNAMIC NOTIFICATION BELL WITH RED BADGE COUNT & DROPDOWN -->
        <div class="relative" x-data="{ notifOpen: false }">
            <button type="button" 
                @click="notifOpen = !notifOpen"
                @click.away="notifOpen = false"
                class="relative p-2 rounded-xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition shadow-2xs cursor-pointer focus:outline-none"
                aria-label="Notifikasi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <!-- Red Notification Badge Number (Shows real pending count from database) -->
                @if (isset($adminNotificationCount) && $adminNotificationCount > 0)
                    <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 bg-rose-500 text-white font-extrabold text-[11px] rounded-full ring-2 ring-white flex items-center justify-center shadow-xs animate-pulse">
                        {{ $adminNotificationCount }}
                    </span>
                @endif
            </button>

            <!-- Notification Dropdown Container -->
            <div x-show="notifOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                 class="absolute right-0 mt-2 w-80 sm:w-96 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 divide-y divide-slate-100 font-sans"
                 style="display: none;">
                
                <!-- Notification Header -->
                <div class="px-4 py-3 flex items-center justify-between bg-slate-50 rounded-t-2xl border-b border-slate-100">
                    <h3 class="text-xs font-extrabold text-slate-900 tracking-tight">Notifikasi Aktivitas</h3>
                    @if (isset($adminNotificationCount) && $adminNotificationCount > 0)
                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700">
                            {{ $adminNotificationCount }} Menunggu
                        </span>
                    @endif
                </div>

                <!-- Notification Dynamic List Items -->
                <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                    @if (isset($adminNotifications) && $adminNotifications->isNotEmpty())
                        @foreach ($adminNotifications as $notif)
                            <div class="p-3.5 hover:bg-slate-50/80 transition flex items-start space-x-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-xs font-bold {{ $notif['badge_bg'] ?? 'bg-slate-100 text-slate-700' }}">
                                    🔔
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $notif['title'] }}</p>
                                    <p class="text-[11px] font-semibold text-slate-600 line-clamp-2 mt-0.5">{{ $notif['message'] }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 mt-1 flex items-center space-x-1">
                                        <span>🕒</span>
                                        <span>{{ $notif['time'] }}</span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Empty State when no activity notification exists -->
                        <div class="py-8 px-4 text-center text-slate-500 space-y-2">
                            <svg class="w-8 h-8 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <p class="text-xs font-bold text-slate-600">Belum ada notifikasi terbaru.</p>
                        </div>
                    @endif
                </div>

                <!-- Notification Footer (Lihat Semua) -->
                <div class="p-2.5 bg-slate-50 rounded-b-2xl text-center border-t border-slate-100">
                    <a href="{{ route('leave-requests.index') }}" class="text-xs font-bold text-[#00A2E9] hover:underline block py-1">
                        Lihat Semua
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. ADMIN PROFILE PILL BUTTON + DROPDOWN MENU -->
        <div class="relative" x-data="{ profileOpen: false }">
            <button type="button"
                @click="profileOpen = !profileOpen"
                @click.away="profileOpen = false"
                class="flex items-center space-x-2 bg-white border border-slate-300 rounded-xl px-3 py-1.5 shadow-2xs hover:bg-slate-50 transition cursor-pointer focus:outline-none"
                aria-label="Menu Pengguna Administrator">
                <div class="w-6 h-6 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-700 font-bold shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-xs font-bold text-slate-800 pr-1 truncate max-w-[140px]">
                    {{ auth()->user()->name ?? 'Administrator PLN' }}
                </span>
                <svg class="w-3.5 h-3.5 text-slate-500 transition-transform duration-200" :class="profileOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Dropdown Menu items (Identitas Account Header & Logout Button ONLY) -->
            <div x-show="profileOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                 class="absolute right-0 mt-2 w-52 bg-white border border-slate-200 rounded-2xl shadow-xl py-2 z-50 divide-y divide-slate-100 font-sans"
                 style="display: none;">
                
                <!-- Admin Name & Email Header Information -->
                <div class="px-4 py-2.5 text-xs">
                    <p class="font-extrabold text-slate-900 truncate">{{ auth()->user()->name ?? 'Administrator PLN' }}</p>
                    <p class="text-slate-500 text-[11px] font-semibold truncate">{{ auth()->user()->email ?? 'admin@pln.co.id' }}</p>
                </div>

                <!-- Single Action: Logout Button -->
                <div class="py-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center space-x-2 px-4 py-2.5 text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
