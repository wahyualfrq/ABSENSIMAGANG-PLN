<x-guest-layout>
    <x-slot name="title">Selamat Datang - SIMAGANG PLN</x-slot>

    <div class="w-full max-w-md my-4 sm:my-8 px-2" x-data="{ showAttendanceForm: false, nim: '', type: 'hadir' }">

        <!-- Wireframe Landing View -->
        <div x-show="!showAttendanceForm"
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

            <!-- Face Recognition Illustration (Centered) -->
            <div class="w-48 h-48 sm:w-56 sm:h-56 bg-slate-200/80 rounded-2xl flex items-center justify-center relative p-5 mx-auto transition-transform hover:scale-[1.01] shadow-inner">
                <svg class="w-full h-full text-slate-800" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi Face Recognition">
                    <!-- Corner Brackets -->
                    <path d="M22 36 V22 H36" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M98 36 V22 H84" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M22 84 V98 H36" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M98 84 V98 H84" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>

                    <!-- User Silhouette -->
                    <!-- Head -->
                    <circle cx="60" cy="48" r="14" fill="currentColor"/>
                    <!-- Shoulders -->
                    <path d="M38 82 C38 68 48 66 60 66 C72 66 82 68 82 82 Z" fill="currentColor"/>

                    <!-- Scan Line Overlay -->
                    <line x1="25" y1="56" x2="95" y2="56" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Question & Action Buttons -->
            <div class="space-y-4 pt-2">
                <h2 class="text-xs sm:text-sm font-medium text-slate-800">Apakah sudah memiliki akun ?</h2>

                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <!-- Button Left: Sudah -->
                    <button type="button"
                        @click="showAttendanceForm = true"
                        aria-label="Sudah memiliki akun"
                        class="w-full py-3.5 px-4 bg-slate-200 hover:bg-slate-300 active:bg-slate-400 text-slate-900 font-semibold rounded-2xl text-xs sm:text-sm flex items-center justify-center space-x-2 border border-slate-300/80 transition-all duration-200 shadow-sm active:scale-95 focus:ring-2 focus:ring-pln-blue focus:outline-none">
                        <!-- Login / Entrance Arrow Icon -->
                        <svg class="w-5 h-5 text-slate-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l4-4m0 0l-4-4m4 4H3m6 4v1a3 3 0 003 3h6a3 3 0 003-3V7a3 3 0 00-3-3h-6a3 3 0 00-3 3v1" />
                        </svg>
                        <span>Sudah</span>
                    </button>

                    <!-- Button Right: Belum -->
                    <a href="{{ route('register.show') }}"
                        aria-label="Belum memiliki akun, menuju pendaftaran"
                        class="w-full py-3.5 px-4 bg-slate-200 hover:bg-slate-300 active:bg-slate-400 text-slate-900 font-semibold rounded-2xl text-xs sm:text-sm flex items-center justify-center space-x-2 border border-slate-300/80 transition-all duration-200 shadow-sm active:scale-95 focus:ring-2 focus:ring-pln-blue focus:outline-none">
                        <!-- User Plus Icon -->
                        <svg class="w-5 h-5 text-slate-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Belum</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Attendance Form View (Opened smoothly when user clicks "Sudah") -->
        <div x-show="showAttendanceForm"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">

            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Portal Presensi Peserta</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Masukkan NIM / NPM Anda untuk melanjutkan</p>
                </div>
                <button type="button" @click="showAttendanceForm = false"
                    aria-label="Kembali ke tampilan awal"
                    class="text-xs font-semibold text-slate-500 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-xl transition">
                    &larr; Kembali
                </button>
            </div>

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center space-x-2">
                    <span>⚠️ {{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">NIM / NPM Peserta Magang *</label>
                    <input type="text" x-model="nim" placeholder="Contoh: 09021282126000" autofocus
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Pilih Jenis Absensi *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="type = 'hadir'" :class="type === 'hadir' ? 'bg-pln-blue text-white border-pln-blue shadow-md' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'"
                            class="p-3.5 border rounded-2xl font-bold text-xs flex flex-col items-center justify-center space-y-1.5 transition">
                            <span class="text-lg">🏢</span>
                            <span>Hadir Kantor</span>
                        </button>
                        <button type="button" @click="type = 'wfh'" :class="type === 'wfh' ? 'bg-pln-blue text-white border-pln-blue shadow-md' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'"
                            class="p-3.5 border rounded-2xl font-bold text-xs flex flex-col items-center justify-center space-y-1.5 transition">
                            <span class="text-lg">🏠</span>
                            <span>Work From Home</span>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <a :href="type === 'hadir' ? '{{ route('attendance.hadir') }}?nim=' + nim : '{{ route('attendance.wfh') }}?nim=' + nim"
                        :class="!nim ? 'pointer-events-none opacity-50' : ''"
                        class="block w-full text-center py-3.5 px-4 bg-pln-blue hover:bg-sky-500 active:bg-sky-600 text-white font-bold rounded-2xl text-xs uppercase tracking-wider shadow-md hover:shadow-lg transition">
                        Lanjut ke Presensi &rarr;
                    </a>
                </div>
            </div>

        </div>

    </div>
</x-guest-layout>
