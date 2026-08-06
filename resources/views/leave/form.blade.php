<x-guest-layout>
    <x-slot name="title">Pengajuan Izin - SIMAGANG PLN</x-slot>

    <div class="w-full max-w-lg mx-auto my-4 sm:my-6 px-2" x-data="leaveRequestComponent({{ session('success') ? 'true' : 'false' }})">
        
        <!-- Header Title (Matching Wireframe Image 2) -->
        <div class="text-left px-1 mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pengajuan Izin</h1>
        </div>

        <!-- Global Error Alert (If Any) -->
        @if (session('error'))
            <div class="p-4 mb-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center space-x-2">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('leave.store') }}" enctype="multipart/form-data" @submit="handleSubmit($event)" class="space-y-6">
            @csrf
            <input type="hidden" name="nim" value="{{ $participant->nim ?? 'NIK-AUTO' }}">

            <!-- Main Form Card Container (Matching Wireframe Image 2) -->
            <div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-xs space-y-5">
                
                <!-- 1. JENIS PENGAJUAN (Select Component) -->
                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-2">Jenis Pengajuan</label>
                    <div class="relative">
                        <select name="request_type" x-model="requestType" required
                            class="w-full appearance-none px-4 py-3.5 bg-slate-200/70 hover:bg-slate-200 border border-slate-300/80 rounded-2xl text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-slate-900 focus:border-transparent focus:outline-none transition-all cursor-pointer">
                            <option value="" disabled selected>Pilih Jenis Pengajuan</option>
                            <option value="izin" {{ old('request_type') == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ old('request_type') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    @error('request_type')
                        <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. TANGGAL PENGAJUAN (Dari & Sampai in 2 Columns - Matching Wireframe Image 2) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Dari -->
                    <div>
                        <label class="block text-sm font-bold text-slate-900 mb-2">Dari</label>
                        <input type="date" name="request_date" x-model="startDate" required
                            class="w-full px-4 py-3.5 bg-slate-200/70 hover:bg-slate-200 border border-slate-300/80 rounded-2xl text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-slate-900 focus:border-transparent focus:outline-none transition-all cursor-pointer">
                        @error('request_date')
                            <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sampai -->
                    <div>
                        <label class="block text-sm font-bold text-slate-900 mb-2">Sampai</label>
                        <input type="date" name="end_date" x-model="endDate"
                            class="w-full px-4 py-3.5 bg-slate-200/70 hover:bg-slate-200 border border-slate-300/80 rounded-2xl text-sm font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-slate-900 focus:border-transparent focus:outline-none transition-all cursor-pointer">
                        @error('end_date')
                            <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 3. ALASAN (Textarea Component) -->
                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-2">Alasan</label>
                    <textarea name="reason" x-model="reason" rows="4" required placeholder="Jelaskan alasan pengajuan Anda."
                        class="w-full p-4 bg-slate-200/70 hover:bg-slate-200 border border-slate-300/80 rounded-2xl text-sm font-semibold text-slate-900 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-slate-900 focus:border-transparent focus:outline-none transition-all resize-none">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 4. UPLOAD LAMPIRAN (File Upload Component - Opsional) -->
                <div>
                    <label class="block text-sm font-bold text-slate-900 mb-2">
                        Upload Lampiran <span class="text-slate-400 text-xs font-normal">(opsional)</span>
                    </label>
                    <div class="relative bg-slate-200/70 hover:bg-slate-200 border-2 border-dashed border-slate-300/90 rounded-2xl p-6 text-center cursor-pointer transition-all duration-200 group"
                         @click="$refs.fileInput.click()"
                         @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="handleFileDrop($event)">
                        
                        <input type="file" x-ref="fileInput" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="hidden" @change="handleFileSelect($event)">
                        
                        <div class="flex flex-col items-center justify-center space-y-2">
                            <div class="p-3 bg-white/80 rounded-full shadow-xs text-slate-600 group-hover:scale-110 transition duration-200">
                                <svg class="w-6 h-6 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                            </div>
                            
                            <template x-if="!fileName">
                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-slate-700">Klik untuk memilih file atau drop di sini</p>
                                    <p class="text-[11px] text-slate-400 font-semibold mt-0.5">JPG, PNG atau PDF</p>
                                </div>
                            </template>

                            <template x-if="fileName">
                                <div class="flex items-center space-x-2 bg-white px-3 py-1.5 rounded-xl border border-slate-200 shadow-xs">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-xs font-bold text-slate-800 truncate max-w-[200px]" x-text="fileName"></span>
                                    <button type="button" @click.stop="clearFile()" class="text-rose-500 hover:text-rose-700 ml-1">
                                        &times;
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                    @error('attachment')
                        <p class="text-xs text-rose-500 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- PRIMARY SUBMIT BUTTON ("Kirim Pengajuan") -->
            <div class="flex justify-end pt-2">
                <button type="submit"
                    :disabled="!isValid || isSubmitting"
                    class="w-full sm:w-auto px-7 py-3.5 bg-slate-900 hover:bg-slate-800 active:scale-[0.99] text-white font-extrabold rounded-2xl text-sm sm:text-base flex items-center justify-center space-x-2 shadow-md transition-all duration-200 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer focus:ring-2 focus:ring-slate-900 focus:outline-none">
                    <template x-if="!isSubmitting">
                        <span>Kirim Pengajuan</span>
                    </template>
                    <template x-if="isSubmitting">
                        <span class="flex items-center space-x-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Mengirim...</span>
                        </span>
                    </template>
                </button>
            </div>
        </form>

        <!-- REUSABLE SUCCESS MODAL (Matching Wireframe Image 3 Exactly) -->
        <x-leave-success-modal
            show="showSuccessModal"
        />

    </div>

    <!-- Alpine.js Logic for Leave Request Form UX -->
    <script>
        function leaveRequestComponent(isSuccessSession) {
            return {
                requestType: "{{ old('request_type', '') }}",
                startDate: "{{ old('request_date', date('Y-m-d')) }}",
                endDate: "{{ old('end_date', date('Y-m-d')) }}",
                reason: "{{ old('reason', '') }}",
                fileName: '',
                isDragging: false,
                isSubmitting: false,
                showSuccessModal: isSuccessSession,

                get isValid() {
                    return this.requestType !== '' && this.startDate !== '' && this.reason.trim().length >= 5;
                },

                handleFileSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.fileName = file.name;
                    }
                },

                handleFileDrop(event) {
                    this.isDragging = false;
                    const file = event.dataTransfer.files[0];
                    if (file) {
                        this.$refs.fileInput.files = event.dataTransfer.files;
                        this.fileName = file.name;
                    }
                },

                clearFile() {
                    this.$refs.fileInput.value = '';
                    this.fileName = '';
                },

                handleSubmit(event) {
                    if (!this.isValid) {
                        event.preventDefault();
                        return false;
                    }
                    this.isSubmitting = true;
                }
            }
        }
    </script>
</x-guest-layout>
