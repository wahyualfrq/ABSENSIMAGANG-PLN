<x-app-layout title="Konfirmasi Pengajuan - SIMAGANG PLN">

    @php
        // Prepare database items array strictly from database $leaveRequests (No Hardcoded Dummy Data)
        $dbItems = [];
        if (isset($leaveRequests)) {
            foreach ($leaveRequests as $lr) {
                $dbItems[] = [
                    'id' => $lr->id,
                    'name' => $lr->participant->name ?? 'Peserta Magang',
                    'university' => $lr->participant->university->name ?? '-',
                    'division' => $lr->participant->division->name ?? '-',
                    'type' => ucfirst($lr->request_type ?? 'Izin'),
                    'reason' => $lr->reason ?? '-',
                    'date' => $lr->request_date ? $lr->request_date->format('Y-m-d') : date('Y-m-d'),
                    'date_formatted' => $lr->request_date ? $lr->request_date->format('d F Y') : date('d F Y'),
                    'status' => $lr->status ?? 'pending',
                    'attachment_path' => $lr->attachment_path ? asset('storage/' . $lr->attachment_path) : null,
                    'attachment_name' => $lr->attachment_path ? basename($lr->attachment_path) : null,
                    'photo' => $lr->participant?->faceEnrollment?->photo_path ? asset('storage/' . $lr->participant->faceEnrollment->photo_path) : null,
                ];
            }
        }
    @endphp

    <!-- Main Container with Alpine.js State for Real-Time Search, Filter Status, Filter Date, Drawer & PDF/Image Previewer -->
    <div class="space-y-6 font-sans pt-2"
        x-data="{
            searchQuery: '',
            statusFilter: 'all',
            dateFilter: '',
            items: {{ json_encode($dbItems) }},
            selectedItem: null,
            drawerOpen: false,
            adminNote: '',
            isSubmitting: false,
            toastVisible: {{ session('success') ? 'true' : 'false' }},
            toastMessage: '{{ session('success') ?? '' }}',

            // Previewer Zoom State
            zoomLevel: 100,

            zoomIn() {
                if (this.zoomLevel < 250) this.zoomLevel += 25;
            },
            zoomOut() {
                if (this.zoomLevel > 50) this.zoomLevel -= 25;
            },
            resetZoom() {
                this.zoomLevel = 100;
            },
            isPdf(path) {
                if (!path) return false;
                return path.toLowerCase().includes('.pdf');
            },
            isImage(path) {
                if (!path) return false;
                const ext = path.toLowerCase();
                return ext.includes('.jpg') || ext.includes('.jpeg') || ext.includes('.png') || ext.includes('.webp') || ext.includes('.gif') || ext.includes('.svg');
            },

            get filteredItems() {
                return this.items.filter(item => {
                    // 1. Search Query Filter (Name)
                    const matchesSearch = !this.searchQuery || 
                        item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                        item.university.toLowerCase().includes(this.searchQuery.toLowerCase());

                    // 2. Status Filter (all, pending, approved, rejected)
                    const matchesStatus = this.statusFilter === 'all' || item.status === this.statusFilter;

                    // 3. Date Filter
                    const matchesDate = !this.dateFilter || item.date === this.dateFilter;

                    return matchesSearch && matchesStatus && matchesDate;
                });
            },

            openReviewDrawer(item) {
                this.selectedItem = item;
                this.adminNote = '';
                this.zoomLevel = 100;
                this.drawerOpen = true;
            },
            closeDrawer() {
                this.drawerOpen = false;
            },
            async submitDecision(action) {
                if (this.isSubmitting || !this.selectedItem) return;
                this.isSubmitting = true;

                const form = new FormData();
                form.append('_token', '{{ csrf_token() }}');
                form.append('action', action);
                form.append('rejection_reason', this.adminNote.trim() !== '' ? this.adminNote : 'Pengajuan ditolak oleh Admin');

                try {
                    const res = await fetch('/admin/leave-requests/' + this.selectedItem.id, {
                        method: 'POST',
                        body: form,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    // Dynamic State Update (No full page reload)
                    const newStatus = action === 'approve' ? 'approved' : 'rejected';
                    this.selectedItem.status = newStatus;

                    const found = this.items.find(i => i.id === this.selectedItem.id);
                    if (found) {
                        found.status = newStatus;
                    }

                    // Toast Notification
                    this.toastMessage = action === 'approve' 
                        ? '✔ Pengajuan berhasil diterima.' 
                        : '✖ Pengajuan berhasil ditolak.';
                    this.toastVisible = true;
                    setTimeout(() => this.toastVisible = false, 4000);

                    this.closeDrawer();
                } catch (e) {
                    // Fallback to standard form submit
                    this.$refs.actionInput.value = action;
                    this.$refs.reasonInput.value = this.adminNote.trim() !== '' ? this.adminNote : 'Pengajuan ditolak oleh Admin';
                    this.$refs.approvalForm.action = '/admin/leave-requests/' + this.selectedItem.id;
                    this.$refs.approvalForm.submit();
                } finally {
                    this.isSubmitting = false;
                }
            }
        }">

        <!-- Toast Notification Component (Top Right Floating) -->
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

        <!-- Hidden Fallback Approval Form -->
        <form x-ref="approvalForm" method="POST" action="" class="hidden">
            @csrf
            <input type="hidden" name="action" x-ref="actionInput" value="">
            <input type="hidden" name="rejection_reason" x-ref="reasonInput" value="">
        </form>

        <!-- 1. PAGE TITLE & WORKSPACE HEADER -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Data Konfirmasi Pengajuan</h1>
                </div>
            </div>

            <!-- 2. CONTROL BAR: SEARCH, FILTER STATUS, FILTER TANGGAL -->
            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                <!-- Search Input Component (Cari peserta...) -->
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" x-model="searchQuery" placeholder="Cari peserta..."
                        class="w-full py-2.5 pl-11 pr-4 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                </div>

                <!-- Status Filter Dropdown Component -->
                <div class="relative w-full md:w-44">
                    <select x-model="statusFilter"
                        class="w-full py-2.5 pl-4 pr-10 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                        <option value="all">Semua status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                <!-- Date Filter Picker Component -->
                <div class="relative w-full md:w-44">
                    <input type="date" x-model="dateFilter" title="Filter Tanggal"
                        class="w-full py-2.5 px-4 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs cursor-pointer">
                </div>

                <!-- Reset Filter Button (Visible when filters are active) -->
                <button type="button" x-show="searchQuery || statusFilter !== 'all' || dateFilter"
                    @click="searchQuery = ''; statusFilter = 'all'; dateFilter = '';"
                    class="px-3.5 py-2.5 rounded-2xl bg-slate-200 text-slate-700 hover:bg-slate-300 text-xs font-bold transition flex items-center justify-center shrink-0 cursor-pointer">
                    Reset Filter
                </button>
            </div>
        </div>

        <!-- 3. CARDS GRID CONTAINER / EMPTY STATE -->
        <div>
            <!-- Real Cards Grid View -->
            <div x-show="filteredItems.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <template x-for="item in filteredItems" :key="item.id">
                    <div @click="openReviewDrawer(item)"
                        :class="selectedItem && selectedItem.id === item.id ? 'ring-2 ring-pln-blue shadow-md' : 'hover:-translate-y-1 hover:shadow-md'"
                        class="bg-[#D9DDE2]/90 border border-slate-300/80 rounded-3xl p-5 shadow-2xs transition-all duration-200 cursor-pointer relative space-y-4 flex flex-col justify-between">
                        
                        <!-- Top Section: Avatar Circle & Status Badge -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 rounded-full bg-slate-300 border border-slate-400/60 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden">
                                    <template x-if="item.photo">
                                        <img :src="item.photo" :alt="item.name" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!item.photo">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </template>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div>
                                <span x-show="item.status === 'pending'" class="px-3.5 py-1 text-[11px] font-bold text-[#9C6ADE] bg-[#F3E8FF] rounded-full inline-block">
                                    Menunggu
                                </span>
                                <span x-show="item.status === 'approved'" class="px-3.5 py-1 text-[11px] font-bold text-[#276749] bg-[#C6F6D5] rounded-full inline-block">
                                    Disetujui
                                </span>
                                <span x-show="item.status === 'rejected'" class="px-3.5 py-1 text-[11px] font-bold text-[#9B2C2C] bg-[#FED7D7] rounded-full inline-block">
                                    Ditolak
                                </span>
                            </div>
                        </div>

                        <!-- Participant Info & Reason Excerpt -->
                        <div class="space-y-2">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 leading-tight" x-text="item.name"></h3>
                                <p class="text-xs text-slate-600 font-medium" x-text="item.university + ' - ' + item.division"></p>
                            </div>

                            <div class="pt-2 border-t border-slate-300/50 space-y-1">
                                <span class="text-xs font-extrabold text-slate-800 block" x-text="item.type"></span>
                                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed" x-text="item.reason"></p>
                            </div>
                        </div>

                        <!-- Date Footer -->
                        <div class="pt-1 text-[11px] font-semibold text-slate-500" x-text="item.date_formatted"></div>
                    </div>
                </template>
            </div>

            <!-- Professional Empty State -->
            <div x-show="filteredItems.length === 0" class="bg-white border border-slate-200/90 rounded-3xl p-12 text-center space-y-4 shadow-xs">
                <div class="w-16 h-16 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-slate-900">Belum ada pengajuan.</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">Pengajuan izin maupun sakit akan muncul di sini.</p>
                </div>
            </div>
        </div>

        <!-- 4. RIGHT SLIDE-OVER REVIEW DRAWER (WITH EMBEDDED PDF & IMAGE VIEWER) -->
        <div x-show="drawerOpen"
            x-transition:enter="transition-opacity ease-linear duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-50 flex justify-end"
            style="display: none;"
            @click="closeDrawer()">

            <!-- Drawer Container Panel (Expanded to max-w-xl for optimal Document & Image Viewing) -->
            <div x-show="drawerOpen"
                x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="w-full max-w-xl bg-white h-full shadow-2xl flex flex-col justify-between p-6 sm:p-7 overflow-y-auto"
                @click.stop>

                <div class="space-y-6">
                    <!-- Drawer Header: Title & Close Button -->
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">File Review</h2>
                        <button type="button" @click="closeDrawer()" class="p-2 text-slate-400 hover:text-slate-700 rounded-full hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <template x-if="selectedItem">
                        <div class="space-y-6">
                            <!-- 1. Profile Header Box Inside Drawer -->
                            <div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-5 text-center space-y-3">
                                <div class="w-20 h-20 rounded-full bg-slate-200 border-2 border-slate-300 flex items-center justify-center text-slate-700 mx-auto overflow-hidden shadow-xs">
                                    <template x-if="selectedItem.photo">
                                        <img :src="selectedItem.photo" :alt="selectedItem.name" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedItem.photo">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </template>
                                </div>

                                <div>
                                    <h3 class="text-lg font-extrabold text-slate-900 leading-tight" x-text="selectedItem.name"></h3>
                                    <p class="text-xs text-slate-600 font-semibold mt-0.5" x-text="selectedItem.university + ' - ' + selectedItem.division"></p>
                                </div>

                                <!-- Status Badge inside Profile Box -->
                                <div>
                                    <span x-show="selectedItem.status === 'pending'" class="px-4 py-1 text-xs font-bold text-[#9C6ADE] bg-[#F3E8FF] rounded-full inline-block">
                                        Menunggu
                                    </span>
                                    <span x-show="selectedItem.status === 'approved'" class="px-4 py-1 text-xs font-bold text-[#276749] bg-[#C6F6D5] rounded-full inline-block">
                                        Disetujui
                                    </span>
                                    <span x-show="selectedItem.status === 'rejected'" class="px-4 py-1 text-xs font-bold text-[#9B2C2C] bg-[#FED7D7] rounded-full inline-block">
                                        Ditolak
                                    </span>
                                </div>
                            </div>

                            <!-- 2. Jenis Pengajuan & Tanggal -->
                            <div class="flex items-center justify-between px-1">
                                <span class="text-sm font-extrabold text-slate-900" x-text="selectedItem.type"></span>
                                <span class="text-xs font-semibold text-slate-500 flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span x-text="selectedItem.date_formatted"></span>
                                </span>
                            </div>

                            <!-- 3. Alasan Pengajuan -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-slate-700">Alasan</label>
                                <p class="text-xs text-slate-700 leading-relaxed font-semibold bg-slate-50 p-4 rounded-2xl border border-slate-200/80" x-text="selectedItem.reason"></p>
                            </div>

                            <!-- 4. FILE REVIEW (AREA PREVIEW UTAMA REAL-TIME PDF & IMAGE VIEWER) -->
                            <div class="space-y-2">
                                <div class="flex items-center justify-between px-1">
                                    <label class="block text-xs font-extrabold text-slate-900 uppercase tracking-wider">FILE REVIEW</label>
                                    <template x-if="selectedItem?.attachment_path">
                                        <a :href="selectedItem.attachment_path" target="_blank" class="text-[11px] font-bold text-[#00A2E9] hover:underline flex items-center space-x-1">
                                            <span>Buka Tab Baru</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    </template>
                                </div>

                                <!-- Preview Area Box (Tinggi Tetap ~500px, Background Putih, Scrollable) -->
                                <div class="bg-white border border-slate-300 rounded-2xl overflow-hidden shadow-2xs flex flex-col justify-between" style="height: 480px;">
                                    
                                    <!-- Preview Display Content Container -->
                                    <div class="flex-1 overflow-auto bg-slate-100/50 p-2 flex items-center justify-center relative">
                                        <template x-if="selectedItem?.attachment_path">
                                            <div class="w-full h-full flex items-center justify-center overflow-auto">
                                                
                                                <!-- Case A: File PDF Viewer Inline (Membaca seluruh halaman PDF) -->
                                                <template x-if="isPdf(selectedItem.attachment_path)">
                                                    <div class="w-full h-full flex flex-col items-center justify-center transition-transform duration-200 origin-top"
                                                         :style="`transform: scale(${zoomLevel / 100});`">
                                                        <iframe :src="selectedItem.attachment_path + '#toolbar=1&navpanes=0&scrollbar=1'" 
                                                                class="w-full h-full border-0 rounded-xl bg-white shadow-xs"></iframe>
                                                    </div>
                                                </template>

                                                <!-- Case B: File Gambar Viewer Inline (JPG, JPEG, PNG, WEBP) -->
                                                <template x-if="isImage(selectedItem.attachment_path)">
                                                    <div class="w-full h-full flex items-center justify-center overflow-auto p-2">
                                                        <img :src="selectedItem.attachment_path" 
                                                             :alt="selectedItem.attachment_name"
                                                             class="max-w-full max-h-full object-contain rounded-lg transition-transform duration-200 shadow-xs"
                                                             :style="`transform: scale(${zoomLevel / 100}); transform-origin: center center;`" />
                                                    </div>
                                                </template>

                                                <!-- Case C: File Tipe Lain (Docx / Zip Fallback) -->
                                                <template x-if="!isPdf(selectedItem.attachment_path) && !isImage(selectedItem.attachment_path)">
                                                    <div class="p-6 text-center space-y-3">
                                                        <div class="w-12 h-12 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center mx-auto">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                            </svg>
                                                        </div>
                                                        <span class="text-xs font-bold text-slate-800 block truncate max-w-xs" x-text="selectedItem.attachment_name"></span>
                                                        <a :href="selectedItem.attachment_path" download class="inline-flex items-center space-x-2 px-4 py-2 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900 transition">
                                                            <span>Unduh Lampiran</span>
                                                        </a>
                                                    </div>
                                                </template>

                                            </div>
                                        </template>

                                        <!-- Case D: Belum/Tidak Ada Lampiran -->
                                        <template x-if="!selectedItem?.attachment_path">
                                            <div class="text-center p-6 space-y-2">
                                                <svg class="w-10 h-10 text-slate-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <p class="text-xs font-bold text-slate-400">Peserta tidak mengunggah file lampiran.</p>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- PDF / Image Toolbar Bar (Zoom In, Zoom Out, Reset, Format Badge) -->
                                    <template x-if="selectedItem?.attachment_path">
                                        <div class="bg-slate-200/90 border-t border-slate-300/80 px-4 py-2.5 flex items-center justify-between text-xs text-slate-700 font-bold shrink-0">
                                            
                                            <!-- Format Info Badge -->
                                            <div class="flex items-center space-x-2">
                                                <template x-if="isPdf(selectedItem.attachment_path)">
                                                    <span class="text-[11px] font-bold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200 shadow-2xs flex items-center space-x-1">
                                                        <span>📄</span>
                                                        <span>Dokumen PDF</span>
                                                    </span>
                                                </template>
                                                <template x-if="isImage(selectedItem.attachment_path)">
                                                    <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200 shadow-2xs flex items-center space-x-1">
                                                        <span>🖼️</span>
                                                        <span>Lampiran Gambar</span>
                                                    </span>
                                                </template>
                                            </div>

                                            <!-- Zoom In / Zoom Out Toolbar Controls -->
                                            <div class="flex items-center space-x-1 bg-white border border-slate-300/70 rounded-xl p-1 shadow-2xs">
                                                <!-- Zoom Out (-) Button -->
                                                <button type="button" @click="zoomOut()" :disabled="zoomLevel <= 50"
                                                    class="p-1 rounded-lg hover:bg-slate-100 text-slate-700 disabled:opacity-30 disabled:cursor-not-allowed transition cursor-pointer" title="Zoom Out (-)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                                                    </svg>
                                                </button>

                                                <!-- Zoom Percentage Level -->
                                                <span class="text-[11px] font-extrabold text-slate-800 px-2 min-w-[42px] text-center select-none" x-text="zoomLevel + '%'"></span>

                                                <!-- Zoom In (+) Button -->
                                                <button type="button" @click="zoomIn()" :disabled="zoomLevel >= 250"
                                                    class="p-1 rounded-lg hover:bg-slate-100 text-slate-700 disabled:opacity-30 disabled:cursor-not-allowed transition cursor-pointer" title="Zoom In (+)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                                    </svg>
                                                </button>

                                                <!-- Reset Zoom Button -->
                                                <button type="button" @click="resetZoom()"
                                                    class="p-1 rounded-lg hover:bg-slate-100 text-slate-600 hover:text-slate-900 transition cursor-pointer text-[10px] font-bold px-1.5" title="Reset Zoom">
                                                    Reset
                                                </button>
                                            </div>

                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- 5. Catatan Admin Textarea (Hidden for Monitoring Role - Read Only) -->
                            @if(!auth()->user()?->isMonitoring())
                                <div class="space-y-1.5 pt-1">
                                    <label class="block text-xs font-bold text-slate-700">Catatan admin (Opsional)</label>
                                    <textarea x-model="adminNote" rows="3" placeholder="Tuliskan catatan untuk peserta..."
                                        class="w-full p-3.5 bg-slate-100/90 border border-slate-200/80 rounded-2xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs resize-none"></textarea>
                                </div>
                            @endif
                        </div>
                    </template>
                </div>

                <!-- 6. Action Buttons: TERIMA (Green) & TOLAK (Red) (Hidden for Monitoring Role - Read Only) -->
                @if(!auth()->user()?->isMonitoring())
                    <div class="pt-6 border-t border-slate-100 flex items-center space-x-3">
                        <button type="button"
                            @click="submitDecision('approve')"
                            :disabled="isSubmitting"
                            class="flex-1 py-3.5 px-4 bg-[#38A169] hover:bg-emerald-600 active:scale-[0.99] text-white font-extrabold rounded-2xl text-xs tracking-wider shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4 stroke-[3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>TERIMA</span>
                        </button>

                        <button type="button"
                            @click="submitDecision('reject')"
                            :disabled="isSubmitting"
                            class="flex-1 py-3.5 px-4 bg-[#E53E3E] hover:bg-rose-600 active:scale-[0.99] text-white font-extrabold rounded-2xl text-xs tracking-wider shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer flex items-center justify-center space-x-2">
                            <svg class="w-4 h-4 stroke-[3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span>TOLAK</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>

    </div>
</x-app-layout>
