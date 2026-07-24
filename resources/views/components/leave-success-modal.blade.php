@props([
    'show' => false,
    'status' => 'Menunggu Persetujuan Admin',
    'redirectUrl' => route('attendance.history'),
])

<div x-show="{{ $show }}"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
     style="display: none;">
    
    <div x-show="{{ $show }}"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-90 translate-y-4"
         class="bg-white rounded-3xl p-6 sm:p-8 max-w-sm w-full text-center space-y-6 shadow-2xl relative border border-slate-100"
         @click.away="window.location.href = '{{ $redirectUrl }}'">
        
        <!-- Close Button (X) -->
        <a href="{{ $redirectUrl }}" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1 rounded-full hover:bg-slate-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </a>

        <!-- Success Circle Icon (Matching Wireframe 2) -->
        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-2 border-slate-900 mx-auto flex items-center justify-center pt-1">
            <svg class="w-10 h-10 sm:w-12 sm:h-12 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <!-- Heading Text -->
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pengajuan Berhasil Dikirim</h2>
        </div>

        <!-- Summary Details Box (Matching Wireframe 2) -->
        <div class="bg-slate-100/90 border border-slate-200/70 rounded-2xl p-4 text-center space-y-1">
            <p class="text-xs font-semibold text-slate-500">Status</p>
            <p class="text-sm font-bold text-slate-900">{{ $status }}</p>
        </div>

        <!-- Primary Action Button ("Kembali ke Beranda") -->
        <div class="pt-1">
            <a href="{{ $redirectUrl }}"
               class="w-full py-3.5 px-5 bg-slate-900 hover:bg-slate-800 active:scale-[0.99] text-white font-extrabold rounded-2xl text-sm sm:text-base flex items-center justify-center space-x-2 shadow-md transition-all duration-200 cursor-pointer">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</div>
