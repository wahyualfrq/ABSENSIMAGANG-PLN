<x-guest-layout>
    <x-slot name="title">Absensi Berhasil - {{ $attendance->participant->name }}</x-slot>

    <!-- Overlay Backdrop & Modal Container (Matching Wireframe 2) -->
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 max-w-sm w-full text-center space-y-5 relative shadow-2xl animate-in zoom-in-95 duration-200">
            
            <!-- Close Button (X) -->
            <a href="{{ route('attendance.show') }}"
               class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 p-1.5 rounded-full hover:bg-slate-100 transition focus:outline-none"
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
            <div class="space-y-1">
                <h3 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Absensi Berhasil</h3>
            </div>

            <!-- Information Summary Box (Matching Wireframe 2) -->
            <div class="p-4 rounded-2xl bg-slate-100/90 border border-slate-200/80 text-left text-xs space-y-2.5">
                <div class="flex justify-between border-b border-slate-200/60 pb-2">
                    <span class="text-slate-500 font-medium">Nama Peserta</span>
                    <span class="text-slate-900 font-bold truncate max-w-[170px]">{{ $attendance->participant->name }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200/60 pb-2">
                    <span class="text-slate-500 font-medium">Jam Masuk</span>
                    <span class="text-slate-900 font-bold font-mono">{{ $attendance->check_in_time }} WIB</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500 font-medium">Status</span>
                    <span class="text-slate-900 font-bold">Hadir</span>
                </div>
            </div>

            <!-- Primary Action Button: Lihat Riwayat Absensi -->
            <div class="pt-1">
                <a href="{{ route('attendance.history') }}"
                   class="w-full py-3.5 px-4 bg-slate-900 hover:bg-slate-800 active:scale-[0.99] text-white font-bold rounded-2xl text-xs sm:text-sm flex items-center justify-center space-x-2 shadow-sm transition-all duration-200 cursor-pointer">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Lihat Riwayat Absensi</span>
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>
