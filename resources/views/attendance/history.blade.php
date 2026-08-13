<x-guest-layout>
    <x-slot name="title">Riwayat Absensi - SIMAGANG PLN</x-slot>

    <div class="w-full max-w-2xl mx-auto my-4 sm:my-6 px-2" x-data="attendanceHistoryComponent()">
        
        <!-- 1. PROFILE SUMMARY CARD (Matching Wireframe) -->
        <div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-5 sm:p-7 shadow-xs flex items-center space-x-4 mb-6">
            <!-- Profile Avatar (Default Silhouette) -->
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-slate-200/90 border border-slate-300 flex items-center justify-center text-slate-400 shrink-0 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>

            <!-- Participant Metadata -->
            <div class="space-y-0.5 min-w-0">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">
                    {{ $participant->name ?? 'Nama Peserta' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 font-medium truncate">
                    {{ $participant->university->name ?? 'Asal Universitas' }}
                </p>
                <p class="text-xs sm:text-sm text-slate-500 font-medium truncate">
                    {{ $participant->division->name ?? 'Divisi Penempatan' }}
                </p>
            </div>
        </div>

        <!-- 2. STATISTIC SUMMARY CARDS GRID (Matching Wireframe) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mb-8">
            <!-- Total Hadir -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs text-left transition hover:border-slate-300">
                <p class="text-xs font-semibold text-slate-600">Total Hadir</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_hadir'] ?? 14 }}</p>
            </div>

            <!-- WFH -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs text-left transition hover:border-slate-300">
                <p class="text-xs font-semibold text-slate-600">WFH</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_wfh'] ?? 5 }}</p>
            </div>

            <!-- Izin -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs text-left transition hover:border-slate-300">
                <p class="text-xs font-semibold text-slate-600">Izin</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_izin'] ?? 2 }}</p>
            </div>

            <!-- Terlambat -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs text-left transition hover:border-slate-300">
                <p class="text-xs font-semibold text-slate-600">Terlambat</p>
                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-2">{{ $stats['total_terlambat'] ?? 1 }}</p>
            </div>
        </div>

        <!-- 3. TITLE & FILTER SECTION (Matching Wireframe) -->
        <div class="space-y-4 mb-6">
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight text-left">Riwayat Absensi</h2>

            <!-- Responsive Filter Form Bar -->
            <form method="GET" action="{{ route('attendance.history') }}" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <input type="hidden" name="nim" value="{{ request('nim', $participant->nim ?? '') }}">

                <!-- Date Start -->
                <div>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" placeholder="Dari ..."
                        class="w-full px-3.5 py-2.5 bg-slate-200/80 hover:bg-slate-200 border border-slate-300/70 rounded-2xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-900 focus:outline-none transition cursor-pointer">
                </div>

                <!-- Date End -->
                <div>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" placeholder="Sampai ..."
                        class="w-full px-3.5 py-2.5 bg-slate-200/80 hover:bg-slate-200 border border-slate-300/70 rounded-2xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-900 focus:outline-none transition cursor-pointer">
                </div>

                <!-- Status Filter Dropdown -->
                <div>
                    <select name="status" class="w-full px-3.5 py-2.5 bg-slate-200/80 hover:bg-slate-200 border border-slate-300/70 rounded-2xl text-xs font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-900 focus:outline-none transition cursor-pointer">
                        <option value="">Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="wfh" {{ request('status') == 'wfh' ? 'selected' : '' }}>WFH</option>
                        <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>

                <!-- Filter Button -->
                <div>
                    <button type="submit" class="w-full py-2.5 px-4 bg-blue-800 hover:bg-blue-900 active:scale-[0.98] text-white font-bold rounded-2xl text-xs flex items-center justify-center space-x-1.5 shadow-sm transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <span>Filter</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- 4. ATTENDANCE HISTORY LIST CARDS (Matching Wireframe 100%) -->
        <div class="space-y-4">
            @php
                // Dummy fallback items for Sprint UI/UX presentation matching Wireframe
                $dummyItems = [
                    [
                        'date' => '01 Februari 2026',
                        'time_in' => '07:55 WIB',
                        'time_out' => '17:00 WIB',
                        'type' => 'Hadir (On-Site)',
                        'card_no' => '012',
                        'badge' => 'Tepat Waktu',
                        'badge_color' => 'bg-blue-800 text-white',
                    ],
                    [
                        'date' => '31 Januari 2026',
                        'time_in' => '08:02 WIB',
                        'time_out' => '17:00 WIB',
                        'type' => 'Hadir (On-Site)',
                        'card_no' => '008',
                        'badge' => 'Terlambat',
                        'badge_color' => 'bg-amber-600 text-white',
                    ],
                    [
                        'date' => '30 Januari 2026',
                        'time_in' => '07:50 WIB',
                        'time_out' => '17:00 WIB',
                        'type' => 'WFH',
                        'card_no' => '-',
                        'badge' => 'WFH',
                        'badge_color' => 'bg-sky-700 text-white',
                    ],
                ];

                $displayList = ($attendances && $attendances->count() > 0) ? $attendances : $dummyItems;
            @endphp

            @forelse ($displayList as $item)
                @php
                    $isModel = is_object($item);
                    $dateStr = $isModel ? \Carbon\Carbon::parse($item->attendance_date)->translatedFormat('d F Y') : $item['date'];
                    $timeIn = $isModel ? ($item->check_in_time ? substr($item->check_in_time, 0, 5) . ' WIB' : '—') : $item['time_in'];
                    $timeOut = $isModel ? ($item->check_out_time ? substr($item->check_out_time, 0, 5) . ' WIB' : '—') : $item['time_out'];
                    $typeStr = $isModel ? ($item->type === 'wfh' ? 'WFH' : 'Hadir (On-Site)') : $item['type'];
                    $cardNo = $isModel ? ($item->guest_card_number ?? '-') : $item['card_no'];
                    
                    if ($isModel) {
                        $badgeText = $item->is_late ? 'Terlambat' : ($item->type === 'wfh' ? 'WFH' : 'Tepat Waktu');
                        $badgeColor = $item->is_late ? 'bg-amber-600 text-white' : ($item->type === 'wfh' ? 'bg-sky-700 text-white' : 'bg-blue-800 text-white');
                    } else {
                        $badgeText = $item['badge'];
                        $badgeColor = $item['badge_color'];
                    }
                @endphp

                <!-- Attendance History Card Container (Matching Wireframe) -->
                <div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-5 sm:p-6 shadow-xs space-y-3.5 transition hover:shadow-sm">
                    <!-- Top Row: Date & Status Badge -->
                    <div class="flex items-center justify-between">
                        <span class="font-extrabold text-slate-900 text-sm sm:text-base">{{ $dateStr }}</span>
                        <span class="px-3.5 py-1 text-xs font-extrabold rounded-full shadow-2xs {{ $badgeColor }}">
                            {{ $badgeText }}
                        </span>
                    </div>

                    <!-- Divider Line -->
                    <div class="border-b border-slate-200/70"></div>

                    <!-- Card Body Grid (2 Columns: Left & Right) -->
                    <div class="grid grid-cols-2 gap-3 text-xs sm:text-sm">
                        <!-- Left Column: Jam Masuk & Jam Keluar -->
                        <div class="space-y-1.5">
                            <div class="flex items-center space-x-1">
                                <span class="text-slate-600 font-semibold w-24">Jam Masuk</span>
                                <span class="text-slate-800 font-bold">: {{ $timeIn }}</span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <span class="text-slate-600 font-semibold w-24">Jam Keluar</span>
                                <span class="text-slate-800 font-bold">: {{ $timeOut }}</span>
                            </div>
                        </div>

                        <!-- Right Column: Status Kehadiran & No Kartu -->
                        <div class="space-y-1.5">
                            <div class="flex items-center space-x-1">
                                <span class="text-slate-600 font-semibold w-32">Status Kehadiran</span>
                                <span class="text-slate-800 font-bold">: {{ $typeStr }}</span>
                            </div>
                            <div class="flex items-center space-x-1">
                                <span class="text-slate-600 font-semibold w-32">No Kartu</span>
                                <span class="text-slate-800 font-bold">: {{ $cardNo }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- 5. EMPTY STATE COMPONENT (Matching Wireframe) -->
                <div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-8 text-center space-y-4 my-6">
                    <div class="w-16 h-16 rounded-full bg-slate-200/80 text-slate-400 mx-auto flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Belum Ada Riwayat Absensi</h3>
                        <p class="text-xs text-slate-500 font-medium mt-1">Silakan lakukan absensi terlebih dahulu.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- 6. PAGINATION CONTAINER -->
        @if ($attendances && method_exists($attendances, 'links'))
            <div class="pt-6">
                {{ $attendances->links() }}
            </div>
        @endif

    </div>

    <script>
        function attendanceHistoryComponent() {
            return {
                isLoading: false,
            }
        }
    </script>
</x-guest-layout>
