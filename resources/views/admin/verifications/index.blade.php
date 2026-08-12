<x-app-layout title="Data Konfirmasi Akun - SIMAGANG PLN">

    <!-- Main Content Workspace Container with Alpine.js Modal States -->
    <div class="space-y-6 font-sans"
        x-data="{
            deleteModalOpen: false,
            selectedItem: null,
            
            toastVisible: {{ session('success') ? 'true' : 'false' }},
            toastMessage: '{{ session('success') ?? '' }}',

            openDeleteModal(item) {
                this.selectedItem = item;
                this.deleteModalOpen = true;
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

        <!-- 1. PAGE TITLE & 3 STATISTIC CARDS (MATCHING ADMIN WIREFRAME EXACTLY) -->
        <div class="space-y-5">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Data Konfirmasi Akun</h1>

            <!-- 3 Statistic Cards Grid (Desktop: 3 cols, Tablet: 3 cols, Mobile: 1 col stacked) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                <!-- Card 1: Divalidasi -->
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-2xs flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-xs font-bold text-slate-600 block">Divalidasi</span>
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 block leading-none">{{ $validatedCount ?? 0 }}</span>
                    </div>
                </div>

                <!-- Card 2: Menunggu Validasi -->
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-2xs flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-xs font-bold text-slate-600 block">Menunggu Validasi</span>
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 block leading-none">{{ $pendingCount ?? 0 }}</span>
                    </div>
                </div>

                <!-- Card 3: Ditolak -->
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-2xs flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-black shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <span class="text-xs font-bold text-slate-600 block">Ditolak</span>
                        <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 block leading-none">{{ $rejectedCount ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- 2. CONTROL BAR BELOW CARDS: SEARCH INPUT + STATUS DROPDOWN -->
            <form method="GET" action="{{ route('verifications.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <!-- Search Input Box (Search ...) -->
                <div class="relative w-full sm:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ..."
                        class="w-full py-2.5 pl-10 pr-4 bg-white border border-slate-300/80 rounded-2xl text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                </div>

                <!-- Status Filter Dropdown (Semua status, Menunggu Validasi, Divalidasi, Ditolak) -->
                <div class="relative w-full sm:w-52">
                    <select name="status" onchange="this.form.submit()"
                        class="w-full py-2.5 pl-4 pr-10 bg-white border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                        <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Validasi</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Divalidasi</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                @if(request('search') || (request('status') && request('status') !== 'all'))
                    <a href="{{ route('verifications.index') }}" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-2xl transition text-center shrink-0">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>

        <!-- 3. TABLE CONTAINER CARD (GREY CARD CONTAINER MATCHING ADMIN WIREFRAME) -->
        <div class="bg-[#CDD1D6] border border-slate-300/60 rounded-3xl p-5 sm:p-6 shadow-2xs space-y-6">
            <!-- Responsive Table Wrapper -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-800 border-collapse">
                    <!-- Table Header -->
                    <thead>
                        <tr class="text-xs font-extrabold text-slate-900 border-b border-slate-400/50 pb-2">
                            <th class="py-3.5 px-3 w-64">Peserta</th>
                            <th class="py-3.5 px-3 w-64">Universitas</th>
                            <th class="py-3.5 px-3 w-52">Prodi</th>
                            <th class="py-3.5 px-3 w-40">Status</th>
                            @if(!auth()->user()?->isMonitoring())
                                <th class="py-3.5 px-3 text-right w-24">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="divide-y divide-slate-400/30 text-xs font-semibold">
                        @if (isset($participants) && $participants->count() > 0)
                            @foreach ($participants as $p)
                                @php
                                    $itemJson = json_encode([
                                        'id' => $p->id,
                                        'name' => $p->name ?? 'Peserta Magang',
                                    ]);
                                @endphp
                                <tr class="hover:bg-slate-300/40 transition-colors duration-150">
                                    <!-- Foto & Nama Peserta -->
                                    <td class="py-3.5 px-3 font-bold text-slate-900 whitespace-nowrap">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-300 border border-slate-400 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden shadow-2xs">
                                                @if($p->faceEnrollment?->photo_path)
                                                    <img src="{{ asset('storage/' . $p->faceEnrollment->photo_path) }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                    </svg>
                                                @endif
                                            </div>
                                            <span class="truncate max-w-[180px]">{{ $p->name }}</span>
                                        </div>
                                    </td>

                                    <!-- Universitas -->
                                    <td class="py-3.5 px-3 text-slate-800 font-semibold whitespace-nowrap">
                                        {{ $p->university->name ?? '-' }}
                                    </td>

                                    <!-- Program Studi (Prodi) -->
                                    <td class="py-3.5 px-3 text-slate-800 font-semibold whitespace-nowrap">
                                        {{ $p->study_program ?? '-' }}
                                    </td>

                                    <!-- Status Badge (Kuning for Belum divalidasi, Hijau for Divalidasi, Merah for Ditolak) -->
                                    <td class="py-3.5 px-3 whitespace-nowrap">
                                        @php
                                            $st = strtolower($p->status);
                                        @endphp
                                        @if ($st === 'pending')
                                            <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-[#FEFCBF] text-[#744210]">
                                                Belum divalidasi
                                            </span>
                                        @elseif ($st === 'verified' || $st === 'active')
                                            <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-[#C6F6D5] text-[#22543D]">
                                                Divalidasi
                                            </span>
                                        @elseif ($st === 'rejected')
                                            <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-[#FED7D7] text-[#742A2A]">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3.5 py-1 text-xs font-bold rounded-full bg-slate-200 text-slate-800">
                                                {{ ucfirst($st) }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Column Aksi: Edit & Delete (Shown for Admin Role) -->
                                    @if(!auth()->user()?->isMonitoring())
                                        <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                            <div class="flex items-center justify-end space-x-2">
                                                <!-- ✏️ Edit Button -->
                                                <a href="{{ route('verifications.edit', $p->id) }}"
                                                    class="p-2 rounded-xl bg-white border border-slate-300 text-slate-700 hover:text-[#00A2E9] hover:border-[#00A2E9] transition shadow-2xs cursor-pointer flex items-center justify-center" title="Edit Data Peserta">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                    </svg>
                                                </a>

                                                <!-- 🗑 Delete Button -->
                                                <button type="button" @click='openDeleteModal({{ $itemJson }})'
                                                    class="p-2 rounded-xl bg-white border border-slate-300 text-rose-600 hover:bg-rose-50 hover:border-rose-400 transition shadow-2xs cursor-pointer flex items-center justify-center" title="Hapus Peserta">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        @else
                            <!-- Empty State: Belum ada peserta -->
                            <tr>
                                <td colspan="{{ auth()->user()?->isMonitoring() ? 4 : 5 }}" class="py-12 text-center text-slate-600 font-medium">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        <span class="text-xs sm:text-sm font-bold text-slate-800">Belum ada peserta yang melakukan registrasi.</span>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- 4. REAL DATABASE PAGINATION -->
            @if (isset($participants) && $participants->hasPages())
                <div class="flex items-center justify-end space-x-2 pt-2 pb-1 font-sans">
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

        <!-- DELETE CONFIRMATION MODAL (SHOWN ONLY FOR ADMIN) -->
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
                                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Hapus Data Konfirmasi Pengajuan Akun ?</h2>
                                <p class="text-xs text-slate-500 leading-relaxed max-w-xs mx-auto">
                                    Data <span class="font-bold text-slate-800" x-text="selectedItem.name"></span> akan dihapus permanen dari sistem.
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
        @endif

    </div>
</x-app-layout>
