<x-app-layout>
    <x-slot name="title">Dashboard Utama - SIMAGANG PLN</x-slot>

    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-900 border border-slate-800 rounded-2xl p-6 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-pln-blue/10 rounded-full blur-2xl pointer-events-none"></div>
            <div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Selamat Datang, {{ auth()->user()->name }} 👋</h1>
                <p class="text-xs text-slate-400 mt-1">Sistem Informasi Absensi Peserta Magang PT PLN (Persero) UID S2JB | Hari ini: <span class="text-pln-cyan font-semibold">{{ date('d F Y') }}</span></p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-pln-blue/10 border border-pln-blue/30 text-pln-cyan text-xs font-semibold">
                    Role: {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>
        </div>

        <!-- KPI Summary Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Total Peserta Aktif -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 font-semibold block uppercase tracking-wider">Peserta Aktif</span>
                        <span class="text-2xl font-extrabold text-white mt-1 block">{{ $active_participants }}</span>
                        <span class="text-[10px] text-slate-500 mt-1 block">Dari {{ $total_participants }} total terdaftar</span>
                    </div>
                    <div class="p-3 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 2: Presensi Hadir On-Site -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 font-semibold block uppercase tracking-wider">Hadir On-Site</span>
                        <span class="text-2xl font-extrabold text-emerald-400 mt-1 block">{{ $today_hadir }}</span>
                        <span class="text-[10px] text-slate-500 mt-1 block">Presensi di kantor hari ini</span>
                    </div>
                    <div class="p-3 bg-pln-blue/10 border border-pln-blue/20 text-pln-cyan rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m3 0h1M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 3: Presensi WFH -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 font-semibold block uppercase tracking-wider">Absen WFH</span>
                        <span class="text-2xl font-extrabold text-sky-400 mt-1 block">{{ $today_wfh }}</span>
                        <span class="text-[10px] text-slate-500 mt-1 block">Work From Home hari ini</span>
                    </div>
                    <div class="p-3 bg-sky-500/10 border border-sky-500/20 text-sky-400 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card 4: Terlambat / Pending -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 relative overflow-hidden">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 font-semibold block uppercase tracking-wider">Verifikasi Pending</span>
                        <span class="text-2xl font-extrabold text-amber-400 mt-1 block">{{ $pending_participants }}</span>
                        <span class="text-[10px] text-slate-500 mt-1 block">Menunggu verifikasi admin</span>
                    </div>
                    <div class="p-3 bg-amber-500/10 border border-amber-500/20 text-amber-400 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Table -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white tracking-tight">Presensi Terbaru</h2>
                <a href="{{ route('verifications.index') }}" class="text-xs text-pln-cyan hover:underline font-semibold">Lihat Semua Presensi &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">Peserta</th>
                            <th class="px-4 py-3">Divisi & Universitas</th>
                            <th class="px-4 py-3">Waktu Presensi</th>
                            <th class="px-4 py-3">Metode</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($recent_attendances as $att)
                            <tr class="hover:bg-slate-800/50">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-white">{{ $att->participant->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400 font-mono">NIM: {{ $att->participant->nim ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-pln-cyan">{{ $att->participant->division->name ?? '-' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $att->participant->university->name ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-mono font-bold text-white">{{ $att->check_in_time }} WIB</div>
                                    <div class="text-[10px] text-slate-400">{{ $att->attendance_date?->format('d M Y') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $att->type === 'wfh' ? 'bg-sky-500/20 text-sky-400' : 'bg-emerald-500/20 text-emerald-400' }}">
                                        {{ $att->type }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($att->is_late)
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400">Terlambat</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-400">Tepat Waktu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data presensi hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
