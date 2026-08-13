<x-guest-layout>
    <x-slot name="title">Registrasi Berhasil - SIMAGANG PLN</x-slot>

    <div class="w-full max-w-lg mx-auto my-4 space-y-6">
        <!-- Progress Step Component (Step 3: Verified) -->
        <x-registration-progress currentStep="3" />

        <!-- Registration Success Card -->
        <div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-6 sm:p-10 shadow-sm text-center flex flex-col items-center space-y-6">

            <!-- Success Icon Circle -->
            <div class="w-44 h-44 sm:w-52 sm:h-52 rounded-full bg-slate-200/90 flex items-center justify-center shadow-inner my-2">
                <svg class="w-24 h-24 sm:w-28 sm:h-28 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <!-- Title & Description -->
            <div class="space-y-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-pln-blue tracking-tight">
                    Registrasi Berhasil
                </h1>
                <p class="text-sm sm:text-base text-slate-800 font-medium leading-relaxed max-w-sm mx-auto">
                    Data Anda berhasil disimpan,<br class="hidden sm:inline">
                    Silahkan menunggu verifikasi oleh Admin 1 X 24 Jam
                </p>
            </div>

            <!-- Status Badge -->
            @if ($participant->status === 'pending')
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-slate-200/90 border border-slate-300/60 text-slate-800 text-xs sm:text-sm font-semibold shadow-xs">
                    <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Menunggu verifikasi Admin</span>
                </div>
            @elseif ($participant->status === 'active')
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-800 text-xs sm:text-sm font-semibold">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Akun Telah Diverifikasi & Aktif</span>
                </div>
            @else
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-rose-100 border border-rose-300 text-rose-800 text-xs sm:text-sm font-semibold">
                    <svg class="w-4 h-4 text-rose-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Pendaftaran Ditolak</span>
                </div>
                @if ($participant->rejection_reason)
                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs text-left w-full max-w-sm">
                        <span class="font-bold block">Alasan Penolakan:</span>
                        <p class="mt-0.5">{{ $participant->rejection_reason }}</p>
                    </div>
                @endif
            @endif

            <!-- Primary Action Button: Kembali ke Beranda -->
            <div class="pt-4 w-full flex justify-center">
                <a href="{{ route('attendance.show') }}"
                   class="w-full max-w-xs py-3.5 px-6 bg-slate-300/90 hover:bg-slate-400/90 active:scale-[0.99] text-slate-900 font-bold rounded-2xl shadow-sm hover:shadow transition-all duration-200 text-sm inline-flex items-center justify-center space-x-2.5 focus:ring-2 focus:ring-slate-400 focus:outline-none cursor-pointer">
                    <svg class="w-5 h-5 text-slate-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
