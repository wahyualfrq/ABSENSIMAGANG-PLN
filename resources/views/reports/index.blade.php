<x-app-layout title="Laporan Peserta Magang - SIMAGANG PLN">

    <div class="space-y-6 font-sans"
        x-data="{
            searchQuery: '{{ request('search', '') }}',
            startDate: '{{ request('start_date', '') }}',
            endDate: '{{ request('end_date', '') }}',
            statusFilter: '{{ request('status', 'all') }}',
            divisionFilter: '{{ request('division_id', 'all') }}',
            universityFilter: '{{ request('university_id', 'all') }}',
            
            isLoading: false,
            isExportingExcel: false,
            isExportingPdf: false,

            applyFilter() {
                this.isLoading = true;
                const params = new URLSearchParams();
                if (this.searchQuery) params.set('search', this.searchQuery);
                if (this.startDate) params.set('start_date', this.startDate);
                if (this.endDate) params.set('end_date', this.endDate);
                if (this.statusFilter && this.statusFilter !== 'all') params.set('status', this.statusFilter);
                if (this.divisionFilter && this.divisionFilter !== 'all') params.set('division_id', this.divisionFilter);
                if (this.universityFilter && this.universityFilter !== 'all') params.set('university_id', this.universityFilter);

                window.location.href = '{{ route('reports.index') }}?' + params.toString();
            },

            resetFilters() {
                this.isLoading = true;
                window.location.href = '{{ route('reports.index') }}';
            },

            exportExcel() {
                this.isExportingExcel = true;
                const params = new URLSearchParams();
                if (this.searchQuery) params.set('search', this.searchQuery);
                if (this.startDate) params.set('start_date', this.startDate);
                if (this.endDate) params.set('end_date', this.endDate);
                if (this.statusFilter && this.statusFilter !== 'all') params.set('status', this.statusFilter);
                if (this.divisionFilter && this.divisionFilter !== 'all') params.set('division_id', this.divisionFilter);
                if (this.universityFilter && this.universityFilter !== 'all') params.set('university_id', this.universityFilter);

                window.location.href = '{{ route('reports.excel') }}?' + params.toString();
                setTimeout(() => this.isExportingExcel = false, 3000);
            },

            exportPdf() {
                this.isExportingPdf = true;
                document.getElementById('pdfExportForm').submit();
                setTimeout(() => this.isExportingPdf = false, 3000);
            }
        }">

        <!-- Hidden Form for PDF Export Submission -->
        <form id="pdfExportForm" method="POST" action="{{ route('reports.download') }}" class="hidden">
            @csrf
            <input type="hidden" name="type" value="kehadiran">
            <input type="hidden" name="search" :value="searchQuery">
            <input type="hidden" name="start_date" :value="startDate">
            <input type="hidden" name="end_date" :value="endDate">
            <input type="hidden" name="status" :value="statusFilter">
            <input type="hidden" name="division_id" :value="divisionFilter">
            <input type="hidden" name="university_id" :value="universityFilter">
        </form>

        <!-- 1. HEADER TITLE & EXPORT BUTTONS (MATCHING WIREFRAME IMAGE EXACTLY) -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Laporan</h1>

            <!-- Action Buttons: Export Excel & Export PDF -->
            <div class="flex items-center space-x-3 shrink-0">
                <!-- Export Excel Button -->
                <button type="button" @click="exportExcel()" :disabled="isExportingExcel"
                    class="px-3.5 py-2 bg-slate-200 hover:bg-slate-300 border border-slate-300/90 text-slate-800 text-xs font-extrabold rounded-xl shadow-2xs transition-all flex items-center space-x-2 cursor-pointer disabled:opacity-50">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Export Excel</span>
                </button>

                <!-- Export PDF Button -->
                <button type="button" @click="exportPdf()" :disabled="isExportingPdf"
                    class="px-3.5 py-2 bg-slate-200 hover:bg-slate-300 border border-slate-300/90 text-slate-800 text-xs font-extrabold rounded-xl shadow-2xs transition-all flex items-center space-x-2 cursor-pointer disabled:opacity-50">
                    <svg class="w-4 h-4 text-rose-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Export PDF</span>
                </button>
            </div>
        </div>

        <!-- 2. SUMMARY CARDS (MATCHING WIREFRAME IMAGE EXACTLY) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <!-- Card 1: Total Peserta -->
            <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1">
                <span class="text-xs font-bold text-slate-700 block">Total Peserta</span>
                <span class="text-3xl font-extrabold text-slate-900 block leading-none">{{ $totalParticipants ?? 0 }}</span>
            </div>

            <!-- Card 2: Aktif -->
            <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1">
                <span class="text-xs font-bold text-slate-700 block">Aktif</span>
                <span class="text-3xl font-extrabold text-slate-900 block leading-none">{{ $activeParticipants ?? 0 }}</span>
            </div>

            <!-- Card 3: Selesai -->
            <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1">
                <span class="text-xs font-bold text-slate-700 block">Selesai</span>
                <span class="text-3xl font-extrabold text-slate-900 block leading-none">{{ $finishedParticipants ?? 0 }}</span>
            </div>
        </div>

        <!-- 3. FILTER CONTROL BAR CARD CONTAINER (MATCHING WIREFRAME IMAGE EXACTLY) -->
        <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-2xl p-4 sm:p-5 shadow-2xs">
            <form @submit.prevent="applyFilter()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                
                <!-- Search Input Column -->
                <div class="lg:col-span-3 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Search</label>
                    <input type="text" x-model="searchQuery" @keydown.enter.prevent="applyFilter()" placeholder="Nama, universitas, divisi, mentor..."
                        class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pln-blue transition shadow-2xs">
                </div>

                <!-- Periode (Tanggal Mulai - Selesai) Column -->
                <div class="lg:col-span-3 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Periode</label>
                    <div class="grid grid-cols-2 gap-1.5">
                        <input type="date" x-model="startDate" @change="applyFilter()" title="Tanggal Mulai"
                            class="w-full px-2.5 py-2 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition cursor-pointer shadow-2xs">
                        <input type="date" x-model="endDate" @change="applyFilter()" title="Tanggal Selesai"
                            class="w-full px-2.5 py-2 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition cursor-pointer shadow-2xs">
                    </div>
                </div>

                <!-- Status Filter Column -->
                <div class="lg:col-span-2 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Status</label>
                    <div class="relative">
                        <select x-model="statusFilter" @change="applyFilter()"
                            class="w-full py-2 pl-3 pr-8 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition shadow-2xs appearance-none cursor-pointer">
                            <option value="all">Semua status</option>
                            <option value="active">Aktif</option>
                            <option value="finished">Selesai</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Divisi Filter Column -->
                <div class="lg:col-span-2 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-700">Divisi</label>
                    <div class="relative">
                        <select x-model="divisionFilter" @change="applyFilter()"
                            class="w-full py-2 pl-3 pr-8 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition shadow-2xs appearance-none cursor-pointer">
                            <option value="all">Semua divisi</option>
                            @foreach ($divisions as $div)
                                <option value="{{ $div->id }}">{{ $div->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Universitas & Reset Button Column -->
                <div class="lg:col-span-2 flex items-center space-x-2">
                    <div class="relative flex-1 space-y-1">
                        <label class="block text-[11px] font-bold text-slate-700">Universitas</label>
                        <select x-model="universityFilter" @change="applyFilter()"
                            class="w-full py-2 pl-3 pr-8 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition shadow-2xs appearance-none cursor-pointer">
                            <option value="all">Semua universitas</option>
                            @foreach ($universities as $uni)
                                <option value="{{ $uni->id }}">{{ $uni->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-600 pt-5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Reset Button -->
                    <button type="button" @click="resetFilters()"
                        class="px-3.5 py-2 bg-white hover:bg-slate-100 border border-slate-300 text-slate-800 text-xs font-bold rounded-2xl transition cursor-pointer shrink-0 mt-5 shadow-2xs">
                        Reset
                    </button>
                </div>

            </form>
        </div>

        <!-- 4. TABEL REKAP PESERTA CARD CONTAINER (MATCHING WIREFRAME IMAGE EXACTLY) -->
        <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-3xl p-5 sm:p-6 shadow-2xs space-y-4">
            
            <!-- Table Header Card Title -->
            <div class="flex items-center space-x-2 border-b border-slate-300/60 pb-3">
                <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Tabel Rekap Peserta</h2>
            </div>

            <!-- Skeleton Loading State -->
            <div x-show="isLoading" class="space-y-3 animate-pulse">
                <div class="h-10 bg-slate-300/70 rounded-xl"></div>
                <div class="h-12 bg-slate-300/50 rounded-xl"></div>
                <div class="h-12 bg-slate-300/50 rounded-xl"></div>
                <div class="h-12 bg-slate-300/50 rounded-xl"></div>
            </div>

            <!-- Table Container (Horizontal Scroll on Mobile) -->
            <div x-show="!isLoading" class="overflow-x-auto rounded-2xl bg-white border border-slate-300/80 shadow-2xs">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-100/80 text-[11px] font-extrabold text-slate-700 uppercase tracking-wider">
                            <th class="py-3.5 px-4">NAMA</th>
                            <th class="py-3.5 px-4">UNIVERSITAS</th>
                            <th class="py-3.5 px-4">DIVISI</th>
                            <th class="py-3.5 px-4">MENTOR</th>
                            <th class="py-3.5 px-4">PERIODE</th>
                            <th class="py-3.5 px-4 text-center">HADIR</th>
                            <th class="py-3.5 px-4 text-center">IZIN</th>
                            <th class="py-3.5 px-4 text-center">SAKIT</th>
                            <th class="py-3.5 px-4 text-center">ALPA</th>
                            <th class="py-3.5 px-4 text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-semibold">
                        @forelse($participants as $p)
                            @php
                                $hadirCount = $p->attendances->whereIn('type', ['hadir', 'wfh'])->count();
                                $izinCount = $p->leaveRequests->where('request_type', 'izin')->where('status', 'approved')->count();
                                $sakitCount = $p->leaveRequests->where('request_type', 'sakit')->where('status', 'approved')->count();
                                $alpaCount = $p->attendances->where('status', 'alpa')->count();

                                $startFormatted = $p->start_date ? $p->start_date->translatedFormat('j F') : '-';
                                $endFormatted = $p->end_date ? $p->end_date->translatedFormat('j F Y') : '-';
                                $periodeDisplay = $startFormatted . ' - ' . $endFormatted;

                                $isFinished = (strtolower($p->status) === 'finished') || ($p->end_date && now()->gte($p->end_date));
                            @endphp
                            <tr class="hover:bg-slate-50/90 transition-colors">
                                <td class="py-3.5 px-4 font-extrabold text-slate-900 whitespace-nowrap">{{ $p->name }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $p->university->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $p->division->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $p->mentor_name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-medium whitespace-nowrap">{{ $periodeDisplay }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $hadirCount }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $izinCount }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $sakitCount }}</td>
                                <td class="py-3.5 px-4 text-center font-bold {{ $alpaCount > 0 ? 'text-rose-600' : 'text-slate-800' }}">{{ $alpaCount }}</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($isFinished)
                                        <span class="px-3.5 py-1 text-xs font-bold rounded-full bg-[#C3D0E8] text-[#1A365D] inline-block">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="px-3.5 py-1 text-xs font-bold rounded-full bg-[#C6F6D5] text-[#22543D] inline-block">
                                            Aktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <!-- Empty State Component -->
                            <tr>
                                <td colspan="10" class="py-14 px-4 text-center">
                                    <div class="space-y-3">
                                        <div class="w-14 h-14 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 mx-auto text-xl shadow-2xs">
                                            📄
                                        </div>
                                        <div class="space-y-1">
                                            <h3 class="text-base font-extrabold text-slate-900">Tidak ada data laporan.</h3>
                                            <p class="text-xs text-slate-500 max-w-xs mx-auto">Data laporan presensi peserta magang yang sesuai filter akan ditampilkan di sini.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. REAL DATABASE PAGINATION (10 Peserta Per Halaman) -->
        @if (isset($participants) && $participants->hasPages())
            <div class="flex items-center justify-center space-x-2 pt-4 pb-2 font-sans">
                {{-- Previous Page Button --}}
                @if ($participants->onFirstPage())
                    <span class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/60 text-slate-400 cursor-not-allowed opacity-60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </span>
                @else
                    <a href="{{ $participants->previousPageUrl() }}" class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/80 text-slate-700 hover:bg-slate-300 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($participants->getUrlRange(1, $participants->lastPage()) as $page => $url)
                    @if ($page == $participants->currentPage())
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
                @if ($participants->hasMorePages())
                    <a href="{{ $participants->nextPageUrl() }}" class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/80 text-slate-700 hover:bg-slate-300 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <span class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/60 text-slate-400 cursor-not-allowed opacity-60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                @endif
            </div>
        @endif

    </div>
</x-app-layout>
