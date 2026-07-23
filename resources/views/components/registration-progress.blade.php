@props(['currentStep' => 1])

<div class="w-full max-w-xs sm:max-w-sm mx-auto my-6 px-2">
    <div class="flex items-center justify-between relative">
        <!-- Background Progress Bar -->
        <div class="absolute top-4 left-6 right-6 h-0.5 bg-slate-200 -z-0">
            <!-- Active Progress Fill -->
            <div class="h-full bg-pln-blue transition-all duration-500 ease-in-out"
                 style="width: {{ $currentStep == 1 ? '0%' : ($currentStep == 2 ? '50%' : '100%') }}"></div>
        </div>

        <!-- Step 1: Registration -->
        <div class="flex flex-col items-center relative z-10">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm transition-all duration-300 {{ $currentStep >= 1 ? 'bg-pln-blue text-white shadow-md shadow-pln-blue/20 ring-4 ring-slate-50' : 'bg-slate-200 text-slate-500' }}">
                @if($currentStep > 1)
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    1
                @endif
            </div>
            <span class="text-[11px] sm:text-xs font-semibold mt-2 tracking-tight {{ $currentStep == 1 ? 'text-slate-900 font-bold' : ($currentStep > 1 ? 'text-pln-blue font-semibold' : 'text-slate-400') }}">
                Registration
            </span>
        </div>

        <!-- Step 2: Face Enrollment -->
        <div class="flex flex-col items-center relative z-10">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm transition-all duration-300 {{ $currentStep >= 2 ? 'bg-pln-blue text-white shadow-md shadow-pln-blue/20 ring-4 ring-slate-50' : 'bg-slate-200 text-slate-500' }}">
                @if($currentStep > 2)
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    2
                @endif
            </div>
            <span class="text-[11px] sm:text-xs font-semibold mt-2 tracking-tight {{ $currentStep == 2 ? 'text-slate-900 font-bold' : ($currentStep > 2 ? 'text-pln-blue font-semibold' : 'text-slate-400') }}">
                Face Enrollment
            </span>
        </div>

        <!-- Step 3: Verified -->
        <div class="flex flex-col items-center relative z-10">
            <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm transition-all duration-300 {{ $currentStep >= 3 ? 'bg-pln-blue text-white shadow-md shadow-pln-blue/20 ring-4 ring-slate-50' : 'bg-slate-200 text-slate-500' }}">
                @if($currentStep >= 3)
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    3
                @endif
            </div>
            <span class="text-[11px] sm:text-xs font-semibold mt-2 tracking-tight {{ $currentStep >= 3 ? 'text-slate-900 font-bold' : 'text-slate-400' }}">
                Verified
            </span>
        </div>
    </div>
</div>
