<x-app-layout title="Laporan - SIMAGANG PLN" :hideTopbar="false">

    <!-- Alpine.js Report State Management -->
    <div class="space-y-6 font-sans pt-2"
        x-data="{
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
            <input type="hidden" name="start_date" :value="startDate">
            <input type="hidden" name="end_date" :value="endDate">
        </form>

        <!-- 1. HEADER TITLE & EXPORT BUTTONS -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <!-- Mobile Sidebar Toggle Button -->
                <button type="button" @click="sidebarOpen = true"
                    class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:text-slate-900 focus:outline-none cursor-pointer shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Laporan</h1>
            </div>

            <!-- Export Buttons Container -->
            <div class="flex items-center space-x-3 w-full sm:w-auto">
                <!-- Export Excel Button -->
                <button type="button" @click="exportExcel()" :disabled="isExportingExcel"
                    class="flex-1 sm:flex-initial px-4 py-2.5 bg-white border border-slate-300/90 text-slate-800 text-xs font-extrabold rounded-2xl shadow-2xs hover:bg-slate-50 hover:border-slate-400 transition-all flex items-center justify-center space-x-2 cursor-pointer disabled:opacity-50">
                    <template x-if="!isExportingExcel">
                        <div class="flex items-center space-x-2">
                            <span class="w-5 h-5 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-[10px]">📊</span>
                            <span>Export Excel</span>
                        </div>
                    </template>
                    <template x-if="isExportingExcel">
                        <div class="flex items-center space-x-2">
                            <svg class="animate-spin w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses...</span>
                        </div>
                    </template>
                </button>

                <!-- Export PDF Button -->
                <button type="button" @click="exportPdf()" :disabled="isExportingPdf"
                    class="flex-1 sm:flex-initial px-4 py-2.5 bg-white border border-slate-300/90 text-slate-800 text-xs font-extrabold rounded-2xl shadow-2xs hover:bg-slate-50 hover:border-slate-400 transition-all flex items-center justify-center space-x-2 cursor-pointer disabled:opacity-50">
                    <template x-if="!isExportingPdf">
                        <div class="flex items-center space-x-2">
                            <span class="w-5 h-5 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-[10px]">📄</span>
                            <span>Export PDF</span>
                        </div>
                    </template>
                    <template x-if="isExportingPdf">
                        <div class="flex items-center space-x-2">
                            <svg class="animate-spin w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses...</span>
                        </div>
                    </template>
                </button>
            </div>
        </div>

        <!-- 2. STATISTIC CARDS (Real Database Metrics) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Card 1: Total Peserta -->
            <div class="bg-[#D9DDE2]/90 border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1">
                <span class="text-xs font-bold text-slate-600 block">Total Peserta</span>
                <span class="text-3xl font-extrabold text-slate-900 block">{{ $totalParticipants ?? 0 }}</span>
            </div>

            <!-- Card 2: Peserta Aktif -->
            <div class="bg-[#D9DDE2]/90 border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1">
                <span class="text-xs font-bold text-slate-600 block">Aktif</span>
                <span class="text-3xl font-extrabold text-slate-900 block">{{ $activeParticipants ?? 0 }}</span>
            </div>

            <!-- Card 3: Peserta Selesai -->
            <div class="bg-[#D9DDE2]/90 border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1">
                <span class="text-xs font-bold text-slate-600 block">Selesai</span>
                <span class="text-3xl font-extrabold text-slate-900 block">{{ $finishedParticipants ?? 0 }}</span>
            </div>
        </div>

        <!-- 3. FILTER BAR CONTAINER (Periode, Status, Divisi, Universitas, Reset) -->
        <div class="bg-[#D9DDE2]/90 border border-slate-300/80 rounded-2xl p-4 shadow-2xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                
                <!-- Filter Periode (Tanggal Mulai - Selesai) -->
                <div class="sm:col-span-2 space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Periode</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" x-model="startDate" @change="applyFilter()"
                            class="w-full px-3 py-2 bg-white border border-slate-300/90 rounded-2xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition cursor-pointer shadow-2xs">
                        <input type="date" x-model="endDate" @change="applyFilter()"
                            class="w-full px-3 py-2 bg-white border border-slate-300/90 rounded-2xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition cursor-pointer shadow-2xs">
                    </div>
                </div>

                <!-- Filter Status -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Status</label>
                    <div class="relative">
                        <select x-model="statusFilter" @change="applyFilter()"
                            class="w-full py-2 pl-3 pr-8 bg-white border border-slate-300/90 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition shadow-2xs appearance-none cursor-pointer">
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

                <!-- Filter Divisi -->
                <div class="space-y-1">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Divisi</label>
                    <div class="relative">
                        <select x-model="divisionFilter" @change="applyFilter()"
                            class="w-full py-2 pl-3 pr-8 bg-white border border-slate-300/90 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition shadow-2xs appearance-none cursor-pointer">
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

                <!-- Filter Universitas & Reset Button -->
                <div class="flex items-center space-x-2">
                    <div class="relative flex-1">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Universitas</label>
                        <select x-model="universityFilter" @change="applyFilter()"
                            class="w-full py-2 pl-3 pr-8 bg-white border border-slate-300/90 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue transition shadow-2xs appearance-none cursor-pointer">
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
                        class="px-3.5 py-2 bg-white hover:bg-slate-100 border border-slate-300/90 text-slate-800 text-xs font-bold rounded-2xl transition cursor-pointer shrink-0 mt-5 shadow-2xs">
                        Reset
                    </button>
                </div>

            </div>
        </div>

        <!-- 4. TABEL REKAP PESERTA CARD CONTAINER -->
        <div class="bg-[#D9DDE2]/90 border border-slate-300/80 rounded-3xl p-5 sm:p-6 shadow-2xs space-y-4">
            <div class="flex items-center space-x-2">
                <span class="text-base">📄</span>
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
            <div x-show="!isLoading" class="overflow-x-auto rounded-2xl bg-white border border-slate-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-extrabold text-slate-700 uppercase tracking-wider">
                            <th class="py-3.5 px-4">Nama</th>
                            <th class="py-3.5 px-4">Universitas</th>
                            <th class="py-3.5 px-4">Divisi</th>
                            <th class="py-3.5 px-4">Mentor</th>
                            <th class="py-3.5 px-4">Periode</th>
                            <th class="py-3.5 px-4 text-center">Hadir</th>
                            <th class="py-3.5 px-4 text-center">Izin</th>
                            <th class="py-3.5 px-4 text-center">Sakit</th>
                            <th class="py-3.5 px-4 text-center">Alpa</th>
                            <th class="py-3.5 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($participants as $p)
                            @php
                                $hadirCount = $p->attendances->whereIn('type', ['hadir', 'wfh'])->count();
                                $izinCount = $p->leaveRequests->where('request_type', 'izin')->where('status', 'approved')->count();
                                $sakitCount = $p->leaveRequests->where('request_type', 'sakit')->where('status', 'approved')->count();
                                $alpaCount = $p->attendances->where('status', 'alpa')->count();

                                $startFormatted = $p->start_date ? $p->start_date->translatedFormat('j F') : '-';
                                $endFormatted = $p->end_date ? $p->end_date->translatedFormat('j F Y') : '-';
                                $periodeDisplay = $startFormatted . ' - ' . $endFormatted;
                                
                                $statusBadgeClass = ($p->computed_status === 'finished')
                                    ? 'bg-[#E2E8F0] text-[#2D3748]'
                                    : 'bg-[#C6F6D5] text-[#276749]';
                                $statusLabel = $p->computed_status_label;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">{{ $p->name }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $p->university->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $p->division->name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">{{ $p->mentor_name ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-slate-600 font-medium whitespace-nowrap">{{ $periodeDisplay }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $hadirCount }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $izinCount }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">{{ $sakitCount }}</td>
                                <td class="py-3.5 px-4 text-center font-bold {{ $alpaCount > 0 ? 'text-rose-600' : 'text-slate-800' }}">{{ $alpaCount }}</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <span class="px-3 py-1 text-[11px] font-bold rounded-full inline-block {{ $statusBadgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-12 px-4 text-center">
                                    <div class="space-y-3">
                                        <div class="w-14 h-14 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 mx-auto text-xl">
                                            📄
                                        </div>
                                        <div class="space-y-1">
                                            <h3 class="text-sm font-extrabold text-slate-900">Belum ada data laporan.</h3>
                                            <p class="text-xs text-slate-500 max-w-xs mx-auto">Data laporan presensi peserta magang akan muncul di halaman ini.</p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- 5. PAGINATION COMPONENT (Dashboard Admin Style) -->
            @if(isset($participants) && $participants->hasPages() && $participants->total() > 0)
                <div class="pt-4 flex justify-center items-center overflow-x-auto">
                    {{ $participants->withQueryString()->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
