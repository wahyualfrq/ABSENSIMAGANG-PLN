<x-guest-layout>
    <x-slot name="title">Pilih Jenis Kehadiran - SIMAGANG PLN</x-slot>

    <div class="w-full max-w-lg mx-auto my-4 sm:my-6 px-2" x-data="attendanceChoice()">

        <!-- STEP 1: GUEST LANDING VIEW -->
        <div x-show="!showChoicePage"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6 text-center">

            <!-- Heading Section -->
            <div class="space-y-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h1>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-xs mx-auto">
                    Silahkan pilih menu dibawah untuk melanjutkan proses
                </p>
            </div>

            <!-- Face Recognition Illustration -->
            <div class="w-48 h-48 sm:w-56 sm:h-56 bg-slate-200/80 rounded-2xl flex items-center justify-center relative p-5 mx-auto transition-transform hover:scale-[1.01] shadow-inner">
                <svg class="w-full h-full text-slate-800" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi Face Recognition">
                    <path d="M22 36 V22 H36" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M98 36 V22 H84" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M22 84 V98 H36" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M98 84 V98 H84" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="60" cy="48" r="14" fill="currentColor"/>
                    <path d="M38 82 C38 68 48 66 60 66 C72 66 82 68 82 82 Z" fill="currentColor"/>
                    <line x1="25" y1="56" x2="95" y2="56" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Question & Action Buttons -->
            <div class="space-y-4 pt-2">
                <h2 class="text-xs sm:text-sm font-medium text-slate-800">Apakah sudah memiliki akun ?</h2>

                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <!-- Button Left: Sudah -->
                    <button type="button"
                        @click="showChoicePage = true"
                        aria-label="Sudah memiliki akun"
                        class="w-full py-3.5 px-4 bg-slate-200 hover:bg-slate-300 active:bg-slate-400 text-slate-900 font-semibold rounded-2xl text-xs sm:text-sm flex items-center justify-center space-x-2 border border-slate-300/80 transition-all duration-200 shadow-sm active:scale-95 focus:ring-2 focus:ring-pln-blue focus:outline-none cursor-pointer">
                        <svg class="w-5 h-5 text-slate-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l4-4m0 0l-4-4m4 4H3m6 4v1a3 3 0 003 3h6a3 3 0 003-3V7a3 3 0 00-3-3h-6a3 3 0 00-3 3v1" />
                        </svg>
                        <span>Sudah</span>
                    </button>

                    <!-- Button Right: Belum -->
                    <a href="{{ route('register.show') }}"
                        aria-label="Belum memiliki akun, menuju pendaftaran"
                        class="w-full py-3.5 px-4 bg-slate-200 hover:bg-slate-300 active:bg-slate-400 text-slate-900 font-semibold rounded-2xl text-xs sm:text-sm flex items-center justify-center space-x-2 border border-slate-300/80 transition-all duration-200 shadow-sm active:scale-95 focus:ring-2 focus:ring-pln-blue focus:outline-none cursor-pointer">
                        <svg class="w-5 h-5 text-slate-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Belum</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- STEP 2: PILIH JENIS KEHADIRAN (MATCHES WIREFRAME 100%) -->
        <div x-show="showChoicePage"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="space-y-6">

            <!-- Realtime Clock & Date Banner Card (Matching Wireframe Header) -->
            <div class="bg-[#D9DDE2]/90 border border-slate-300/80 rounded-3xl p-6 text-center space-y-2 shadow-2xs">
                <!-- Realtime Digital Clock (HH.MM.SS) -->
                <div class="text-4xl sm:text-5xl font-black text-slate-900 tracking-tight font-mono" x-text="currentTime">
                    00.00.00
                </div>

                <!-- Realtime Date (Hari, DD Bulan YYYY) -->
                <div class="text-xs sm:text-sm font-bold text-slate-600" x-text="currentDate">
                    -
                </div>

                <!-- Location Badge Pill -->
                <div class="pt-1">
                    <span class="inline-flex items-center space-x-1.5 px-3.5 py-1 bg-white/90 border border-slate-300/80 text-[11px] font-bold text-slate-700 rounded-full shadow-2xs">
                        <span>📍</span>
                        <span>PLN UID S2JB</span>
                    </span>
                </div>

                <!-- Work Hours Footer -->
                <div class="flex items-center justify-between pt-3 border-t border-slate-300/60 mt-3 text-[11px] font-bold text-slate-600">
                    <span>Jam Masuk : 08.00 WIB</span>
                    <span>Jam Keluar : 16.30 WIB</span>
                </div>
            </div>

            <!-- Section Title -->
            <div class="text-left px-1">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pilih jenis kehadiran</h2>
            </div>

            <!-- Attendance Options Grid / List -->
            <div class="space-y-4">
                
                <!-- Card 1: Hadir (Absen Masuk di Kantor) -->
                <x-attendance-option-card
                    title="HADIR"
                    description="Absen di Kantor dengan face recognition + lokasi"
                    href="{{ route('attendance.hadir') }}">
                    <x-slot name="icon">
                        <!-- Face Recognition Scanner Icon -->
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-slate-900" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7V5a2 2 0 012-2h2M17 3h2a2 2 0 012 2v2M21 17v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2" />
                            <circle cx="12" cy="10" r="2.5" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17c0-2.2 1.8-4 4-4s4 1.8 4 4" />
                        </svg>
                    </x-slot>
                </x-attendance-option-card>

                <!-- Card 2: WFH -->
                <x-attendance-option-card
                    title="WFH"
                    description="Absen dari rumah menggunakan face recognition"
                    href="{{ route('attendance.wfh') }}">
                    <x-slot name="icon">
                        <!-- Laptop Icon -->
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-slate-900" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <rect x="3" y="4" width="18" height="12" rx="2" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 20h20"/>
                        </svg>
                    </x-slot>
                </x-attendance-option-card>

                <!-- Card 3: Izin / Sakit -->
                <x-attendance-option-card
                    title="Izin / Sakit"
                    description="Mengajukan perizinan"
                    href="{{ route('leave.create') }}">
                    <x-slot name="icon">
                        <!-- Document Icon -->
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-slate-900" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </x-slot>
                </x-attendance-option-card>

                <!-- Card 4: Pulang (NEW MENU - Exit Icon) -->
                <x-attendance-option-card
                    title="Pulang"
                    description="Absen pulang menggunakan face recognition + lokasi"
                    href="{{ route('attendance.pulang') }}">
                    <x-slot name="icon">
                        <!-- Exit / Logout Icon -->
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-slate-900" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </x-slot>
                </x-attendance-option-card>

            </div>

        </div>

    </div>

    <script>
        function attendanceChoice() {
            return {
                showChoicePage: {{ request('step') === 'choice' ? 'true' : 'false' }},
                currentTime: '',
                currentDate: '',

                init() {
                    this.updateClock();
                    setInterval(() => {
                        this.updateClock();
                    }, 1000);
                },

                updateClock() {
                    const now = new Date();
                    
                    // Format HH.MM.SS
                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    const seconds = String(now.getSeconds()).padStart(2, '0');
                    this.currentTime = `${hours}.${minutes}.${seconds}`;

                    // Format Hari, DD Bulan YYYY (Indonesian Locale)
                    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    
                    const dayName = days[now.getDay()];
                    const dateNum = String(now.getDate()).padStart(2, '0');
                    const monthName = months[now.getMonth()];
                    const year = now.getFullYear();

                    this.currentDate = `${dayName}, ${dateNum} ${monthName} ${year}`;
                }
            }
        }
    </script>
</x-guest-layout>
