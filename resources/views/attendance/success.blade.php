<x-guest-layout>
    <x-slot name="title">Absensi Berhasil - {{ $attendance->participant->name }}</x-slot>

    <!-- Overlay Backdrop & Modal Container (Closes to Dashboard Presensi) -->
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4"
         onclick="window.location.href='{{ route('attendance.show') }}'">
        
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 max-w-sm w-full text-center space-y-6 relative shadow-2xl animate-in zoom-in-95 duration-200"
             onclick="event.stopPropagation()">
            
            <!-- Close Button (X) -->
            <a href="{{ route('attendance.show') }}"
               class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 p-1.5 rounded-full hover:bg-slate-100 transition focus:outline-none"
               aria-label="Tutup popup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>

            <!-- Success Circle Icon -->
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full border-2 border-slate-900 flex items-center justify-center text-slate-900 mx-auto mt-2">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <!-- Heading Title -->
            <div>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Absensi Berhasil</h3>
            </div>

            @php
                // Time & Late Calculations
                $checkInFormatted = $attendance->check_in_time 
                    ? date('H.i', strtotime($attendance->check_in_time)) . ' WIB' 
                    : '-';
                $checkOutFormatted = $attendance->check_out_time 
                    ? date('H.i', strtotime($attendance->check_out_time)) . ' WIB' 
                    : '-';
                
                $checkInTimeOnly = $attendance->check_in_time ? date('H:i', strtotime($attendance->check_in_time)) : '07:45';
                $isLate = $attendance->is_late || ($checkInTimeOnly > '08:00');
                
                $dateFormatted = \Carbon\Carbon::parse($attendance->attendance_date)->translatedFormat('j F Y');
                
                $cardNum = ($attendance->type === 'wfh') ? '-' : ($attendance->guest_card_number ?? '-');
            @endphp

            <!-- Information Summary Box (Matching Wireframe) -->
            <div class="p-4.5 rounded-2xl bg-slate-100/90 border border-slate-200/80 text-left text-xs space-y-3">
                <!-- Top Row: Date + Status Badge (Tepat Waktu / Terlambat) -->
                <div class="flex items-center justify-between border-b border-slate-200/80 pb-2.5">
                    <span class="font-extrabold text-slate-900">{{ $dateFormatted }}</span>
                    @if($isLate)
                        <span class="px-3 py-1 text-[11px] font-bold rounded-full bg-[#FEFCBF] text-[#744210]">
                            Terlambat
                        </span>
                    @else
                        <span class="px-3 py-1 text-[11px] font-bold rounded-full bg-[#C6F6D5] text-[#276749]">
                            Tepat Waktu
                        </span>
                    @endif
                </div>

                <!-- Detail Items with Icons -->
                <!-- 1. Jam Masuk -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2 text-slate-600 font-semibold">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l4-4m0 0l-4-4m4 4H3m6 4v1a3 3 0 003 3h6a3 3 0 003-3V7a3 3 0 00-3-3h-6a3 3 0 00-3 3v1"/>
                        </svg>
                        <span>Jam masuk</span>
                    </div>
                    <span class="text-slate-900 font-extrabold font-mono">{{ $checkInFormatted }}</span>
                </div>

                <!-- 2. Jam Keluar -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2 text-slate-600 font-semibold">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Jam keluar</span>
                    </div>
                    <span class="text-slate-900 font-extrabold font-mono">{{ $checkOutFormatted }}</span>
                </div>

                <!-- 3. Status Kehadiran -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2 text-slate-600 font-semibold">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Status kehadiran</span>
                    </div>
                    <span class="text-slate-900 font-extrabold">Hadir</span>
                </div>

                <!-- 4. Nomor Kartu -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2 text-slate-600 font-semibold">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-4 0h4"/>
                        </svg>
                        <span>Nomor kartu</span>
                    </div>
                    <span class="text-slate-900 font-extrabold">{{ $cardNum }}</span>
                </div>
            </div>

            <!-- Primary Action Button ("Beranda") -->
            <div>
                <a href="{{ route('attendance.show') }}"
                   class="w-full h-13 sm:h-14 bg-slate-900 hover:bg-slate-800 active:scale-[0.99] text-white font-extrabold rounded-2xl text-sm sm:text-base flex items-center justify-center space-x-2.5 shadow-md transition-all duration-200 cursor-pointer">
                    <svg class="w-5 h-5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
