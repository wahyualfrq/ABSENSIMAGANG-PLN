@props([
    'title' => '',
    'description' => '',
    'href' => '#',
    'click' => null,
])

<a @if($click) @click="{{ $click }}" @else href="{{ $href }}" @endif
   class="block bg-slate-100/90 hover:bg-slate-200/90 active:scale-[0.99] border border-slate-200/80 rounded-3xl p-6 sm:p-7 shadow-xs hover:shadow transition-all duration-200 group focus:outline-none focus:ring-2 focus:ring-pln-blue focus:ring-offset-2 cursor-pointer text-left">
    
    <div class="space-y-4">
        <!-- Icon Container -->
        <div class="w-12 h-12 sm:w-14 sm:h-14 bg-white border border-slate-200/80 rounded-2xl flex items-center justify-center text-slate-900 shadow-xs group-hover:scale-105 transition-transform duration-200">
            {{ $icon }}
        </div>

        <!-- Title & Description -->
        <div class="space-y-1">
            <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                {{ $title }}
            </h3>
            <p class="text-xs sm:text-sm text-slate-600 font-medium leading-relaxed">
                {{ $description }}
            </p>
        </div>

        <!-- Action Link Text ("Pilih →") -->
        <div class="pt-1 flex items-center space-x-1.5 font-bold text-xs sm:text-sm text-slate-900 group-hover:text-pln-blue transition-colors">
            <span>Pilih</span>
            <svg class="w-4 h-4 text-slate-900 group-hover:text-pln-blue group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </div>
    </div>
</a>
