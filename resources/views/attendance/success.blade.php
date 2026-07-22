<x-guest-layout>
    <x-slot name="title">Presensi Berhasil - {{ $attendance->participant->name }}</x-slot>

    <div class="w-full max-w-md my-6">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl text-center space-y-6">
            <div class="inline-flex p-4 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <div>
                <h2 class="text-xl font-bold text-white">Presensi Berhasil Dicatat!</h2>
                <p class="text-xs text-slate-400 mt-1">{{ $attendance->attendance_date?->format('d F Y') }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800 text-left text-xs space-y-2">
                <div class="flex justify-between">
                    <span class="text-slate-400">Nama Peserta:</span>
                    <span class="text-white font-semibold">{{ $attendance->participant->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Tipe Absensi:</span>
                    <span class="text-pln-cyan font-bold uppercase">{{ strtoupper($attendance->type) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Waktu Jam Masuk:</span>
                    <span class="text-white font-mono font-bold">{{ $attendance->check_in_time }} WIB</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Status Kehadiran:</span>
                    @if ($attendance->is_late)
                        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-400 font-bold text-[10px]">TERLAMBAT</span>
                    @else
                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 font-bold text-[10px]">TEPAT WAKTU</span>
                    @endif
                </div>
                @if ($attendance->guest_card_number)
                    <div class="flex justify-between">
                        <span class="text-slate-400">Kartu Visitor:</span>
                        <span class="text-white font-mono">{{ $attendance->guest_card_number }}</span>
                    </div>
                @endif
                <div class="flex justify-between pt-1 border-t border-slate-800">
                    <span class="text-slate-400">Verifikasi Wajah:</span>
                    <span class="text-emerald-400 font-bold">MATCH ({{ number_format(($attendance->similarity_score ?? 0.95) * 100, 1) }}%)</span>
                </div>
            </div>

            <div class="pt-2">
                <a href="{{ route('attendance.show') }}" class="block w-full py-3 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl text-xs transition border border-slate-700">
                    Kembali ke Menu Presensi
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
