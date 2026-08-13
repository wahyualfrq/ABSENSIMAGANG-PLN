<x-guest-layout>
    <x-slot name="title">Face Enrollment - {{ $participant->name }}</x-slot>

    <div class="w-full max-w-lg mx-auto my-4 sm:my-6 px-2" x-data="faceEnrollmentComponent()">

        <!-- Progress Registration Indicator (Step 2: Face Enrollment Active) -->
        <x-registration-progress :currentStep="2" />

        <div class="space-y-6">

            <!-- 1. CAMERA CARD CONTAINER -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm text-center space-y-6">

                <!-- Circular Camera Preview Area -->
                <div class="relative mx-auto">
                    <button type="button" @click="captureCurrentPose()"
                        aria-label="Ambil foto pose wajah"
                        class="w-52 h-52 sm:w-64 sm:h-64 bg-slate-200/80 hover:bg-slate-300/80 rounded-full mx-auto flex flex-col items-center justify-center relative overflow-hidden transition-all duration-300 group shadow-inner focus:outline-none focus:ring-4 focus:ring-pln-blue/30 cursor-pointer">
                        
                        <!-- Camera Placeholder Icon (When Idle / Capturing) -->
                        <template x-if="!currentPoseCaptured">
                            <div class="flex flex-col items-center justify-center space-y-2 text-slate-400 group-hover:text-slate-600 transition-colors">
                                <!-- Big Camera SVG Icon -->
                                <svg class="w-16 h-16 sm:w-20 sm:h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M3 9a2 2 0 012-2h0.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <circle cx="12" cy="13" r="3" stroke-width="1.2"/>
                                </svg>
                                <span class="text-xs font-semibold text-slate-500 group-hover:text-slate-700">Klik untuk Ambil Pose</span>
                            </div>
                        </template>

                        <!-- Captured Preview Image -->
                        <template x-if="currentPoseCaptured">
                            <div class="w-full h-full relative flex items-center justify-center bg-slate-800">
                                <img :src="capturedPoses[currentPoseIndex]" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                                    <span class="bg-emerald-500 text-white p-2 rounded-full shadow-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </template>

                        <!-- Pose Overlay Guide Indicator -->
                        <div class="absolute inset-0 rounded-full border-2 border-dashed border-slate-300 pointer-events-none"></div>
                    </button>

                    <!-- Pose Dots Status Indicator (3 Steps: Depan, Kanan, Kiri) -->
                    <div class="flex items-center justify-center space-x-2 mt-4">
                        <template x-for="(poseName, index) in poses" :key="index">
                            <button type="button" @click="selectPose(index)"
                                :class="currentPoseIndex === index ? 'w-6 bg-pln-blue' : (capturedPoses[index] ? 'w-2 bg-emerald-500' : 'w-2 bg-slate-300')"
                                class="h-2 rounded-full transition-all duration-300 focus:outline-none cursor-pointer"
                                :title="poseName">
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Pose Label Text (Hadap Depan / Hadap Kanan / Hadap Kiri) -->
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-pln-blue tracking-tight" x-text="poses[currentPoseIndex]"></h2>
                    <p class="text-xs text-slate-500 mt-1">
                        <span x-text="currentPoseIndex + 1"></span> dari 3 Tahapan Pengambilan Foto Wajah
                    </p>
                </div>

            </div>

            <!-- 2. INSTRUCTION CARD CONTAINER -->
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Petunjuk pengambilan wajah</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Ikuti panduan berikut agar wajah dapat dikenali oleh sistem secara optimal</p>
                </div>

                <!-- Checklist Items -->
                <div class="space-y-2.5 pt-1">
                    <div class="flex items-center space-x-3 p-3 bg-slate-100/80 rounded-2xl">
                        <div class="w-6 h-6 rounded-full bg-white border border-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-slate-800">Pastikan wajah berada dalam frame</span>
                    </div>

                    <div class="flex items-center space-x-3 p-3 bg-slate-100/80 rounded-2xl">
                        <div class="w-6 h-6 rounded-full bg-white border border-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-slate-800">Jangan menggunakan masker</span>
                    </div>

                    <div class="flex items-center space-x-3 p-3 bg-slate-100/80 rounded-2xl">
                        <div class="w-6 h-6 rounded-full bg-white border border-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-slate-800">Lihat ke arah kamera</span>
                    </div>

                    <div class="flex items-center space-x-3 p-3 bg-slate-100/80 rounded-2xl">
                        <div class="w-6 h-6 rounded-full bg-white border border-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-xs font-medium text-slate-800">Jangan menggunakan foto</span>
                    </div>
                </div>
            </div>

            <!-- 3. PRIMARY SUBMIT BUTTON -->
            <form method="POST" action="{{ route('face-enrollment.store', $participant->id) }}" enctype="multipart/form-data" @submit="submitEnrollment($event)">
                @csrf
                <input type="hidden" name="photo_base64" :value="capturedPoses[0]">

                <button type="submit"
                    :disabled="!isAllPosesCompleted"
                    class="w-full py-3.5 px-6 bg-slate-200 hover:bg-slate-300 active:bg-slate-400 text-slate-900 font-bold rounded-2xl text-sm sm:text-base flex items-center justify-center space-x-2 border border-slate-300/80 transition-all duration-200 shadow-sm active:scale-98 focus:ring-2 focus:ring-pln-blue focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                    <span>Daftarkan Akun Saya</span>
                </button>
            </form>

        </div>

        <!-- 4. LOADING OVERLAY MODAL ("Menyimpan data wajah") -->
        <div x-show="isSaving"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4"
             style="display: none;">
            <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-2xl max-w-xs w-full text-center space-y-4 animate-in zoom-in-95 duration-200">
                <!-- Blue Loading Spinner -->
                <div class="w-12 h-12 mx-auto text-pln-blue animate-spin">
                    <svg class="w-full h-full" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="text-base font-bold text-slate-900">Menyimpan data wajah</h4>
                    <p class="text-xs text-slate-500 mt-1">Mohon tunggu sebentar, sistem sedang memproses pendaftaran wajah Anda...</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Frontend Abstraction: CameraAdapter & FaceEnrollmentComponent -->
    <script>
        /**
         * CameraAdapter Abstraction Class
         * Persiapan integrasi dengan External Face Recognition REST API / MediaDevices API
         */
        class CameraAdapter {
            constructor() {
                this.isDummy = true;
            }

            /**
             * Capture pose photo payload (Swappable to real REST API / MediaDevices in production)
             */
            async capturePose(poseName) {
                return new Promise((resolve) => {
                    setTimeout(() => {
                        // Generate SVG Data URL Placeholder for Pose Preview
                        const svgString = `<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300" viewBox="0 0 300 300">
                            <rect width="100%" height="100%" fill="#E2E8F0"/>
                            <circle cx="150" cy="120" r="45" fill="#334155"/>
                            <path d="M90 230 C90 180 110 170 150 170 C190 170 210 180 210 230 Z" fill="#334155"/>
                            <text x="150" y="270" font-family="sans-serif" font-size="16" font-weight="bold" fill="#0284C7" text-anchor="middle">${poseName}</text>
                        </svg>`;
                        const base64 = 'data:image/svg+xml;base64,' + btoa(svgString);
                        resolve({ success: true, pose: poseName, photoBase64: base64 });
                    }, 250);
                });
            }
        }

        /**
         * Alpine.js FaceEnrollmentComponent Controller
         */
        function faceEnrollmentComponent() {
            const cameraAdapter = new CameraAdapter();

            return {
                poses: ['Hadap Depan', 'Hadap Kanan', 'Hadap Kiri'],
                currentPoseIndex: 0,
                capturedPoses: { 0: null, 1: null, 2: null },
                isSaving: false,

                get currentPoseCaptured() {
                    return !!this.capturedPoses[this.currentPoseIndex];
                },

                get isAllPosesCompleted() {
                    return !!(this.capturedPoses[0] && this.capturedPoses[1] && this.capturedPoses[2]);
                },

                async captureCurrentPose() {
                    const poseName = this.poses[this.currentPoseIndex];
                    const result = await cameraAdapter.capturePose(poseName);
                    
                    if (result.success) {
                        this.capturedPoses[this.currentPoseIndex] = result.photoBase64;

                        // Auto advance to next pose if available
                        if (this.currentPoseIndex < 2) {
                            this.currentPoseIndex++;
                        }
                    }
                },

                selectPose(index) {
                    this.currentPoseIndex = index;
                },

                submitEnrollment(event) {
                    this.isSaving = true;
                }
            }
        }
    </script>
</x-guest-layout>
