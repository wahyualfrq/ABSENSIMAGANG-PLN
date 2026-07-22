<x-app-layout>
    <x-slot name="title">Persetujuan Izin / Sakit - SIMAGANG PLN</x-slot>

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Daftar Pengajuan Izin & Sakit</h1>
                <p class="text-xs text-slate-400 mt-1">Tinjau permohonan izin ketidakhadiran peserta magang dan lakukan verifikasi persetujuan</p>
            </div>

            <div class="flex gap-1 bg-slate-950 p-1.5 rounded-xl border border-slate-800 text-xs font-semibold">
                <a href="{{ route('leave-requests.index') }}" class="px-3 py-1.5 rounded-lg transition {{ !$status ? 'bg-pln-blue text-white shadow' : 'text-slate-400 hover:text-white' }}">Semua</a>
                <a href="{{ route('leave-requests.index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg transition {{ $status === 'pending' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-400 hover:text-white' }}">Pending</a>
                <a href="{{ route('leave-requests.index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-lg transition {{ $status === 'approved' ? 'bg-emerald-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">Disetujui</a>
                <a href="{{ route('leave-requests.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-lg transition {{ $status === 'rejected' ? 'bg-rose-600 text-white shadow' : 'text-slate-400 hover:text-white' }}">Ditolak</a>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">Peserta</th>
                            <th class="px-4 py-3">Tanggal & Jenis</th>
                            <th class="px-4 py-3">Alasan</th>
                            <th class="px-4 py-3">Lampiran</th>
                            <th class="px-4 py-3">Status</th>
                            @if(auth()->user()?->isAdmin())
                                <th class="px-4 py-3 text-right">Aksi Admin</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($leaveRequests as $lr)
                            <tr class="hover:bg-slate-800/50">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-white">{{ $lr->participant->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">{{ $lr->participant->nim ?? '-' }} | {{ $lr->participant->division->name ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-white">{{ $lr->request_date?->format('d M Y') }}</div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $lr->request_type === 'sakit' ? 'bg-rose-500/20 text-rose-400' : 'bg-sky-500/20 text-sky-400' }}">
                                        {{ $lr->request_type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 max-w-xs">
                                    <p class="truncate text-slate-300">{{ $lr->reason }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($lr->attachment_path)
                                        <a href="{{ asset('storage/' . $lr->attachment_path) }}" target="_blank" class="text-pln-cyan hover:underline font-bold">
                                            📄 Lihat Berkas
                                        </a>
                                    @else
                                        <span class="text-slate-500">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($lr->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">PENDING</span>
                                    @elseif ($lr->status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">DISETUJUI</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30">DITOLAK</span>
                                    @endif
                                </td>
                                @if(auth()->user()?->isAdmin())
                                    <td class="px-4 py-3 text-right">
                                        @if ($lr->status === 'pending')
                                            <div class="flex items-center justify-end space-x-2">
                                                <form method="POST" action="{{ route('leave-requests.process', $lr->id) }}">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-500 text-white rounded text-[11px] font-bold">Setujui</button>
                                                </form>
                                                <form method="POST" action="{{ route('leave-requests.process', $lr->id) }}">
                                                    @csrf
                                                    <input type="hidden" name="action" value="reject">
                                                    <input type="hidden" name="rejection_reason" value="Ditolak oleh Admin">
                                                    <button type="submit" class="px-2.5 py-1 bg-rose-600 hover:bg-rose-500 text-white rounded text-[11px] font-bold">Tolak</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-[10px] text-slate-500 font-mono">Diproses oleh {{ $lr->approver->name ?? 'Admin' }}</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada pengajuan izin/sakit ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $leaveRequests->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
