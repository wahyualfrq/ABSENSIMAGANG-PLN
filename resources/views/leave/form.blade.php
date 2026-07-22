<x-guest-layout>
    <x-slot name="title">Pengajuan Izin / Sakit - PLN UID S2JB</x-slot>

    <div class="w-full max-w-lg my-6">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6">
            <div class="text-center space-y-1">
                <span class="px-3 py-1 bg-amber-500/10 border border-amber-500/30 text-amber-400 rounded-full text-xs font-bold uppercase tracking-wider">
                    📝 Form Permohonan Izin / Sakit
                </span>
                <h2 class="text-xl font-bold text-white tracking-tight mt-2">Pengajuan Ketidakhadiran</h2>
                <p class="text-xs text-slate-400">Isi formulir ini jika Anda berhalangan hadir magang karena izin atau sakit</p>
            </div>

            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('leave.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">NIM / NPM Peserta Magang *</label>
                    <input type="text" name="nim" value="{{ old('nim') }}" required placeholder="Masukkan NIM / NPM Anda"
                        class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-600 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Jenis Pengajuan *</label>
                        <select name="request_type" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                            <option value="izin" {{ old('request_type') == 'izin' ? 'selected' : '' }}>Izin (Acara/Keperluan)</option>
                            <option value="sakit" {{ old('request_type') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal *</label>
                        <input type="date" name="request_date" value="{{ old('request_date', date('Y-m-d')) }}" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Alasan Pengajuan *</label>
                    <textarea name="reason" rows="3" required placeholder="Jelaskan alasan izin / sakit..."
                        class="w-full p-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white focus:ring-2 focus:ring-pln-blue focus:outline-none">{{ old('reason') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Lampiran Document / Surat Dokter (Opsional)</label>
                    <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 cursor-pointer">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-pln-blue to-pln-cyan text-white font-bold rounded-xl shadow-lg shadow-pln-blue/20 hover:opacity-95 transition text-xs uppercase tracking-wider">
                        Kirim Pengajuan Izin / Sakit
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
