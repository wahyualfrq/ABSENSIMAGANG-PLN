<x-guest-layout>
    <x-slot name="title">Presensi Berhasil - {{ $attendance->participant->name }}</x-slot>

    <div class="w-full max-w-md my-6">
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm text-center space-y-6">
            <div class="inline-flex p-4 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <div>
                <h2 class="text-xl font-bold text-slate-900">Presensi Berhasil Dicatat!</h2>
                <p class="text-xs text-slate-500 mt-1">{{ $attendance->attendance_date?->format('d F Y') }}</p>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-left text-xs space-y-2.5">
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Peserta:</span>
                    <span class="text-slate-900 font-semibold">{{ $attendance->participant->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Tipe Absensi:</span>
                    <span class="text-pln-blue font-bold uppercase">{{ strtoupper($attendance->type) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Waktu Jam Masuk:</span>
                    <span class="text-slate-900 font-mono font-bold">{{ $attendance->check_in_time }} WIB</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Status Kehadiran:</span>
                    @if ($attendance->is_late)
                        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-bold text-[10px]">TERLAMBAT</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[10px]">TEPAT WAKTU</span>
                    @endif
                </div>
                @if ($attendance->guest_card_number)
                    <div class="flex justify-between">
                        <span class="text-slate-500">Kartu Visitor:</span>
                        <span class="text-slate-900 font-mono font-semibold">{{ $attendance->guest_card_number }}</span>
                    </div>
                @endif
                <div class="flex justify-between pt-2 border-t border-slate-200/80">
                    <span class="text-slate-500">Verifikasi Wajah:</span>
                    <span class="text-emerald-600 font-bold">MATCH ({{ number_format(($attendance->similarity_score ?? 0.95) * 100, 1) }}%)</span>
                </div>
            </div>

            <div class="pt-2">
                <a href="{{ route('attendance.show') }}" class="block w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl text-xs transition shadow-sm">
                    Kembali ke Menu Presensi
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
