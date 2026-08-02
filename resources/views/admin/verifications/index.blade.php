<x-app-layout title="Data Peserta Magang - SIMAGANG PLN" :hideTopbar="true">

    @php
        $dbItems = [];
        if (isset($participants) && $participants->count() > 0) {
            foreach ($participants as $p) {
                $progress = $p->progress;
                $computedStatus = $p->computed_status;

                $startDateFormatted = $p->start_date ? $p->start_date->translatedFormat('d F Y') : '-';
                $endDateFormatted = $p->end_date ? $p->end_date->translatedFormat('d F Y') : '-';

                $dbItems[] = [
                    'id' => $p->id,
                    'nik' => $p->nik ?? '-',
                    'name' => $p->name ?? 'Peserta Magang',
                    'gender' => $p->gender ?? 'Laki-laki',
                    'phone' => $p->phone ?? '-',
                    'university_id' => $p->university_id,
                    'university_name' => $p->university->name ?? '-',
                    'study_program' => $p->study_program ?? '-',
                    'division_id' => $p->division_id,
                    'division_name' => $p->division->name ?? '-',
                    'location_id' => $p->location_id,
                    'location_name' => $p->location->name ?? '-',
                    'mentor_name' => $p->mentor_name ?? '-',
                    'start_date' => $p->start_date ? $p->start_date->format('Y-m-d') : date('Y-m-d'),
                    'end_date' => $p->end_date ? $p->end_date->format('Y-m-d') : date('Y-m-d'),
                    'date_range_display' => $startDateFormatted . ' - ' . $endDateFormatted,
                    'status' => $computedStatus,
                    'progress' => $progress,
                    'photo' => $p->faceEnrollment?->photo_path ? asset('storage/' . $p->faceEnrollment->photo_path) : null,
                ];
            }
        }
    @endphp

    <!-- Main Workspace Container with Alpine.js State Management -->
    <div class="space-y-6 font-sans pt-2"
        x-data="{
            searchQuery: '',
            statusFilter: 'all',
            divisionFilter: 'all',
            items: {{ json_encode($dbItems) }},
            
            // Modal States
            detailModalOpen: false,
            editModalOpen: false,
            deleteModalOpen: false,
            
            selectedItem: null,
            editForm: {},
            
            // Toast Notification State
            toastVisible: {{ session('success') ? 'true' : 'false' }},
            toastMessage: '{{ session('success') ?? '' }}',

            get filteredItems() {
                return this.items.filter(item => {
                    // 1. Search Filter (Name, NIK, University)
                    const query = this.searchQuery.toLowerCase().trim();
                    const matchesSearch = !query || 
                        item.name.toLowerCase().includes(query) ||
                        item.nik.toLowerCase().includes(query) ||
                        item.university_name.toLowerCase().includes(query);

                    // 2. Status Filter
                    const matchesStatus = this.statusFilter === 'all' || item.status === this.statusFilter;

                    // 3. Division Filter
                    const matchesDivision = this.divisionFilter === 'all' || item.division_id == this.divisionFilter;

                    return matchesSearch && matchesStatus && matchesDivision;
                });
            },

            openDetailModal(item) {
                this.selectedItem = item;
                this.detailModalOpen = true;
            },

            openEditModal(item) {
                this.selectedItem = item;
                this.editForm = JSON.parse(JSON.stringify(item));
                this.editModalOpen = true;
            },

            openDeleteModal(item) {
                this.selectedItem = item;
                this.deleteModalOpen = true;
            },

            resetFilters() {
                this.searchQuery = '';
                this.statusFilter = 'all';
                this.divisionFilter = 'all';
            },

            showToastNotification(msg) {
                this.toastMessage = msg;
                this.toastVisible = true;
                setTimeout(() => this.toastVisible = false, 4000);
            }
        }">

        <!-- Floating Toast Notification Component -->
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

        <!-- 1. PAGE TITLE & STATISTIC CARDS -->
        <div class="space-y-5">
            <div class="flex items-center space-x-3">
                <!-- Mobile Hamburger Drawer Toggle -->
                <button type="button" @click="sidebarOpen = true"
                    class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:text-slate-900 focus:outline-none cursor-pointer shadow-2xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Data Peserta Magang</h1>
            </div>

            <!-- 3 Statistic Cards -->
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

            <!-- 2. FILTER CONTROLS BAR -->
            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                <!-- Search Input -->
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" x-model="searchQuery" placeholder="Search ..."
                        class="w-full py-2.5 pl-11 pr-4 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                </div>

                <!-- Status Filter Dropdown -->
                <div class="relative w-full md:w-44">
                    <select x-model="statusFilter"
                        class="w-full py-2.5 pl-4 pr-10 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                        <option value="all">Semua status</option>
                        <option value="active">Aktif</option>
                        <option value="finished">Selesai</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                <!-- Division Filter Dropdown -->
                <div class="relative w-full md:w-44">
                    <select x-model="divisionFilter"
                        class="w-full py-2.5 pl-4 pr-10 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                        <option value="all">Semua divisi</option>
                        @foreach ($divisions as $div)
                            <option value="{{ $div->id }}">{{ $div->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                <!-- Reset Button -->
                <button type="button" @click="resetFilters()"
                    class="px-4 py-2.5 bg-slate-200/90 hover:bg-slate-300/80 border border-slate-300/80 text-slate-800 text-xs font-bold rounded-2xl transition cursor-pointer shrink-0">
                    Reset
                </button>
            </div>
        </div>

        <!-- 3. PARTICIPANTS LIST CARDS / EMPTY STATE -->
        <div class="space-y-4">
            <!-- Cards List View -->
            <div x-show="filteredItems.length > 0" class="space-y-3">
                <template x-for="item in filteredItems" :key="item.id">
                    <div class="bg-white border border-slate-200/90 rounded-3xl p-5 shadow-2xs hover:border-slate-300 transition-all duration-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        
                        <!-- Left Info: Avatar Circle + Name + University & Division -->
                        <div class="flex items-center space-x-4 cursor-pointer flex-1" @click="openDetailModal(item)">
                            <div class="w-14 h-14 rounded-full bg-slate-200 border-2 border-slate-300 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden shadow-xs">
                                <template x-if="item.photo">
                                    <img :src="item.photo" :alt="item.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!item.photo">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </template>
                            </div>

                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 leading-tight hover:text-pln-blue transition" x-text="item.name"></h3>
                                <p class="text-xs text-slate-500 font-semibold mt-0.5" x-text="item.university_name + ' . ' + item.division_name"></p>
                            </div>
                        </div>

                        <!-- Right Controls: Progress Bar, Dynamic Status Badge & Action Icons -->
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 w-full sm:w-auto justify-between sm:justify-end border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-100">
                            <!-- Progress Bar Component -->
                            <div class="w-full sm:w-48 space-y-1">
                                <div class="flex items-center justify-end">
                                    <span class="text-[11px] font-extrabold text-slate-700" x-text="item.progress + '%'"></span>
                                </div>
                                <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-slate-500 rounded-full transition-all duration-300" :style="'width: ' + item.progress + '%'"></div>
                                </div>
                                <div class="text-[10px] font-medium text-slate-400 text-right" x-text="item.date_range_display"></div>
                            </div>

                            <!-- Dynamic Status Badge Component (Green for Aktif, Grey for Selesai when progress is 100%) -->
                            <div class="shrink-0">
                                <span x-show="item.status === 'active' || item.status === 'pending'"
                                    class="px-3.5 py-1 text-[11px] font-bold text-[#276749] bg-[#C6F6D5] rounded-full inline-block">
                                    Aktif
                                </span>
                                <span x-show="item.status === 'finished'"
                                    class="px-3.5 py-1 text-[11px] font-bold text-[#2D3748] bg-[#E2E8F0] rounded-full inline-block">
                                    Selesai
                                </span>
                            </div>

                            <!-- Action Icons: Edit (Pencil) & Delete (Trash) -->
                            <div class="flex items-center space-x-2 shrink-0">
                                <!-- Edit Icon Button -->
                                <button type="button" @click.stop="openEditModal(item)"
                                    class="p-2 text-slate-700 hover:text-pln-blue hover:bg-slate-100 rounded-xl transition cursor-pointer" title="Edit Peserta">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </button>

                                <!-- Delete Icon Button -->
                                <button type="button" @click.stop="openDeleteModal(item)"
                                    class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition cursor-pointer" title="Hapus Peserta">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Professional Empty State Component -->
            <div x-show="filteredItems.length === 0" class="bg-white border border-slate-200/90 rounded-3xl p-12 text-center space-y-4 shadow-xs">
                <div class="w-16 h-16 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-slate-900">Belum ada peserta magang.</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">Data peserta magang akan muncul di halaman ini.</p>
                </div>
            </div>

            <!-- 5. PAGINATION COMPONENT (Matching Dashboard Admin Style) -->
            @if(isset($participants) && $participants->hasPages() && $participants->total() > 0)
                <div class="pt-6 flex justify-center items-center overflow-x-auto">
                    {{ $participants->withQueryString()->links() }}
                </div>
            @endif
        </div>

        <!-- DETAIL PESERTA MODAL -->
        <div x-show="detailModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4"
            style="display: none;"
            @click="detailModalOpen = false">

            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-xl w-full shadow-2xl space-y-6 relative border border-slate-100" @click.stop>
                <button type="button" @click="detailModalOpen = false" class="absolute top-5 right-5 p-2 text-slate-400 hover:text-slate-700 rounded-full hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <template x-if="selectedItem">
                    <div class="space-y-6">
                        <div class="flex items-start space-x-5">
                            <div class="w-20 h-20 rounded-full bg-slate-200 border-2 border-slate-300 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden shadow-xs">
                                <template x-if="selectedItem.photo">
                                    <img :src="selectedItem.photo" :alt="selectedItem.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!selectedItem.photo">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </template>
                            </div>

                            <div class="space-y-1 pt-1">
                                <h2 class="text-xl font-extrabold text-slate-900 leading-tight" x-text="selectedItem.name"></h2>
                                <p class="text-xs text-slate-500 font-semibold" x-text="selectedItem.university_name"></p>
                                <span class="inline-block px-3 py-0.5 bg-[#1E3B70] text-white font-bold text-[10px] rounded-full uppercase tracking-wider mt-1">
                                    UID 2JB
                                </span>
                            </div>
                        </div>

                        <div class="space-y-1.5 pt-2 border-t border-slate-100">
                            <div class="flex items-center justify-between text-xs font-bold text-slate-600">
                                <span>Proses magang</span>
                                <span x-text="selectedItem.progress + '%'"></span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                <div class="h-full bg-slate-500 rounded-full transition-all duration-300" :style="'width: ' + selectedItem.progress + '%'"></div>
                            </div>
                        </div>

                        <div class="space-y-3 pt-2">
                            <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">DATA PRIBADI</h3>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">🪪 NIK</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.nik"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">🏫 ASAL UNIVERSITAS</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.university_name"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">👤 NAMA LENGKAP</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.name"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">👨‍🏫 MENTOR</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.mentor_name"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">⚥ JENIS KELAMIN</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.gender"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">🏢 DIVISI PENEMPATAN</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.division_name"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">📞 NO HANDPHONE</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.phone"></span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-semibold block uppercase text-[10px]">📅 DURASI MAGANG</span>
                                    <span class="font-extrabold text-slate-800 block mt-0.5" x-text="selectedItem.date_range_display"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- EDIT PESERTA MODAL -->
        <div x-show="editModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4"
            style="display: none;"
            @click="editModalOpen = false">

            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl space-y-6 relative border border-slate-100 overflow-y-auto max-h-[90vh]" @click.stop>
                <button type="button" @click="editModalOpen = false" class="absolute top-5 right-5 p-2 text-slate-400 hover:text-slate-700 rounded-full hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Edit Data Peserta Magang</h2>

                <form method="POST" :action="'/participants/' + editForm.id" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">NIK</label>
                        <input type="text" name="nik" x-model="editForm.nik"
                            class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" x-model="editForm.name"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Penempatan</label>
                            <select name="location_id" x-model="editForm.location_id"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition appearance-none cursor-pointer">
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kelamin</label>
                            <select name="gender" x-model="editForm.gender"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition appearance-none cursor-pointer">
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Divisi Penempatan</label>
                            <select name="division_id" x-model="editForm.division_id"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition appearance-none cursor-pointer">
                                @foreach ($divisions as $div)
                                    <option value="{{ $div->id }}">{{ $div->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">No Handphone</label>
                            <input type="text" name="phone" x-model="editForm.phone"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Mentor</label>
                            <input type="text" name="mentor_name" x-model="editForm.mentor_name"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Asal Universitas</label>
                            <select name="university_id" x-model="editForm.university_id"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition appearance-none cursor-pointer">
                                @foreach ($universities as $uni)
                                    <option value="{{ $uni->id }}">{{ $uni->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                            <select name="status" x-model="editForm.status"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition appearance-none cursor-pointer">
                                <option value="active">Aktif</option>
                                <option value="finished">Selesai</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" x-model="editForm.start_date"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition cursor-pointer">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                            <input type="date" name="end_date" x-model="editForm.end_date"
                                class="w-full px-4 py-2.5 bg-slate-100/90 border border-slate-200 rounded-2xl text-xs font-medium text-slate-800 focus:ring-2 focus:ring-pln-blue focus:bg-white transition cursor-pointer">
                        </div>
                    </div>

                    <div class="space-y-1.5 pt-2">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                            <span>Proses magang</span>
                            <span x-text="editForm.progress + '%'"></span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-slate-500 rounded-full" :style="'width: ' + editForm.progress + '%'"></div>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3">
                        <button type="button" @click="editModalOpen = false"
                            class="px-5 py-2.5 rounded-2xl bg-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-300 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-2xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition cursor-pointer shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- DELETE CONFIRMATION MODAL -->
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
                            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Hapus Data Peserta Magang ?</h2>
                            <p class="text-xs text-slate-500 leading-relaxed max-w-xs mx-auto">
                                Data <span class="font-bold text-slate-800" x-text="selectedItem.name"></span> akan dihapus permanen dari daftar peserta magang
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
                                class="px-6 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition cursor-pointer shadow-sm">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </template>
            </div>
        </div>

    </div>
</x-app-layout>
