<x-app-layout title="Dashboard Admin - SIMAGANG PLN">

    <!-- Dashboard Container with State for Skeleton Loading & Interactions -->
    <div class="space-y-6 font-sans" x-data="{ isLoading: false }">

        <!-- Active Filter/Search Notice if Search parameter exists -->
        @if(!empty($search))
            <div class="bg-slate-200/90 border border-slate-300 rounded-2xl px-4 py-3 flex items-center justify-between text-xs font-bold text-slate-800 shadow-2xs">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>Hasil pencarian untuk: "<span class="text-pln-blue font-extrabold">{{ $search }}</span>"</span>
                </div>
                <a href="{{ route('dashboard') }}" class="text-rose-600 hover:underline text-[11px] font-extrabold flex items-center space-x-1">
                    <span>Hapus Filter</span>
                    <span>✕</span>
                </a>
            </div>
        @endif

        <!-- 1. SUMMARY STATISTIC CARDS (4 CARDS GRID MATCHING WIREFRAME EXACTLY) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Card 1: Total Peserta -->
            <div class="bg-[#CDD1D6] rounded-2xl p-5 flex items-center justify-between shadow-2xs border border-slate-300/40 hover:shadow-xs transition duration-200">
                <div class="space-y-1">
                    <p class="text-xs font-bold text-slate-600">Total Peserta</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $total_participants ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-[#B0B5BB] text-slate-800 flex items-center justify-center font-bold shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Card 2: Peserta Hadir -->
            <div class="bg-[#CDD1D6] rounded-2xl p-5 flex items-center justify-between shadow-2xs border border-slate-300/40 hover:shadow-xs transition duration-200">
                <div class="space-y-1">
                    <p class="text-xs font-bold text-slate-600">Peserta Hadir</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $today_hadir ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-[#B0B5BB] text-slate-800 flex items-center justify-center font-bold shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Card 3: Peserta WFH -->
            <div class="bg-[#CDD1D6] rounded-2xl p-5 flex items-center justify-between shadow-2xs border border-slate-300/40 hover:shadow-xs transition duration-200">
                <div class="space-y-1">
                    <p class="text-xs font-bold text-slate-600">Peserta WFH</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $today_wfh ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-[#B0B5BB] text-slate-800 flex items-center justify-center font-bold shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            </div>

            <!-- Card 4: Izin / Sakit -->
            <div class="bg-[#CDD1D6] rounded-2xl p-5 flex items-center justify-between shadow-2xs border border-slate-300/40 hover:shadow-xs transition duration-200">
                <div class="space-y-1">
                    <p class="text-xs font-bold text-slate-600">Izin / Sakit</p>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $today_leave ?? 0 }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-[#B0B5BB] text-slate-800 flex items-center justify-center font-bold shrink-0 shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- 2. MIDDLE MONITORING SECTION: 2 PANELS GRID (MATCHING WIREFRAME MIDDLE ROW) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

            <!-- Panel Left: Peserta yang belum Absen -->
            <div class="bg-[#CDD1D6] border border-slate-300/60 rounded-3xl p-5 space-y-4 shadow-2xs flex flex-col justify-between">
                <!-- Panel Title Header -->
                <div class="flex items-center space-x-2 text-[#744210] font-extrabold text-sm px-1">
                    <span>🕒</span>
                    <span class="text-slate-800">Peserta yang belum Absen</span>
                </div>

                <!-- Table Content Container (Internal Scroll Container for Usability) -->
                <div class="bg-transparent overflow-x-auto max-h-64 overflow-y-auto flex-1 flex flex-col justify-start">
                    @if(isset($unabsent_participants) && $unabsent_participants->isNotEmpty())
                        <table class="w-full text-left text-xs font-semibold border-collapse">
                            <thead>
                                <tr class="text-slate-700 border-b border-slate-400/50 pb-2">
                                    <th class="py-2.5 px-2">Peserta</th>
                                    <th class="py-2.5 px-2">Divisi</th>
                                    <th class="py-2.5 px-2 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-400/30">
                                @foreach($unabsent_participants as $unp)
                                    <tr class="hover:bg-slate-300/40 transition">
                                        <!-- Participant Avatar + Name -->
                                        <td class="py-2.5 px-2 flex items-center space-x-2.5 font-bold text-slate-900">
                                            <div class="w-7 h-7 rounded-full bg-slate-300 border border-slate-400 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden">
                                                @if($unp->faceEnrollment?->photo_path)
                                                    <img src="{{ asset('storage/' . $unp->faceEnrollment->photo_path) }}" alt="{{ $unp->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                    </svg>
                                                @endif
                                            </div>
                                            <span class="truncate max-w-[140px]">{{ $unp->name }}</span>
                                        </td>
                                        <!-- Division -->
                                        <td class="py-2.5 px-2 text-slate-700 font-semibold">
                                            {{ $unp->division->name ?? '-' }}
                                        </td>
                                        <!-- Status Badge (Belum Absen) -->
                                        <td class="py-2.5 px-2 text-right">
                                            <span class="inline-flex items-center px-3 py-0.5 text-[11px] font-bold rounded-full bg-[#FEFCBF] text-[#744210]">
                                                Belum Absen
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <!-- Empty State: Semua Peserta Sudah Absen -->
                        <div class="py-8 text-center text-slate-600 space-y-2 my-auto">
                            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto shadow-xs">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="text-xs sm:text-sm font-bold text-slate-800">Semua peserta sudah melakukan absensi hari ini.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Panel Right: Aktivitas Absensi Hari Ini -->
            <div class="bg-[#CDD1D6] border border-slate-300/60 rounded-3xl p-5 space-y-4 shadow-2xs">
                <!-- Panel Title Header -->
                <div class="flex items-center space-x-2 text-slate-800 font-extrabold text-sm px-1">
                    <span class="text-emerald-700">📈</span>
                    <span>Aktivitas Absensi Hari Ini</span>
                </div>

                <!-- 4 Metrics White Grid Box (Matching Wireframe Image Exactly) -->
                <div class="bg-white rounded-2xl p-5 shadow-xs border border-slate-200/80 grid grid-cols-2 gap-5">
                    <!-- Metric 1: Check in terawal -->
                    <div class="flex items-start justify-between pr-2">
                        <div class="space-y-1">
                            <p class="text-[11px] font-bold text-slate-500">Check in terawal</p>
                            <h4 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                {{ $earliest_checkin ? date('H.i', strtotime($earliest_checkin->check_in_time)) : '-' }}
                            </h4>
                            <p class="text-[11px] font-semibold text-slate-500 truncate max-w-[110px]">
                                {{ $earliest_checkin->participant->name ?? '-' }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Metric 2: Check in terakhir -->
                    <div class="flex items-start justify-between pl-4">
                        <div class="space-y-1">
                            <p class="text-[11px] font-bold text-slate-500">Check in terakhir</p>
                            <h4 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                {{ $latest_checkin ? date('H.i', strtotime($latest_checkin->check_in_time)) : '-' }}
                            </h4>
                            <p class="text-[11px] font-semibold text-slate-500 truncate max-w-[110px]">
                                {{ $latest_checkin->participant->name ?? '-' }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Metric 3: Rata - rata checkin -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100 pr-2">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-slate-500">Rata - rata checkin</p>
                                <h4 class="text-xl font-black text-slate-900 tracking-tight">{{ $avg_checkin_time ?? '-' }}</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Metric 4: Tingkat kehadiran -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100 pl-4">
                        <div>
                            <p class="text-[11px] font-bold text-slate-500">Tingkat kehadiran</p>
                            <h4 class="text-xl font-black text-slate-900 tracking-tight">{{ $attendance_rate ?? '0%' }}</h4>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- 3. BOTTOM SECTION: RIWAYAT ABSEN HARI INI (DATABASE DYNAMIC & REAL PAGINATION) -->
        <div class="space-y-4 pt-2">
            <!-- Section Heading Title -->
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Absen</h2>

            <!-- Table Card Container -->
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-7 shadow-xs space-y-6">
                <!-- Responsive Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-800 border-collapse">
                        <!-- Table Header -->
                        <thead>
                            <tr class="border-b border-slate-200/80 text-xs font-extrabold text-slate-900 bg-white">
                                <th class="px-4 py-3.5 w-64">Peserta</th>
                                <th class="px-4 py-3.5 w-28">Jam</th>
                                <th class="px-4 py-3.5 w-40">Jenis Kehadiran</th>
                                <th class="px-4 py-3.5 w-44">Divisi</th>
                                <th class="px-4 py-3.5 text-right w-36">Status</th>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody class="divide-y divide-slate-100 font-medium text-xs sm:text-sm">
                            @if (isset($recent_attendances) && $recent_attendances->count() > 0)
                                @foreach ($recent_attendances as $att)
                                    <tr class="hover:bg-slate-50/80 transition-colors duration-150">
                                        <!-- Avatar Icon + Nama Peserta -->
                                        <td class="px-4 py-3.5 font-bold text-slate-900 whitespace-nowrap">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden">
                                                    @if($att->participant?->faceEnrollment?->photo_path)
                                                        <img src="{{ asset('storage/' . $att->participant->faceEnrollment->photo_path) }}" alt="{{ $att->participant->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <span class="truncate max-w-[180px]">{{ $att->participant->name ?? '-' }}</span>
                                            </div>
                                        </td>

                                        <!-- Jam -->
                                        <td class="px-4 py-3.5 text-slate-700 font-semibold whitespace-nowrap font-mono">
                                            {{ $att->check_in_time ? date('H.i', strtotime($att->check_in_time)) : '-' }}
                                        </td>

                                        <!-- Jenis Kehadiran Badge (Hadir, WFH, Izin, Sakit, Pulang) -->
                                        <td class="px-4 py-3.5 whitespace-nowrap">
                                            @php
                                                $type = strtolower($att->type);
                                            @endphp
                                            @if ($type === 'hadir')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#1E3B70] rounded-full min-w-[75px]">
                                                    Hadir
                                                </span>
                                            @elseif ($type === 'wfh')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#2B4C7E] rounded-full min-w-[75px]">
                                                    WFH
                                                </span>
                                            @elseif ($type === 'pulang')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#00A2E9] rounded-full min-w-[75px]">
                                                    Pulang
                                                </span>
                                            @elseif ($type === 'sakit')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#F43F5E] rounded-full min-w-[75px]">
                                                    Sakit
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#94A3B8] rounded-full min-w-[75px]">
                                                    Izin
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Divisi -->
                                        <td class="px-4 py-3.5 text-slate-700 font-semibold whitespace-nowrap">
                                            {{ $att->participant->division->name ?? '-' }}
                                        </td>

                                        <!-- Status Badge (Tepat Waktu, Terlambat, Pending, Disetujui, Ditolak) -->
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                            @if ($att->is_late)
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-extrabold text-white bg-[#E53E3E] rounded-full min-w-[100px]">
                                                    Terlambat
                                                </span>
                                            @elseif ($att->verification_status === 'pending')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-extrabold text-slate-900 bg-[#ECC94B] rounded-full min-w-[100px]">
                                                    Pending
                                                </span>
                                            @elseif ($att->verification_status === 'rejected')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-extrabold text-white bg-[#E53E3E] rounded-full min-w-[100px]">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-extrabold text-white bg-[#38A169] rounded-full min-w-[100px]">
                                                    Tepat waktu
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- Clean Empty State when no attendance records exist for today -->
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center text-slate-400 font-medium">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 00-2 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                            <span class="text-xs sm:text-sm font-semibold text-slate-600">Belum ada data absensi hari ini.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- 4. REAL DATABASE PAGINATION CONTROLS MATCHING UI WIREFRAME -->
                @if (isset($recent_attendances) && $recent_attendances->hasPages())
                    <div class="flex items-center justify-end space-x-2 pt-2 pb-1 font-sans">
                        {{-- Previous Page Button --}}
                        @if ($recent_attendances->onFirstPage())
                            <span class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-100 text-slate-400 cursor-not-allowed opacity-60" aria-disabled="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </span>
                        @else
                            <a href="{{ $recent_attendances->previousPageUrl() }}" class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/80 text-slate-700 hover:bg-slate-300 transition" aria-label="Previous page">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </a>
                        @endif

                        {{-- Dynamic Page Numbers --}}
                        @foreach ($recent_attendances->getUrlRange(1, $recent_attendances->lastPage()) as $page => $url)
                            @if ($page == $recent_attendances->currentPage())
                                <span class="w-9 h-9 rounded-xl text-xs flex items-center justify-center bg-slate-300 text-slate-900 font-extrabold shadow-2xs">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="w-9 h-9 rounded-xl text-xs flex items-center justify-center bg-slate-200/80 text-slate-700 font-semibold hover:bg-slate-300 transition">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Next Page Button --}}
                        @if ($recent_attendances->hasMorePages())
                            <a href="{{ $recent_attendances->nextPageUrl() }}" class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/80 text-slate-700 hover:bg-slate-300 transition" aria-label="Next page">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        @else
                            <span class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-100 text-slate-400 cursor-not-allowed opacity-60" aria-disabled="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>
