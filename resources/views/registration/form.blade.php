<x-guest-layout>
    <x-slot name="title">Daftar Peserta Magang - SIMAGANG PLN</x-slot>

    <div class="w-full max-w-lg mx-auto my-4 sm:my-6 px-2" x-data="registrationForm()">

        <!-- Progress Registration Indicator (Step 1: Registration Active) -->
        <x-registration-progress :currentStep="1" />

        <!-- Form Card Container -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">

            <!-- Card Header Title -->
            <div class="border-b border-slate-100 pb-4">
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar peserta magang</h1>
                <p class="text-xs text-slate-500 mt-1">Lengkapi data diri Anda di bawah ini dengan akurat untuk pendaftaran magang PLN</p>
            </div>

            <!-- Global Error Banner (If Any) -->
            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                    <div class="font-bold flex items-center space-x-1">
                        <span>⚠️ Terjadi kesalahan pengisian data:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 pl-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register.store') }}" @submit="isSubmitting = true" class="space-y-4">
                @csrf

                <!-- 1. NIK -->
                <div>
                    <label for="nik" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        NIK <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required
                        inputmode="numeric" maxlength="16" minlength="16" pattern="[0-9]{16}" placeholder="Masukkan NIK (16 digit)"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('nik') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('nik')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 2. Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap sesuai KTP/KTM"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('name') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('name')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 3. Asal Universitas (Text Input) -->
                <div>
                    <label for="university_input" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Asal Universitas <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="university_input" name="university_name_display" value="{{ old('university_name_display') }}" required
                        placeholder="Masukkan nama Perguruan Tinggi"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('university_id') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror"
                        @input="syncUniversityId($event.target.value)"
                        list="university_list">
                    <datalist id="university_list">
                        @foreach ($universities as $uni)
                            <option value="{{ $uni->name }}"></option>
                        @endforeach
                    </datalist>
                    <input type="hidden" name="university_id" id="university_id" x-model="universityId">
                    @error('university_id')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 4. NIM / NPM -->
                <div>
                    <label for="nim" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        NIM / NPM <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required
                        inputmode="numeric" placeholder="Masukkan NIM / NPM mahasiswa"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('nim') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('nim')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 5. Program Studi -->
                <div>
                    <label for="study_program" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Program Studi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="study_program" name="study_program" value="{{ old('study_program') }}" required placeholder="Contoh: Teknik Informatika / Elektro"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('study_program') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('study_program')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 6. No HP -->
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        No HP <span class="text-rose-500">*</span>
                    </label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                        inputmode="tel" placeholder="Contoh: 081234567890"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('phone') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('phone')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 7. Divisi Penempatan -->
                <div>
                    <label for="division_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Divisi Penempatan <span class="text-rose-500">*</span>
                    </label>
                    <select id="division_id" name="division_id" required
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('division_id') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                        <option value="" disabled {{ old('division_id') ? '' : 'selected' }}>Pilih Divisi Penempatan PLN</option>
                        @foreach ($divisions as $div)
                            <option value="{{ $div->id }}" {{ old('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                        @endforeach
                    </select>
                    @error('division_id')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 8. Lokasi Penempatan -->
                <div>
                    <label for="location_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Lokasi Penempatan <span class="text-rose-500">*</span>
                    </label>
                    <select id="location_id" name="location_id" required
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('location_id') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                        <option value="" disabled {{ old('location_id') ? '' : 'selected' }}>Pilih Lokasi Kantor Penempatan</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                    @error('location_id')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 9. Mentor -->
                <div>
                    <label for="mentor_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Mentor <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="mentor_name" name="mentor_name" value="{{ old('mentor_name') }}" required placeholder="Masukkan nama mentor / pembimbing di PLN"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('mentor_name') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('mentor_name')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 10. Tanggal mulai -->
                <div>
                    <label for="start_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tanggal mulai <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('start_date') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('start_date')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- 11. Tanggal selesai -->
                <div>
                    <label for="end_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tanggal selesai <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:ring-pln-blue focus:bg-white focus:outline-none transition @error('end_date') border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400 @else border-slate-200 bg-slate-50 @enderror">
                    @error('end_date')
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️ {{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <!-- Primary Submit Button ("Berikutnya") -->
                <div class="pt-4">
                    <button type="submit" :disabled="isSubmitting"
                        class="w-full py-3.5 px-6 bg-slate-200 hover:bg-slate-300 active:bg-slate-400 text-slate-900 font-bold rounded-2xl text-sm sm:text-base flex items-center justify-center space-x-2 border border-slate-300/80 transition-all duration-200 shadow-sm active:scale-98 focus:ring-2 focus:ring-pln-blue focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                        <template x-if="!isSubmitting">
                            <span class="flex items-center space-x-2">
                                <span>Berikutnya</span>
                                <svg class="w-4 h-4 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="flex items-center space-x-2">
                                <svg class="animate-spin h-4 w-4 text-slate-800" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Memproses...</span>
                            </span>
                        </template>
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
        function registrationForm() {
            return {
                isSubmitting: false,
                universityId: '{{ old('university_id', $universities->first()?->id ?? 1) }}',
                universitiesMap: {
                    @foreach($universities as $uni)
                        "{{ addslashes($uni->name) }}": "{{ $uni->id }}",
                    @endforeach
                },
                syncUniversityId(val) {
                    if (this.universitiesMap[val]) {
                        this.universityId = this.universitiesMap[val];
                    } else {
                        this.universityId = '{{ $universities->first()?->id ?? 1 }}';
                    }
                }
            }
        }
    </script>
</x-guest-layout>
