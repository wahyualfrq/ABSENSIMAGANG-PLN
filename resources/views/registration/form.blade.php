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
            </div>

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register.store') }}" @submit="handleSubmit($event)" class="space-y-4" novalidate>
                @csrf

                <!-- 1. IDENTITAS DIRI (Dropdown + Number Input in 1 Row) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Identitas Diri <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-3 gap-2">
                        <!-- Left Dropdown: Identity Type -->
                        <div class="col-span-1 relative">
                            <select id="identity_type" x-model="identityType" @change="touch('nik')"
                                class="w-full h-full px-3 py-3 border rounded-xl text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:outline-none transition appearance-none bg-slate-50 hover:bg-slate-100 pr-7 cursor-pointer border-slate-200 focus:ring-pln-blue">
                                <option value="ktp">KTP</option>
                                <option value="nim">NIM / NPM</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Right Input: Identity Number -->
                        <div class="col-span-2">
                            <input type="text" id="nik" name="nik"
                                x-model="formData.nik"
                                @input="touch('nik')"
                                @blur="touch('nik')"
                                inputmode="numeric"
                                :maxlength="identityType === 'ktp' ? 16 : 30"
                                :placeholder="identityType === 'ktp' ? 'Masukkan nomor NIK' : 'Masukkan nomor NIM/NPM'"
                                class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:outline-none transition"
                                :class="getNikError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.nik && formData.nik ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                        </div>
                    </div>
                    <template x-if="getNikError()">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️</span>
                            <span x-text="getNikError()"></span>
                        </p>
                    </template>
                </div>

                <!-- 2 & 3. NAMA LENGKAP & JENIS KELAMIN (2 Columns in 1 Row) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Left Column: Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="name" name="name"
                            x-model="formData.name"
                            @input="touch('name')"
                            @blur="touch('name')"
                            placeholder="Masukkan nama lengkap"
                            class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:outline-none transition"
                            :class="getNameError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.name && formData.name ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                        <template x-if="getNameError()">
                            <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span x-text="getNameError()"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Right Column: Jenis Kelamin -->
                    <div>
                        <label for="gender" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="gender" name="gender"
                                x-model="formData.gender"
                                @change="touch('gender')"
                                @blur="touch('gender')"
                                class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:outline-none transition appearance-none bg-slate-50 hover:bg-slate-100 pr-10 cursor-pointer"
                                :class="getGenderError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.gender && formData.gender ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                                <option value="" disabled selected>Pilih jenis kelamin</option>
                                <option value="Perempuan">Perempuan</option>
                                <option value="Laki-laki">Laki-laki</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        <template x-if="getGenderError()">
                            <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span x-text="getGenderError()"></span>
                            </p>
                        </template>
                    </div>
                </div>

                <!-- 4. ASAL UNIVERSITAS -->
                <div>
                    <label for="university_input" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Asal Universitas <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="university_input" name="university_name_display"
                        x-model="formData.university_name_display"
                        @input="touch('university_name_display'); syncUniversityId($event.target.value)"
                        @blur="touch('university_name_display')"
                        placeholder="Masukkan nama universitas"
                        list="university_list"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:outline-none transition bg-slate-50 focus:bg-white"
                        :class="getUniversityError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.university_name_display && formData.university_name_display ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                    <datalist id="university_list">
                        @foreach ($universities as $uni)
                            <option value="{{ $uni->name }}"></option>
                        @endforeach
                    </datalist>
                    <input type="hidden" name="university_id" id="university_id" x-model="formData.university_id">
                    <template x-if="getUniversityError()">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️</span>
                            <span x-text="getUniversityError()"></span>
                        </p>
                    </template>
                </div>

                <!-- 5. PROGRAM STUDI -->
                <div>
                    <label for="study_program" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Program Studi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="study_program" name="study_program"
                        x-model="formData.study_program"
                        @input="touch('study_program')"
                        @blur="touch('study_program')"
                        placeholder="Masukkan program studi"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:outline-none transition bg-slate-50 focus:bg-white"
                        :class="getStudyProgramError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.study_program && formData.study_program ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                    <template x-if="getStudyProgramError()">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️</span>
                            <span x-text="getStudyProgramError()"></span>
                        </p>
                    </template>
                </div>

                <!-- 6. NO HP -->
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        No HP <span class="text-rose-500">*</span>
                    </label>
                    <input type="tel" id="phone" name="phone"
                        x-model="formData.phone"
                        @input="touch('phone')"
                        @blur="touch('phone')"
                        inputmode="tel" maxlength="15" placeholder="Masukkan nomor handphone aktif"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:outline-none transition bg-slate-50 focus:bg-white"
                        :class="getPhoneError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.phone && formData.phone ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                    <template x-if="getPhoneError()">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️</span>
                            <span x-text="getPhoneError()"></span>
                        </p>
                    </template>
                </div>

                <!-- 7. DIVISI PENEMPATAN -->
                <div>
                    <label for="division_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Divisi Penempatan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <select id="division_id" name="division_id"
                            x-model="formData.division_id"
                            @change="touch('division_id')"
                            @blur="touch('division_id')"
                            class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:outline-none transition appearance-none bg-slate-50 hover:bg-slate-100 pr-10 cursor-pointer"
                            :class="getDivisionError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.division_id && formData.division_id ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                            <option value="" disabled selected>Pilih divisi penempatan</option>
                            @foreach ($divisions as $div)
                                <option value="{{ $div->id }}">{{ $div->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    <template x-if="getDivisionError()">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️</span>
                            <span x-text="getDivisionError()"></span>
                        </p>
                    </template>
                </div>

                <!-- Hidden Input for Location ID (Pre-set) -->
                <input type="hidden" name="location_id" x-model="formData.location_id">

                <!-- 8. MENTOR -->
                <div>
                    <label for="mentor_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Mentor <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="mentor_name" name="mentor_name"
                        x-model="formData.mentor_name"
                        @input="touch('mentor_name')"
                        @blur="touch('mentor_name')"
                        placeholder="Masukkan nama mentor"
                        class="w-full px-4 py-3 border rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:ring-2 focus:outline-none transition bg-slate-50 focus:bg-white"
                        :class="getMentorError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.mentor_name && formData.mentor_name ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                    <template x-if="getMentorError()">
                        <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                            <span>⚠️</span>
                            <span x-text="getMentorError()"></span>
                        </p>
                    </template>
                </div>

                <!-- 9. PERIODE MAGANG (Tanggal Mulai & Tanggal Selesai in 2 Columns) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Tanggal Mulai -->
                    <div>
                        <label for="start_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tanggal mulai <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="start_date" name="start_date"
                            x-model="formData.start_date"
                            @change="touch('start_date')"
                            @blur="touch('start_date')"
                            class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:outline-none transition bg-slate-50 focus:bg-white cursor-pointer"
                            :class="getStartDateError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.start_date && formData.start_date ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                        <template x-if="getStartDateError()">
                            <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span x-text="getStartDateError()"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Tanggal Selesai -->
                    <div>
                        <label for="end_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tanggal selesai <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" id="end_date" name="end_date"
                            x-model="formData.end_date"
                            @change="touch('end_date')"
                            @blur="touch('end_date')"
                            class="w-full px-4 py-3 border rounded-xl text-slate-900 text-sm focus:ring-2 focus:outline-none transition bg-slate-50 focus:bg-white cursor-pointer"
                            :class="getEndDateError() ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : (touched.end_date && formData.end_date ? 'border-emerald-500 bg-white focus:ring-emerald-400' : 'border-slate-200 bg-slate-50 focus:ring-pln-blue')">
                        <template x-if="getEndDateError()">
                            <p class="text-xs text-rose-500 font-medium mt-1.5 flex items-center space-x-1">
                                <span>⚠️</span>
                                <span x-text="getEndDateError()"></span>
                            </p>
                        </template>
                    </div>
                </div>

                <!-- Submit Button ("Lanjut Face Enrollment") -->
                <div class="pt-6">
                    <button type="submit"
                        :disabled="!isFormValid || isSubmitting"
                        class="w-full py-4 px-6 font-extrabold rounded-2xl text-sm sm:text-base flex items-center justify-center space-x-2 border transition-all duration-200 shadow-md focus:ring-2 focus:ring-pln-blue focus:outline-none"
                        :class="isFormValid && !isSubmitting ? 'bg-slate-900 hover:bg-slate-800 text-white cursor-pointer active:scale-98 border-transparent' : 'bg-slate-200 text-slate-400 border-slate-300/80 cursor-not-allowed opacity-60'">
                        <template x-if="!isSubmitting">
                            <span>Lanjut Face Enrollment</span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="flex items-center space-x-2">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
                identityType: 'ktp',

                // Form Fields State
                formData: {
                    nik: @json(old('nik', '')),
                    name: @json(old('name', '')),
                    gender: @json(old('gender', '')),
                    university_name_display: @json(old('university_name_display', '')),
                    university_id: @json(old('university_id', $universities->first()?->id ?? 1)),
                    study_program: @json(old('study_program', '')),
                    phone: @json(old('phone', '')),
                    division_id: @json(old('division_id', $divisions->first()?->id ?? 1)),
                    location_id: @json(old('location_id', $locations->first()?->id ?? 1)),
                    mentor_name: @json(old('mentor_name', '')),
                    start_date: @json(old('start_date', '')),
                    end_date: @json(old('end_date', '')),
                },

                // Track field touched states
                touched: {
                    nik: {{ $errors->has('nik') ? 'true' : 'false' }},
                    name: {{ $errors->has('name') ? 'true' : 'false' }},
                    gender: {{ $errors->has('gender') ? 'true' : 'false' }},
                    university_name_display: {{ $errors->has('university_name_display') || $errors->has('university_id') ? 'true' : 'false' }},
                    study_program: {{ $errors->has('study_program') ? 'true' : 'false' }},
                    phone: {{ $errors->has('phone') ? 'true' : 'false' }},
                    division_id: {{ $errors->has('division_id') ? 'true' : 'false' }},
                    mentor_name: {{ $errors->has('mentor_name') ? 'true' : 'false' }},
                    start_date: {{ $errors->has('start_date') ? 'true' : 'false' }},
                    end_date: {{ $errors->has('end_date') ? 'true' : 'false' }},
                },

                // Backend server errors if any (passed from Laravel)
                serverErrors: {
                    nik: @json($errors->first('nik')),
                    name: @json($errors->first('name')),
                    gender: @json($errors->first('gender')),
                    university_name_display: @json($errors->first('university_name_display') ?: $errors->first('university_id')),
                    study_program: @json($errors->first('study_program')),
                    phone: @json($errors->first('phone')),
                    division_id: @json($errors->first('division_id')),
                    mentor_name: @json($errors->first('mentor_name')),
                    start_date: @json($errors->first('start_date')),
                    end_date: @json($errors->first('end_date')),
                },

                universitiesMap: {
                    @foreach($universities as $uni)
                        @json($uni->name): @json($uni->id),
                    @endforeach
                },

                syncUniversityId(val) {
                    this.formData.university_name_display = val;
                    this.clearServerError('university_name_display');
                    if (this.universitiesMap[val]) {
                        this.formData.university_id = this.universitiesMap[val];
                    } else {
                        this.formData.university_id = @json($universities->first()?->id ?? 1);
                    }
                },

                touch(field) {
                    this.touched[field] = true;
                    this.clearServerError(field);
                },

                clearServerError(field) {
                    if (this.serverErrors[field]) {
                        this.serverErrors[field] = '';
                    }
                },

                handleSubmit(event) {
                    Object.keys(this.touched).forEach(key => this.touched[key] = true);

                    if (!this.isFormValid) {
                        event.preventDefault();
                        return false;
                    }
                    this.isSubmitting = true;
                },

                // Real-time Field Validation Rules
                getNikError() {
                    if (this.serverErrors.nik) return this.serverErrors.nik;
                    if (!this.touched.nik && !this.formData.nik) return '';

                    const val = (this.formData.nik || '').trim();
                    if (this.identityType === 'ktp') {
                        if (!val) return 'NIK wajib diisi.';
                        if (!/^[0-9]+$/.test(val)) return 'NIK hanya boleh berisi angka.';
                        if (val.length < 16) return 'NIK harus terdiri dari 16 digit.';
                        if (val.length > 16) return 'NIK hanya boleh terdiri dari 16 digit.';
                    } else {
                        if (!val) return 'NIM/NPM wajib diisi.';
                        if (!/^[0-9a-zA-Z\.\-]+$/.test(val)) return 'NIM/NPM mengandung karakter tidak valid.';
                    }
                    return '';
                },

                getNameError() {
                    if (this.serverErrors.name) return this.serverErrors.name;
                    if (!this.touched.name && !this.formData.name) return '';

                    const val = (this.formData.name || '').trim();
                    if (!val) return 'Nama lengkap wajib diisi.';
                    if (val.length < 3) return 'Nama minimal terdiri dari 3 karakter.';
                    return '';
                },

                getGenderError() {
                    if (this.serverErrors.gender) return this.serverErrors.gender;
                    if (!this.touched.gender && !this.formData.gender) return '';

                    if (!this.formData.gender) return 'Jenis kelamin wajib dipilih.';
                    return '';
                },

                getUniversityError() {
                    if (this.serverErrors.university_name_display) return this.serverErrors.university_name_display;
                    if (!this.touched.university_name_display && !this.formData.university_name_display) return '';

                    const val = (this.formData.university_name_display || '').trim();
                    if (!val) return 'Asal universitas wajib diisi.';
                    return '';
                },

                getStudyProgramError() {
                    if (this.serverErrors.study_program) return this.serverErrors.study_program;
                    if (!this.touched.study_program && !this.formData.study_program) return '';

                    const val = (this.formData.study_program || '').trim();
                    if (!val) return 'Program studi wajib diisi.';
                    return '';
                },

                getPhoneError() {
                    if (this.serverErrors.phone) return this.serverErrors.phone;
                    if (!this.touched.phone && !this.formData.phone) return '';

                    const val = (this.formData.phone || '').trim();
                    if (!val) return 'Nomor HP wajib diisi.';
                    if (!/^[0-9]+$/.test(val)) return 'Nomor HP hanya boleh berisi angka.';
                    if (val.length < 10 || val.length > 15) return 'Nomor HP harus terdiri dari 10–15 digit.';
                    return '';
                },

                getDivisionError() {
                    if (this.serverErrors.division_id) return this.serverErrors.division_id;
                    if (!this.touched.division_id && !this.formData.division_id) return '';

                    if (!this.formData.division_id) return 'Divisi penempatan wajib dipilih.';
                    return '';
                },

                getMentorError() {
                    if (this.serverErrors.mentor_name) return this.serverErrors.mentor_name;
                    if (!this.touched.mentor_name && !this.formData.mentor_name) return '';

                    const val = (this.formData.mentor_name || '').trim();
                    if (!val) return 'Nama mentor wajib diisi.';
                    return '';
                },

                getStartDateError() {
                    if (this.serverErrors.start_date) return this.serverErrors.start_date;
                    if (!this.touched.start_date && !this.formData.start_date) return '';

                    if (!this.formData.start_date) return 'Tanggal mulai wajib dipilih.';
                    return '';
                },

                getEndDateError() {
                    if (this.serverErrors.end_date) return this.serverErrors.end_date;
                    if (!this.touched.end_date && !this.formData.end_date) return '';

                    if (!this.formData.end_date) return 'Tanggal selesai wajib dipilih.';
                    if (this.formData.start_date && this.formData.end_date < this.formData.start_date) {
                        return 'Tanggal selesai harus setelah tanggal mulai.';
                    }
                    return '';
                },

                // Computed Property: Complete form validity check
                get isFormValid() {
                    const nik = (this.formData.nik || '').trim();
                    const name = (this.formData.name || '').trim();
                    const gender = this.formData.gender;
                    const uni = (this.formData.university_name_display || '').trim();
                    const study = (this.formData.study_program || '').trim();
                    const phone = (this.formData.phone || '').trim();
                    const div = this.formData.division_id;
                    const mentor = (this.formData.mentor_name || '').trim();
                    const startDate = this.formData.start_date;
                    const endDate = this.formData.end_date;

                    const nikValid = this.identityType === 'ktp' ? /^[0-9]{16}$/.test(nik) : (nik.length >= 3);
                    const nameValid = name.length >= 3;
                    const genderValid = !!gender;
                    const uniValid = uni.length > 0;
                    const studyValid = study.length > 0;
                    const phoneValid = /^[0-9]{10,15}$/.test(phone);
                    const divValid = !!div;
                    const mentorValid = mentor.length > 0;
                    const startDateValid = !!startDate;
                    const endDateValid = !!endDate && (endDate >= startDate);

                    return nikValid && nameValid && genderValid && uniValid && studyValid &&
                           phoneValid && divValid && mentorValid &&
                           startDateValid && endDateValid;
                }
            }
        }
    </script>
</x-guest-layout>
