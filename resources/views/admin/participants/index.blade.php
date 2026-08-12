<x-app-layout title="Data Peserta Magang - SIMAGANG PLN">

    <div class="space-y-6 font-sans"
        x-data="{
            detailModalOpen: false,
            selectedDetail: null,
            
            editModalOpen: false,
            editForm: {
                id: '',
                nik: '',
                name: '',
                gender: 'Laki-laki',
                phone: '',
                university_name: '',
                division_id: '',
                location_id: '',
                mentor_name: '',
                status: 'active',
                start_date: '',
                end_date: ''
            },

            deleteModalOpen: false,
            selectedItem: null,
            toastVisible: {{ session('success') ? 'true' : 'false' }},
            toastMessage: '{{ session('success') ?? '' }}',

            openDetailModal(item) {
                this.selectedDetail = item;
                this.detailModalOpen = true;
            },
            openEditModal(item) {
                this.editForm = {
                    id: item.id,
                    nik: item.nik || '',
                    name: item.name || '',
                    gender: item.gender || 'Laki-laki',
                    phone: item.phone || '',
                    university_name: item.university || '',
                    division_id: item.division_id || '',
                    location_id: item.location_id || '',
                    mentor_name: item.mentor_name || '',
                    status: item.is_finished ? 'finished' : 'active',
                    start_date: item.start_date || '',
                    end_date: item.end_date || ''
                };
                this.editModalOpen = true;
            },
            openDeleteModal(item) {
                this.selectedItem = item;
                this.deleteModalOpen = true;
            },
            calculateProgress() {
                if (!this.editForm.start_date || !this.editForm.end_date) return 0;
                const start = new Date(this.editForm.start_date);
                const end = new Date(this.editForm.end_date);
                const today = new Date();

                if (isNaN(start.getTime()) || isNaN(end.getTime())) return 0;
                if (today < start) return 0;
                if (today >= end || this.editForm.status === 'finished') return 100;

                const totalDays = Math.max(1, (end - start) / (1000 * 60 * 60 * 24));
                const daysPassed = (today - start) / (1000 * 60 * 60 * 24);
                return Math.min(100, Math.max(0, Math.round((daysPassed / totalDays) * 100)));
            }
        }"
        @keydown.escape.window="detailModalOpen = false; editModalOpen = false; deleteModalOpen = false">

        <!-- Toast Notification Component -->
        <div x-show="toastVisible"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-[-20px]"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-[-20px]"
            class="fixed top-6 right-6 z-50 bg-white border border-slate-200 rounded-2xl shadow-xl px-5 py-3.5 flex items-center space-x-3"
            style="display: none;"
            x-init="if (toastVisible) setTimeout(() => toastVisible = false, 4000)">
            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-slate-800" x-text="toastMessage"></span>
        </div>

        <!-- 1. PAGE TITLE & 3 STATISTIC CARDS (MATCHING WIREFRAME IMAGE EXACTLY) -->
        <div class="space-y-5">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Data Peserta Magang</h1>

            <!-- 3 Summary Statistic Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                <!-- Card 1: Total Peserta -->
                <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1 hover:shadow-xs transition duration-200">
                    <span class="text-xs font-bold text-slate-700 block">Total Peserta</span>
                    <span class="text-3xl font-extrabold text-slate-900 block leading-none">{{ $totalCount ?? 0 }}</span>
                </div>

                <!-- Card 2: Aktif -->
                <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1 hover:shadow-xs transition duration-200">
                    <span class="text-xs font-bold text-slate-700 block">Aktif</span>
                    <span class="text-3xl font-extrabold text-slate-900 block leading-none">{{ $activeCount ?? 0 }}</span>
                </div>

                <!-- Card 3: Selesai -->
                <div class="bg-[#CDD1D6] border border-slate-300/80 rounded-2xl p-5 shadow-2xs space-y-1 hover:shadow-xs transition duration-200">
                    <span class="text-xs font-bold text-slate-700 block">Selesai</span>
                    <span class="text-3xl font-extrabold text-slate-900 block leading-none">{{ $finishedCount ?? 0 }}</span>
                </div>
            </div>

            <!-- 2. CONTROL BAR: SEARCH, FILTER STATUS, FILTER DIVISI, RESET -->
            <form method="GET" action="{{ route('participants.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                
                <!-- Search Input Component (Search ...) -->
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ..."
                        aria-label="Pencarian peserta berdasarkan nama, NIK, atau universitas"
                        class="w-full py-2.5 pl-10 pr-4 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                </div>

                <!-- Filter Status Dropdown -->
                <div class="relative w-full sm:w-44">
                    <select name="status" onchange="this.form.submit()"
                        aria-label="Filter Berdasarkan Status"
                        class="w-full py-2.5 pl-4 pr-10 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                        <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="finished" {{ request('status') === 'finished' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                <!-- Filter Divisi Dropdown (Fetched dynamically from database) -->
                <div class="relative w-full sm:w-48">
                    <select name="division_id" onchange="this.form.submit()"
                        aria-label="Filter Berdasarkan Divisi"
                        class="w-full py-2.5 pl-4 pr-10 bg-white border border-slate-300 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                        <option value="all" {{ request('division_id', 'all') === 'all' ? 'selected' : '' }}>Semua divisi</option>
                        @foreach ($divisions as $div)
                            <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>
                                {{ $div->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                <!-- Reset Button -->
                @if(request('search') || (request('status') && request('status') !== 'all') || (request('division_id') && request('division_id') !== 'all'))
                    <a href="{{ route('participants.index') }}" 
                        class="px-4 py-2.5 rounded-2xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 font-extrabold text-xs transition flex items-center justify-center shrink-0 cursor-pointer shadow-2xs">
                        Reset
                    </a>
                @else
                    <button type="button" onclick="window.location.href='{{ route('participants.index') }}'"
                        class="px-4 py-2.5 rounded-2xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 font-extrabold text-xs transition flex items-center justify-center shrink-0 cursor-pointer shadow-2xs">
                        Reset
                    </button>
                @endif
            </form>
        </div>

        <!-- 3. PARTICIPANT LIST CARDS (MATCHING WIREFRAME IMAGE EXACTLY) -->
        <div class="space-y-3.5">
            @if (isset($participants) && $participants->count() > 0)
                @foreach ($participants as $p)
                    @php
                        // Calculate Progress Percentage based on start_date and end_date
                        $startDate = $p->start_date ? \Carbon\Carbon::parse($p->start_date) : now();
                        $endDate = $p->end_date ? \Carbon\Carbon::parse($p->end_date) : now()->addMonths(3);
                        $totalDays = max(1, $startDate->diffInDays($endDate));

                        if (now()->lt($startDate)) {
                            $progress = 0;
                        } elseif (now()->gte($endDate) || strtolower($p->status) === 'finished') {
                            $progress = 100;
                        } else {
                            $daysPassed = $startDate->diffInDays(now());
                            $progress = min(100, max(0, round(($daysPassed / $totalDays) * 100)));
                        }

                        $isFinished = (strtolower($p->status) === 'finished') || (now()->gte($endDate) && strtolower($p->status) !== 'pending');

                        $detailJson = json_encode([
                            'id' => $p->id,
                            'name' => $p->name ?? 'Peserta Magang',
                            'nik' => $p->nik ?? '-',
                            'gender' => $p->gender ?? 'Laki-laki',
                            'phone' => $p->phone ?? '-',
                            'university' => $p->university->name ?? '-',
                            'study_program' => $p->study_program ?? '-',
                            'division' => $p->division->name ?? '-',
                            'mentor_name' => $p->mentor_name ?? '-',
                            'location' => $p->location->name ?? 'UID S2JB',
                            'date_range' => $startDate->translatedFormat('d F Y') . ' - ' . $endDate->translatedFormat('d F Y'),
                            'progress' => $progress,
                            'is_finished' => $isFinished,
                            'photo' => $p->faceEnrollment?->photo_path ? asset('storage/' . $p->faceEnrollment->photo_path) : null,
                        ]);

                        $editJson = json_encode([
                            'id' => $p->id,
                            'nik' => $p->nik ?? '',
                            'name' => $p->name ?? '',
                            'gender' => $p->gender ?? 'Laki-laki',
                            'phone' => $p->phone ?? '',
                            'university' => $p->university->name ?? '',
                            'division_id' => $p->division_id ?? '',
                            'location_id' => $p->location_id ?? '',
                            'mentor_name' => $p->mentor_name ?? '',
                            'is_finished' => $isFinished,
                            'start_date' => $startDate->format('Y-m-d'),
                            'end_date' => $endDate->format('Y-m-d'),
                        ]);

                        $itemJson = json_encode([
                            'id' => $p->id,
                            'name' => $p->name ?? 'Peserta Magang',
                        ]);
                    @endphp

                    <!-- Participant Card Item (Clicking opens Detail Modal) -->
                    <div @click='openDetailModal({{ $detailJson }})'
                        class="bg-white border border-slate-300/80 rounded-3xl p-4 sm:p-5 shadow-2xs hover:shadow-md transition-all duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-4 cursor-pointer">
                        
                        <!-- Left Info: Avatar + Nama + Universitas . Divisi -->
                        <div class="flex items-center space-x-4">
                            <!-- Avatar Circle -->
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-slate-200 border-2 border-slate-300 shrink-0 flex items-center justify-center text-slate-700 overflow-hidden shadow-2xs">
                                @if($p->faceEnrollment?->photo_path)
                                    <img src="{{ asset('storage/' . $p->faceEnrollment->photo_path) }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-7 h-7 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                @endif
                            </div>

                            <!-- Name & Uni / Division Subtitle -->
                            <div class="space-y-0.5">
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug hover:text-pln-blue transition">{{ $p->name }}</h3>
                                <p class="text-xs font-bold text-slate-600">
                                    {{ $p->university->name ?? '-' }} <span class="font-black text-slate-800 mx-1">•</span> <span class="font-extrabold text-slate-900">{{ $p->division->name ?? '-' }}</span>
                                </p>
                            </div>
                        </div>

                        <!-- Right Info: Progress Bar + Tanggal + Status Badge -->
                        <div class="flex items-center space-x-4 sm:space-x-6 justify-between sm:justify-end shrink-0" @click.stop>
                            
                            <!-- Progress Bar & Dates Box -->
                            <div class="space-y-1 text-right">
                                <span class="text-[11px] font-extrabold text-slate-800 block leading-tight">{{ $progress }}%</span>
                                <!-- Progress Bar Track -->
                                <div class="w-36 sm:w-44 bg-slate-200 h-2 rounded-full overflow-hidden border border-slate-300/60 shadow-inner">
                                    <div class="bg-slate-600 h-full rounded-full transition-all duration-300" style="width: {{ $progress }}%;"></div>
                                </div>
                                <!-- Tanggal Magang -->
                                <span class="text-[10px] font-semibold text-slate-500 block leading-tight pt-0.5">
                                    {{ $startDate->translatedFormat('j F') }} - {{ $endDate->translatedFormat('j F Y') }}
                                </span>
                            </div>

                            <!-- Status Badge -->
                            <div>
                                @if ($isFinished)
                                    <span class="inline-flex items-center px-3.5 py-1 text-xs font-extrabold rounded-full bg-[#E0E7FF] text-[#4338CA] border border-[#C7D2FE]">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3.5 py-1 text-xs font-extrabold rounded-full bg-[#E6F4EA] text-[#16A34A] border border-[#BBF7D0]">
                                        Aktif
                                    </span>
                                @endif
                            </div>

                            <!-- Action Buttons: Shown ONLY for Full Admin, Hidden for Monitoring Role (Read-Only) -->
                            @if(!auth()->user()?->isMonitoring())
                                <div class="flex items-center space-x-2">
                                    <!-- ✏️ Edit Icon Button -->
                                    <button type="button" @click='openEditModal({{ $editJson }})'
                                        aria-label="Edit Peserta"
                                        class="p-2 rounded-xl bg-white border border-slate-300 text-slate-700 hover:text-[#00A2E9] hover:border-[#00A2E9] transition shadow-2xs flex items-center justify-center cursor-pointer" title="Edit Peserta">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </button>

                                    <!-- 🗑️ Delete Icon Button -->
                                    <button type="button" @click='openDeleteModal({{ $itemJson }})'
                                        aria-label="Hapus Peserta"
                                        class="p-2 rounded-xl bg-white border border-slate-300 text-rose-600 hover:bg-rose-50 hover:border-rose-400 transition shadow-2xs flex items-center justify-center cursor-pointer" title="Hapus Peserta">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            @endif

                        </div>
                    </div>
                @endforeach
            @else
                <!-- Informative Empty State when Search or Filter return zero results -->
                <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center space-y-3 shadow-2xs">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Peserta tidak ditemukan</h3>
                    <p class="text-xs text-slate-500 font-medium max-w-sm mx-auto">Silakan ubah kata pencarian atau filter yang Anda gunakan untuk menemukan data peserta magang.</p>
                    @if(request('search') || (request('status') && request('status') !== 'all') || (request('division_id') && request('division_id') !== 'all'))
                        <div class="pt-2">
                            <a href="{{ route('participants.index') }}" class="inline-flex items-center px-4 py-2 text-xs font-bold text-pln-blue bg-blue-50 border border-blue-200 rounded-xl hover:bg-blue-100 transition">
                                Reset Semua Filter
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- 4. REAL DATABASE PAGINATION (10 Peserta Per Halaman) -->
        @if (isset($participants) && $participants->hasPages())
            <div class="flex items-center justify-center space-x-2 pt-4 pb-2 font-sans">
                {{-- Previous Page Button --}}
                @if ($participants->onFirstPage())
                    <span class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/60 text-slate-400 cursor-not-allowed opacity-60" aria-disabled="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </span>
                @else
                    <a href="{{ $participants->previousPageUrl() }}" class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/80 text-slate-700 hover:bg-slate-300 transition" aria-label="Previous page">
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
                    <a href="{{ $participants->nextPageUrl() }}" class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/80 text-slate-700 hover:bg-slate-300 transition" aria-label="Next page">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <span class="w-9 h-9 rounded-xl font-bold text-xs flex items-center justify-center bg-slate-200/60 text-slate-400 cursor-not-allowed opacity-60" aria-disabled="true">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                @endif
            </div>
        @endif

        <!-- 5. DETAIL PESERTA MAGANG POPUP MODAL -->
        <div x-show="detailModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 sm:p-6"
            style="display: none;"
            @click="detailModalOpen = false">

            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl space-y-6 relative border border-slate-100 max-h-[90vh] overflow-y-auto" @click.stop>
                <template x-if="selectedDetail">
                    <div class="space-y-6">
                        
                        <!-- Header Modal: Avatar + Nama + Universitas + Badge Location + Close X -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-4 sm:space-x-5">
                                <!-- Avatar Circle -->
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-slate-200 border-2 border-slate-300 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden shadow-2xs">
                                    <template x-if="selectedDetail.photo">
                                        <img :src="selectedDetail.photo" :alt="selectedDetail.name" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedDetail.photo">
                                        <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </template>
                                </div>

                                <!-- Info Header -->
                                <div class="space-y-1">
                                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-tight" x-text="selectedDetail.name"></h2>
                                    <p class="text-xs sm:text-sm font-semibold text-slate-500" x-text="selectedDetail.university"></p>
                                    <div>
                                        <span class="inline-block px-3 py-0.5 text-[11px] font-extrabold rounded-full bg-[#00A2E9] text-white shadow-2xs" x-text="selectedDetail.location || 'UID S2JB'"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Close Button (X) -->
                            <button type="button" @click="detailModalOpen = false" 
                                aria-label="Tutup Modal Detail"
                                class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-full transition cursor-pointer shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Progress Magang Bar Inside Modal -->
                        <div class="space-y-1.5 pt-2 border-t border-slate-100">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-600">Proses magang</span>
                                <span class="font-extrabold text-slate-900" x-text="selectedDetail.progress + '%'"></span>
                            </div>
                            <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden border border-slate-300/60">
                                <div class="bg-slate-600 h-full rounded-full transition-all duration-300" :style="`width: ${selectedDetail.progress}%;`"></div>
                            </div>
                        </div>

                        <!-- Data Pribadi Section (2 Columns Layout) -->
                        <div class="space-y-4 pt-2 border-t border-slate-100">
                            <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">DATA PRIBADI</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 text-xs">
                                
                                <!-- Kolom Kiri -->
                                <div class="space-y-4">
                                    <!-- NIK / NIM -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                                            </svg>
                                            <span>NIK</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.nik"></p>
                                    </div>

                                    <!-- NAMA LENGKAP -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span>NAMA LENGKAP</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.name"></p>
                                    </div>

                                    <!-- JENIS KELAMIN -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            </svg>
                                            <span>JENIS KELAMIN</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.gender"></p>
                                    </div>

                                    <!-- NO HANDPHONE -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <span>NO HANDPHONE</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.phone"></p>
                                    </div>
                                </div>

                                <!-- Kolom Kanan -->
                                <div class="space-y-4">
                                    <!-- ASAL UNIVERSITAS -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <span>ASAL UNIVERSITAS</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.university"></p>
                                    </div>

                                    <!-- MENTOR -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            <span>MENTOR</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.mentor_name"></p>
                                    </div>

                                    <!-- DIVISI PENEMPATAN -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <span>DIVISI PENEMPATAN</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.division"></p>
                                    </div>

                                    <!-- DURASI MAGANG -->
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider flex items-center space-x-1.5">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>DURASI MAGANG</span>
                                        </span>
                                        <p class="font-bold text-slate-900 text-sm" x-text="selectedDetail.date_range"></p>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </template>
            </div>
        </div>

        <!-- 6. EDIT DATA PESERTA MAGANG POPUP MODAL (SHOWN ONLY FOR ADMIN) -->
        @if(!auth()->user()?->isMonitoring())
            <div x-show="editModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4 sm:p-6"
                style="display: none;"
                @click="editModalOpen = false">

                <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl space-y-6 relative border border-slate-100 max-h-[92vh] overflow-y-auto" @click.stop>
                    
                    <!-- Modal Header: Title & Close X -->
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Edit Data Peserta Magang</h2>
                        <button type="button" @click="editModalOpen = false"
                            aria-label="Tutup Modal Edit"
                            class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-full transition cursor-pointer shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Form Edit Data Peserta -->
                    <form method="POST" :action="'/participants/' + editForm.id" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <!-- Row 1: NIK (Full Width - Readonly) -->
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-600">NIK</label>
                            <input type="text" name="nik" :value="editForm.nik" readonly
                                class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-500 cursor-not-allowed focus:outline-none">
                        </div>

                        <!-- Row 2: Nama Lengkap & Lokasi Penempatan (2 Columns) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Nama Lengkap</label>
                                <input type="text" name="name" x-model="editForm.name" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Lokasi Penempatan</label>
                                <select name="location_id" x-model="editForm.location_id" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                                    @foreach ($locations as $loc)
                                        <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Row 3: Jenis Kelamin & Divisi Penempatan (2 Columns) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Jenis Kelamin</label>
                                <select name="gender" x-model="editForm.gender" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Divisi Penempatan</label>
                                <select name="division_id" x-model="editForm.division_id" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                                    @foreach ($divisions as $div)
                                        <option value="{{ $div->id }}">{{ $div->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Row 4: No Handphone & Mentor (2 Columns) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">No Handphone</label>
                                <input type="text" name="phone" x-model="editForm.phone" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Mentor</label>
                                <input type="text" name="mentor_name" x-model="editForm.mentor_name" required placeholder="Nama Mentor"
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                            </div>
                        </div>

                        <!-- Row 5: Asal Universitas & Status (2 Columns) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Asal Universitas</label>
                                <input type="text" name="university_name" x-model="editForm.university_name" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Status</label>
                                <select name="status" x-model="editForm.status"
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                                    <option value="active">Aktif</option>
                                    <option value="finished">Selesai</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 6: Tanggal Mulai & Tanggal Selesai (2 Columns) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Tanggal Mulai</label>
                                <input type="date" name="start_date" x-model="editForm.start_date" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs cursor-pointer">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-600">Tanggal Selesai</label>
                                <input type="date" name="end_date" x-model="editForm.end_date" required
                                    class="w-full px-4 py-2.5 bg-slate-200/90 border border-slate-300 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs cursor-pointer">
                            </div>
                        </div>

                        <!-- Progress Magang Bar Inside Modal Edit (Calculated Realtime) -->
                        <div class="space-y-1.5 pt-2 border-t border-slate-100">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-600">Proses magang</span>
                                <span class="font-extrabold text-slate-900" x-text="calculateProgress() + '%'"></span>
                            </div>
                            <div class="w-full bg-slate-200 h-2.5 rounded-full overflow-hidden border border-slate-300/60">
                                <div class="bg-slate-600 h-full rounded-full transition-all duration-300" :style="`width: ${calculateProgress()}%;`"></div>
                            </div>
                        </div>

                        <!-- Action Buttons: Batal & Simpan Perubahan -->
                        <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100">
                            <button type="button" @click="editModalOpen = false"
                                class="px-6 py-2.5 rounded-2xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-2.5 rounded-2xl bg-slate-300 hover:bg-slate-400 text-slate-900 font-extrabold text-xs transition cursor-pointer shadow-xs">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        @endif

        <!-- 7. DELETE CONFIRMATION DIALOG MODAL (SHOWN ONLY FOR ADMIN) -->
        @if(!auth()->user()?->isMonitoring())
            <div x-show="deleteModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4"
                style="display: none;"
                @click="deleteModalOpen = false">

                <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl text-center space-y-6 relative border border-slate-100" @click.stop>
                    <template x-if="selectedItem">
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Hapus Peserta</h2>
                                <p class="text-xs text-slate-600 leading-relaxed max-w-xs mx-auto">
                                    Apakah Anda yakin ingin menghapus peserta ini?
                                </p>
                            </div>

                            <form method="POST" :action="'/participants/' + selectedItem.id" class="flex items-center justify-center space-x-3 pt-2">
                                @csrf
                                @method('DELETE')

                                <button type="button" @click="deleteModalOpen = false"
                                    class="px-6 py-2.5 rounded-2xl bg-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-300 transition cursor-pointer">
                                    Batal
                                </button>
                                
                                <button type="submit"
                                    class="px-6 py-2.5 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition cursor-pointer shadow-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </template>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
