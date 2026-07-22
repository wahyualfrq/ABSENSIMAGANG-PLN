<x-guest-layout>
    <x-slot name="title">Status Pendaftaran - {{ $participant->name }}</x-slot>

    <div class="w-full max-w-lg">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl text-center space-y-6">
            <div class="inline-flex p-4 rounded-full bg-slate-800/80 border border-slate-700 text-pln-cyan">
                @if ($participant->status === 'pending')
                    <svg class="w-10 h-10 animate-spin text-amber-400" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                @elseif ($participant->status === 'active')
                    <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @else
                    <svg class="w-10 h-10 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @endif
            </div>

            <div>
                <h2 class="text-xl font-bold text-white">{{ $participant->name }}</h2>
                <p class="text-xs text-slate-400 font-mono mt-1">NIM: {{ $participant->nim }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800 text-left text-xs space-y-2">
                <div class="flex justify-between">
                    <span class="text-slate-400">Universitas:</span>
                    <span class="text-white font-semibold">{{ $participant->university->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Divisi:</span>
                    <span class="text-white font-semibold">{{ $participant->division->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Status Akun:</span>
                    @if ($participant->status === 'pending')
                        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 font-bold uppercase text-[10px]">Menunggu Verifikasi Admin</span>
                    @elseif ($participant->status === 'active')
                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 font-bold uppercase text-[10px]">Aktif</span>
                    @else
                        <span class="px-2 py-0.5 rounded bg-rose-500/20 text-rose-400 font-bold uppercase text-[10px]">Ditolak</span>
                    @endif
                </div>
                @if ($participant->status === 'rejected' && $participant->rejection_reason)
                    <div class="pt-2 border-t border-slate-800 text-rose-400">
                        <span class="font-bold">Alasan Penolakan:</span>
                        <p class="mt-1">{{ $participant->rejection_reason }}</p>
                    </div>
                @endif
            </div>

            @if ($participant->status === 'active')
                <div class="pt-2">
                    <a href="{{ route('attendance.show') }}" class="block w-full py-3 bg-pln-blue text-white font-bold rounded-xl text-xs hover:opacity-95 shadow-lg shadow-pln-blue/20">
                        Masuk ke Halaman Absensi &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-guest-layout>
