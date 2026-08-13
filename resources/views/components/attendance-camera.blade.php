@props([
    'onCapture' => 'handleCameraAction()',
    'onReset' => 'resetCameraAction()',
])

<div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-xs text-center space-y-6">
    
    <!-- Circular Camera Preview Area -->
    <div class="relative mx-auto">
        <div class="w-52 h-52 sm:w-64 sm:h-64 rounded-full bg-white border border-slate-200/90 shadow-inner flex flex-col items-center justify-center relative overflow-hidden mx-auto transition-all">
            
            <!-- Hidden Canvas for Future Live Capture -->
            <canvas x-ref="canvas" class="hidden"></canvas>

            <!-- Idle Camera Placeholder (Dummy Mode) -->
            <div x-show="!captured" class="flex flex-col items-center justify-center space-y-2 text-slate-400 p-4">
                <svg class="w-16 h-16 sm:w-20 sm:h-20 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M3 9a2 2 0 012-2h0.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <circle cx="12" cy="13" r="3" stroke-width="1.2"/>
                </svg>
                <span class="text-xs font-semibold text-slate-400">Dummy Camera Preview</span>
            </div>

            <!-- Captured Face Image Preview -->
            <div x-show="captured" class="w-full h-full relative flex items-center justify-center bg-slate-800" style="display: none;">
                <img :src="photoBase64" class="w-full h-full object-cover rounded-full" alt="Captured Face Preview">
                <div class="absolute inset-0 bg-black/20 flex items-center justify-center backdrop-blur-[1px]">
                    <span class="bg-emerald-500 text-white p-2 sm:p-2.5 rounded-full shadow-lg animate-in zoom-in-75 duration-200">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </div>
            </div>

            <!-- Dashed Ring Indicator -->
            <div class="absolute inset-0 rounded-full border-2 border-dashed border-slate-300 pointer-events-none"></div>
        </div>
    </div>

    <!-- Camera Action Buttons (Ambil Wajah & Ulangi) -->
    <div class="flex items-center justify-center space-x-3 pt-1">
        <!-- Button: Ambil Wajah -->
        <button type="button"
            @click="{{ $onCapture }}"
            :disabled="isCapturing"
            class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 active:scale-95 text-slate-800 rounded-2xl text-xs font-bold transition duration-200 border border-slate-300/60 cursor-pointer disabled:opacity-50 focus:outline-none focus:ring-2 focus:ring-slate-400">
            <span x-show="!isCapturing">📷 Ambil Wajah</span>
            <span x-show="isCapturing" class="flex items-center space-x-1.5" style="display: none;">
                <svg class="animate-spin h-3.5 w-3.5 text-slate-700" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Memproses...</span>
            </span>
        </button>

        <!-- Button: Ulangi -->
        <button type="button"
            @click="{{ $onReset }}"
            :disabled="isCapturing || !captured"
            class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 active:scale-95 text-slate-800 rounded-2xl text-xs font-bold transition duration-200 border border-slate-300/60 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed focus:outline-none focus:ring-2 focus:ring-slate-400">
            <span>Ulangi</span>
        </button>
    </div>

</div>
