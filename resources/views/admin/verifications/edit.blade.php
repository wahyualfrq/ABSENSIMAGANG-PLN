<x-app-layout title="Edit Data Peserta - SIMAGANG PLN">

    <div class="space-y-6 font-sans" x-data="{ rejectModalOpen: false }">
        
        <!-- 1. HEADER (← Kembali ke daftar) -->
        <div>
            <a href="{{ route('verifications.index') }}" 
               class="inline-flex items-center space-x-2 text-xs font-bold text-slate-800 hover:text-[#00A2E9] transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke daftar</span>
            </a>
        </div>

        <!-- 2. INFORMASI PESERTA (TOP PROFILE CARD) -->
        <div class="bg-[#CDD1D6] border border-slate-300/60 rounded-3xl p-6 sm:p-7 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <!-- Left Info: Avatar + Name + University & Major -->
            <div class="flex items-center space-x-5">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-slate-300 border-2 border-slate-400 flex items-center justify-center text-slate-700 shrink-0 overflow-hidden shadow-xs">
                    @if($participant->faceEnrollment?->photo_path)
                        <img src="{{ asset('storage/' . $participant->faceEnrollment->photo_path) }}" alt="{{ $participant->name }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-12 h-12 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    @endif
                </div>

                <div class="space-y-1">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $participant->name }}</h2>
                    <p class="text-xs sm:text-sm font-bold text-slate-700">
                        {{ $participant->university->name ?? '-' }} - {{ $participant->study_program ?? '-' }}
                    </p>
                </div>
            </div>

            <!-- Right Info Box: Status Badge & Tanggal Pengajuan -->
            <div class="bg-slate-300/70 border border-slate-400/40 rounded-2xl p-4 sm:p-5 space-y-2.5 w-full sm:w-auto shrink-0">
                <div class="flex items-center justify-between sm:justify-start space-x-6 text-xs">
                    <span class="font-bold text-slate-700">Status</span>
                    @php
                        $st = strtolower($participant->status);
                    @endphp
                    @if ($st === 'pending')
                        <span class="px-3.5 py-1 text-xs font-bold rounded-full bg-[#FEFCBF] text-[#744210]">
                            Belum divalidasi
                        </span>
                    @elseif ($st === 'verified' || $st === 'active')
                        <span class="px-3.5 py-1 text-xs font-bold rounded-full bg-[#C6F6D5] text-[#22543D]">
                            Divalidasi
                        </span>
                    @elseif ($st === 'rejected')
                        <span class="px-3.5 py-1 text-xs font-bold rounded-full bg-[#FED7D7] text-[#742A2A]">
                            Ditolak
                        </span>
                    @else
                        <span class="px-3.5 py-1 text-xs font-bold rounded-full bg-slate-200 text-slate-800">
                            {{ ucfirst($st) }}
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between sm:justify-start space-x-6 text-xs">
                    <span class="font-bold text-slate-700">Tanggal Pengajuan</span>
                    <span class="font-bold text-slate-800 flex items-center space-x-1">
                        <span>📅</span>
                        <span>{{ $participant->created_at ? $participant->created_at->translatedFormat('d F Y') : '-' }}</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- 3. SELURUH FORM DATA PESERTA & ACTION BUTTONS AT THE BOTTOM -->
        <div class="bg-[#CDD1D6] border border-slate-300/60 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xs">
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Peserta Magang</h2>

            <form id="edit-participant-form" method="POST" action="{{ route('participants.update', $participant->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Form Fields 2-Column Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                    
                    <!-- Row 1 Left: Nomor Identitas Diri (NIK) -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Nomor Identitas Diri (NIK)</label>
                        <input type="text" name="nik" value="{{ old('nik', $participant->nik) }}" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                        @error('nik')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 1 Right: Jenis Kelamin -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Jenis Kelamin</label>
                        <select name="gender" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                            <option value="Laki-laki" {{ old('gender', $participant->gender) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('gender', $participant->gender) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 2 Left: Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $participant->name) }}" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                        @error('name')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 2 Right: No Handphone -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">No Handphone</label>
                        <input type="text" name="phone" value="{{ old('phone', $participant->phone) }}" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                        @error('phone')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 3 Left: Asal Universitas -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Asal Universitas</label>
                        <input type="text" name="university_name" value="{{ old('university_name', $participant->university->name ?? '') }}" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                        @error('university_name')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 3 Right: Program Studi -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Program Studi</label>
                        <input type="text" name="study_program" value="{{ old('study_program', $participant->study_program) }}" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                        @error('study_program')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 4 Left: Divisi Penempatan -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Divisi Penempatan</label>
                        <select name="division_id" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs appearance-none cursor-pointer">
                            @foreach ($divisions as $div)
                                <option value="{{ $div->id }}" {{ old('division_id', $participant->division_id) == $div->id ? 'selected' : '' }}>
                                    {{ $div->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('division_id')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 4 Right: Mentor -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Mentor</label>
                        <input type="text" name="mentor_name" value="{{ old('mentor_name', $participant->mentor_name) }}" required
                            class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs">
                        @error('mentor_name')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 5 Left: Tanggal Mulai -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Tanggal Mulai</label>
                        <div class="relative">
                            <input type="date" name="start_date" value="{{ old('start_date', $participant->start_date ? $participant->start_date->format('Y-m-d') : '') }}" required
                                class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs cursor-pointer">
                        </div>
                        @error('start_date')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Row 5 Right: Tanggal Selesai -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Tanggal Selesai</label>
                        <div class="relative">
                            <input type="date" name="end_date" value="{{ old('end_date', $participant->end_date ? $participant->end_date->format('Y-m-d') : '') }}" required
                                class="w-full px-4 py-3 bg-slate-200/90 border border-slate-300/80 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-pln-blue focus:bg-white transition-all shadow-2xs cursor-pointer">
                        </div>
                        @error('end_date')
                            <p class="text-rose-600 text-[11px] font-bold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </form>

            <!-- 4. ACTION BUTTONS AT THE VERY BOTTOM OF THE FORM (AFTER ALL FIELDS) -->
            <div class="pt-6 mt-6 border-t border-slate-400/30 flex flex-col sm:flex-row items-center justify-between gap-4">
                
                <!-- [KIRI / ALIGN LEFT]: BUTTON "TOLAK" (MENOLAK VALIDASI AKUN PESERTA MAGANG) -->
                <div>
                    @if (strtolower($participant->status) === 'pending')
                        <button type="button" @click="rejectModalOpen = true"
                            class="px-6 py-3 rounded-2xl bg-rose-100 hover:bg-rose-200 text-rose-700 border border-rose-300 font-bold text-xs flex items-center space-x-2 transition cursor-pointer shadow-2xs">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Tolak</span>
                        </button>
                    @else
                        <button type="button" disabled
                            class="px-6 py-3 rounded-2xl bg-slate-200 text-slate-400 border border-slate-300 font-bold text-xs flex items-center space-x-2 opacity-50 cursor-not-allowed">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Tolak</span>
                        </button>
                    @endif
                </div>

                <!-- [KANAN / ALIGN RIGHT]: SIMPAN PERUBAHAN DAN DI SAMPING KANANNYA VALIDASI PENGAJUAN -->
                <div class="flex flex-wrap items-center justify-end gap-3">
                    
                    <!-- 1. SIMPAN PERUBAHAN -->
                    <button type="submit" form="edit-participant-form"
                        class="px-6 py-3 rounded-2xl bg-[#CDD1D6] hover:bg-slate-300 border border-slate-400 text-slate-900 font-extrabold text-xs flex items-center space-x-2 transition shadow-2xs cursor-pointer">
                        <svg class="w-4 h-4 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>

                    <!-- 2. VALIDASI PENGAJUAN (DI SAMPING KANAN SIMPAN PERUBAHAN) -->
                    @if (strtolower($participant->status) === 'pending')
                        <form method="POST" action="{{ route('verifications.verify', $participant->id) }}" class="inline">
                            @csrf
                            <input type="hidden" name="action" value="approve">
                            <button type="submit"
                                class="px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs flex items-center space-x-2 transition shadow-2xs cursor-pointer">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Validasi Pengajuan</span>
                            </button>
                        </form>
                    @else
                        <button type="button" disabled
                            class="px-6 py-3 rounded-2xl bg-slate-200 text-slate-400 border border-slate-300 font-bold text-xs flex items-center space-x-2 opacity-50 cursor-not-allowed">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Validasi Pengajuan</span>
                        </button>
                    @endif

                </div>
            </div>
        </div>

        <!-- TOLAK CONFIRMATION MODAL -->
        <div x-show="rejectModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-50 flex items-center justify-center p-4"
            style="display: none;"
            @click="rejectModalOpen = false">

            <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl space-y-5 relative border border-slate-100 text-left" @click.stop>
                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Tolak Pengajuan Akun?</h2>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Anda akan menolak pengajuan akun untuk peserta <span class="font-bold text-slate-900">{{ $participant->name }}</span>.
                </p>

                <form method="POST" action="{{ route('verifications.verify', $participant->id) }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="action" value="reject">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Penolakan (Opsional)</label>
                        <textarea name="rejection_reason" rows="3" placeholder="Masukkan alasan penolakan..."
                            class="w-full p-3 bg-slate-100 border border-slate-200 rounded-2xl text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:bg-white transition-all"></textarea>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-2">
                        <button type="button" @click="rejectModalOpen = false"
                            class="px-5 py-2.5 rounded-2xl bg-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-300 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-6 py-2.5 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs transition cursor-pointer shadow-sm">
                            Ya, Tolak Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
