@props([
    'title' => '',
    'value' => '0',
])

<div class="bg-[#D4D8DD]/90 border border-slate-300/70 rounded-2xl p-5 shadow-2xs transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xs font-sans">
    <div class="flex items-start justify-between">
        <span class="text-xs font-semibold text-slate-600 block">{{ $title }}</span>
        <div class="w-9 h-9 rounded-xl bg-slate-300/80 border border-slate-400/40 flex items-center justify-center text-slate-700 shrink-0">
            {{ $icon ?? '' }}
        </div>
    </div>
    <div class="mt-2">
        <span class="text-3xl font-extrabold text-slate-900 tracking-tight block">{{ $value }}</span>
    </div>
</div>
