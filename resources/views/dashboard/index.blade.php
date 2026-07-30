<x-app-layout>
    <x-slot name="title">Dashboard Admin - SIMAGANG PLN</x-slot>

    <div class="space-y-6 font-sans">

        <!-- 1. STATISTIC CARDS (4 CARDS GRID MATCHING WIREFRAME) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- Card 1: Total Peserta -->
            <x-stat-card
                title="Total Peserta"
                :value="$total_participants ?? '50'">
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </x-slot>
            </x-stat-card>

            <!-- Card 2: Peserta Hadir -->
            <x-stat-card
                title="Peserta Hadir"
                :value="$today_hadir ?? '43'">
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </x-slot>
            </x-stat-card>

            <!-- Card 3: Peserta WFH -->
            <x-stat-card
                title="Peserta WFH"
                :value="$today_wfh ?? '5'">
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </x-slot>
            </x-stat-card>

            <!-- Card 4: Izin / Sakit -->
            <x-stat-card
                title="Izin / Sakit"
                :value="$today_leave ?? $pending_participants ?? '2'">
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </x-slot>
            </x-stat-card>
        </div>

        <!-- 2. MAIN SECTION: RIWAYAT ABSEN (MATCHING WIREFRAME LAYOUT & BADGES) -->
        <div class="space-y-4 pt-2">
            <!-- Section Heading Title -->
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Absen</h2>

            <!-- Table Card Container -->
            <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-7 shadow-xs space-y-6">
                <!-- Responsive Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-800 border-collapse">
                        <!-- Table Header (Sticky header ready) -->
                        <thead>
                            <tr class="border-b border-slate-200/80 text-xs font-bold text-slate-900 sticky top-0 bg-white z-10">
                                <th class="px-4 py-3.5 text-center w-16">Peserta</th>
                                <th class="px-4 py-3.5">Nama</th>
                                <th class="px-4 py-3.5">Jam</th>
                                <th class="px-4 py-3.5">Jenis Kehadiran</th>
                                <th class="px-4 py-3.5">Lokasi</th>
                                <th class="px-4 py-3.5">Divisi</th>
                                <th class="px-4 py-3.5 text-center">Status</th>
                            </tr>
                        </thead>

                        <!-- Table Body: Filtered to TODAY'S ATTENDANCE ONLY -->
                        <tbody class="divide-y divide-slate-100 font-medium text-xs sm:text-sm">
                            @php
                                $todayDate = now()->toDateString();
                                // Filter attendance records for TODAY ONLY
                                $todayAttendances = isset($recent_attendances) 
                                    ? $recent_attendances->filter(function($att) use ($todayDate) {
                                        return $att->attendance_date?->format('Y-m-d') === $todayDate || $att->created_at?->format('Y-m-d') === $todayDate;
                                    })
                                    : collect();
                            @endphp

                            @if ($todayAttendances->isNotEmpty())
                                <!-- Render Real Today's Attendance Records -->
                                @foreach ($todayAttendances as $att)
                                    <tr class="hover:bg-slate-50/80 transition-colors duration-150">
                                        <!-- Avatar Icon / Foto -->
                                        <td class="px-4 py-3 text-center">
                                            <div class="w-8 h-8 rounded-full bg-slate-200 border border-slate-300 flex items-center justify-center text-slate-700 mx-auto overflow-hidden">
                                                @if($att->participant?->faceEnrollment?->photo_path)
                                                    <img src="{{ asset('storage/' . $att->participant->faceEnrollment->photo_path) }}" alt="{{ $att->participant->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                    </svg>
                                                @endif
                                            </div>
                                        </td>

                                        <!-- Nama Peserta -->
                                        <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">
                                            {{ $att->participant->name ?? '-' }}
                                        </td>

                                        <!-- Jam -->
                                        <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                            {{ $att->check_in_time ? substr($att->check_in_time, 0, 5) : '-' }}
                                        </td>

                                        <!-- Jenis Kehadiran Badge -->
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if (strtolower($att->type) === 'hadir')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#1E3B70] rounded-full min-w-[70px]">
                                                    Hadir
                                                </span>
                                            @elseif (strtolower($att->type) === 'wfh')
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#2B4C7E] rounded-full min-w-[70px]">
                                                    WFH
                                                </span>
                                            @else
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-bold text-white bg-[#8C98A6] rounded-full min-w-[70px]">
                                                    {{ ucfirst($att->type) }}
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Lokasi -->
                                        <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                            {{ $att->participant->location->name ?? 'Default' }}
                                        </td>

                                        <!-- Divisi -->
                                        <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                            {{ $att->participant->division->name ?? 'Perencanaan' }}
                                        </td>

                                        <!-- Status Badge -->
                                        <td class="px-4 py-3 text-center whitespace-nowrap">
                                            @if ($att->is_late)
                                                <span class="inline-flex items-center justify-center px-4 py-1 text-xs font-extrabold text-white bg-[#E53E3E] rounded-full min-w-[100px]">
                                                    Terlambat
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
                                    <td colspan="7" class="px-4 py-12 text-center text-slate-400 font-medium">
                                        <div class="flex flex-col items-center justify-center space-y-2">
                                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                            <span class="text-xs sm:text-sm">Belum ada data riwayat absen untuk hari ini.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- 3. MODERN INTERACTIVE PAGINATION COMPONENT (< 1 2 3 ... >) -->
                <div class="flex items-center justify-center space-x-2 pt-2 pb-1 font-sans"
                     x-data="{
                         currentPage: 1,
                         totalPages: 10,
                         get pageNumbers() {
                             let start = Math.max(1, Math.min(this.currentPage, this.totalPages - 2));
                             return [start, start + 1, start + 2];
                         },
                         nextPage() {
                             if (this.currentPage < this.totalPages) {
                                 this.currentPage++;
                             }
                         },
                         prevPage() {
                             if (this.currentPage > 1) {
                                 this.currentPage--;
                             }
                         },
                         setPage(p) {
                             this.currentPage = p;
                         }
                     }">

                    <!-- Chevron Left (<) Previous Page Button -->
                    <button type="button"
                        @click="prevPage()"
                        :disabled="currentPage === 1"
                        :class="currentPage === 1 ? 'opacity-40 cursor-not-allowed bg-slate-200 text-slate-400' : 'bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer'"
                        class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center transition"
                        aria-label="Previous page">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <!-- Page Number Buttons (1 2 3) -->
                    <template x-for="p in pageNumbers" :key="p">
                        <button type="button"
                            @click="setPage(p)"
                            :class="currentPage === p ? 'bg-slate-300 text-slate-900 font-extrabold shadow-2xs' : 'bg-slate-200 text-slate-700 font-semibold hover:bg-slate-300'"
                            class="w-9 h-9 rounded-xl text-xs flex items-center justify-center transition cursor-pointer"
                            x-text="p">
                        </button>
                    </template>

                    <!-- Ellipsis Indicator (...) -->
                    <span class="w-9 h-9 text-slate-400 text-xs flex items-center justify-center font-bold">
                        ...
                    </span>

                    <!-- Chevron Right (>) Next Page Button -->
                    <button type="button"
                        @click="nextPage()"
                        :disabled="currentPage === totalPages"
                        :class="currentPage === totalPages ? 'opacity-40 cursor-not-allowed bg-slate-200 text-slate-400' : 'bg-slate-200 text-slate-700 hover:bg-slate-300 cursor-pointer'"
                        class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center transition"
                        aria-label="Next page">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
