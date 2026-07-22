<x-guest-layout>
    <x-slot name="title">Portal Absensi Peserta Magang - PLN UID S2JB</x-slot>

    <div class="w-full max-w-md my-6" x-data="{ nim: '', type: 'hadir' }">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6">
            <div class="text-center space-y-2">
                <div class="inline-flex p-3 rounded-2xl bg-pln-blue/10 border border-pln-blue/30 text-pln-cyan">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-extrabold text-white">Absensi Peserta Magang</h2>
                <p class="text-xs text-slate-400">Masukkan NIM / NPM Anda untuk melanjutkan proses absensi harian</p>
            </div>

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs flex items-center space-x-2">
                    <span>⚠️ {{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">NIM / NPM Peserta Magang</label>
                    <input type="text" x-model="nim" placeholder="Masukkan NIM / NPM Anda"
                        class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-600 text-sm focus:ring-2 focus:ring-pln-blue focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pilih Jenis Absensi</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="type = 'hadir'" :class="type === 'hadir' ? 'bg-pln-blue text-white border-pln-cyan shadow-lg shadow-pln-blue/20' : 'bg-slate-950 text-slate-400 border-slate-800 hover:text-white'"
                            class="p-3 border rounded-xl font-bold text-xs flex flex-col items-center justify-center space-y-1 transition">
                            <span class="text-base">🏢</span>
                            <span>Hadir Kantor</span>
                        </button>
                        <button type="button" @click="type = 'wfh'" :class="type === 'wfh' ? 'bg-pln-blue text-white border-pln-cyan shadow-lg shadow-pln-blue/20' : 'bg-slate-950 text-slate-400 border-slate-800 hover:text-white'"
                            class="p-3 border rounded-xl font-bold text-xs flex flex-col items-center justify-center space-y-1 transition">
                            <span class="text-base">🏠</span>
                            <span>Work From Home</span>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <a :href="type === 'hadir' ? '{{ route('attendance.hadir') }}?nim=' + nim : '{{ route('attendance.wfh') }}?nim=' + nim"
                        :class="!nim ? 'pointer-events-none opacity-50' : ''"
                        class="block w-full text-center py-3.5 px-4 bg-gradient-to-r from-pln-blue to-pln-cyan text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg hover:opacity-95 transition">
                        Lanjut ke Presensi &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
