<x-app-layout>
    <x-slot name="title">Daftar Verifikasi Peserta - SIMAGANG PLN</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Verifikasi & Data Peserta Magang</h1>
                <p class="text-xs text-slate-400 mt-1">Tinjau biodata dan foto registrasi pendaftaran peserta magang sebelum mengaktifkan akun</p>
            </div>

            <!-- Filter Status -->
            <div class="flex gap-1 bg-slate-950 p-1.5 rounded-xl border border-slate-800 text-xs font-semibold">
                <a href="{{ route('verifications.index') }}" class="px-3 py-1.5 rounded-lg transition {{ !$status ? 'bg-pln-blue text-white shadow' : 'text-slate-400 hover:text-white' }}">Semua</a>
                <a href="{{ route('verifications.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg transition {{ $status === 'pending' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-400 hover:text-white' }}">Pending</a>
                <a href="{{ route('verifications.index', ['status' => 'active']) }}" class="px-3 py-1.5 rounded-lg transition {{ $status === 'active' ? 'bg-emerald-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">Aktif</a>
                <a href="{{ route('verifications.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-lg transition {{ $status === 'rejected' ? 'bg-rose-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">Ditolak</a>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">Peserta</th>
                            <th class="px-4 py-3">Universitas & Prodi</th>
                            <th class="px-4 py-3">Divisi & Lokasi</th>
                            <th class="px-4 py-3">Face Enrollment</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($participants as $p)
                            <tr class="hover:bg-slate-800/50">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-white">{{ $p->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">NIM: {{ $p->nim }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-200">{{ $p->university->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $p->study_program }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-pln-cyan">{{ $p->division->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $p->location->name ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($p->faceEnrollment)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-400">Sudah Upload</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-500/20 text-rose-400">Belum Upload</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($p->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">PENDING</span>
                                    @elseif ($p->status === 'active')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">AKTIF</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30">DITOLAK</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('verifications.show', $p->id) }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded-lg text-[11px] font-semibold transition border border-slate-700">
                                        Detail & Verifikasi &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data peserta ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $participants->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
