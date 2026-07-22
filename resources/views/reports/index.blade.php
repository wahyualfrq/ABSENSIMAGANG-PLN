<x-app-layout>
    <x-slot name="title">Laporan PDF - SIMAGANG PLN</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h1 class="text-xl font-bold text-white tracking-tight">Cetak & Unduh Laporan PDF</h1>
            <p class="text-xs text-slate-400 mt-1">Pilih jenis laporan dan rentang tanggal untuk mengekspor dokumen resmi berformat PDF</p>
        </div>

        <!-- Filter Form Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 max-w-2xl">
            <form method="POST" action="{{ route('reports.download') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2 uppercase tracking-wider">Pilih Jenis Laporan *</label>
                    <select name="type" required class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                        <option value="kehadiran">1. Laporan Rekapitulasi Kehadiran (On-Site & WFH)</option>
                        <option value="wfh">2. Laporan Aktivitas Work From Home (WFH)</option>
                        <option value="izin_sakit">3. Laporan Pengajuan Izin dan Sakit</option>
                        <option value="participants">4. Laporan Data Peserta Magang</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal Mulai *</label>
                        <input type="date" name="start_date" value="{{ date('Y-m-01') }}" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal Selesai *</label>
                        <input type="date" name="end_date" value="{{ date('Y-m-t') }}" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-pln-blue to-pln-cyan text-white font-bold rounded-xl shadow-lg shadow-pln-blue/20 hover:opacity-95 transition text-xs uppercase tracking-wider flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Unduh Dokumen Laporan PDF</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
