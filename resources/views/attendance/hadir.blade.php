<x-guest-layout>
    <x-slot name="title">Absensi Hadir - {{ $participant->name }}</x-slot>

    <div class="w-full max-w-lg mx-auto my-4 sm:my-6 px-2" x-data="attendanceHadirComponent()">
        
        <!-- Header Title (Matching Wireframe 1) -->
        <div class="text-left px-1 mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Absensi hadir</h1>
        </div>

        <!-- Global Error Alert (If Any) -->
        @if (session('error'))
            <div class="p-4 mb-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center space-x-2">
                <span>⚠️ {{ session('error') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('attendance.hadir.store') }}" @submit="handleSubmit($event)" class="space-y-6">
            @csrf
            <input type="hidden" name="nim" value="{{ $participant->nim }}">
            <input type="hidden" name="latitude" x-model="latitude">
            <input type="hidden" name="longitude" x-model="longitude">
            <input type="hidden" name="photo_base64" x-model="photoBase64">

            <!-- 1. CAMERA CARD COMPONENT (Dummy Mode & API Structure Ready) -->
            <x-attendance-camera />

            <!-- 2. NOMOR KARTU TAMU CARD CONTAINER (OTP Input Style) -->
            <div class="bg-slate-100/90 border border-slate-200/80 rounded-3xl p-6 sm:p-7 text-center space-y-4 shadow-xs">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Nomor Kartu Tamu</h3>
                </div>

                <!-- Reusable OTP Input Component (3 Digits) -->
                <x-otp-input name="guest_card_number" />
            </div>

            <!-- 3. PRIMARY SUBMIT BUTTON ("Absen") -->
            <div class="pt-2">
                <button type="submit"
                    :disabled="!captured || isSubmitting"
                    class="w-full py-4 px-6 bg-slate-900 hover:bg-slate-800 active:scale-[0.99] text-white font-extrabold rounded-2xl text-base sm:text-lg flex items-center justify-center space-x-2 shadow-md transition-all duration-200 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer focus:ring-2 focus:ring-slate-900 focus:outline-none">
                    <template x-if="!isSubmitting">
                        <span>Absen</span>
                    </template>
                    <template x-if="isSubmitting">
                        <span class="flex items-center space-x-2">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses Absensi...</span>
                        </span>
                    </template>
                </button>
            </div>
        </form>

        <!-- 4. POPUP SUCCESS MODAL (Wireframe 2) -->
        <x-attendance-success-modal
            show="showSuccessModal"
            :participantName="$participant->name ?? 'Peserta Magang PLN'"
            :checkInTime="date('H:i') . ' WIB'"
            status="Hadir"
        />

    </div>

    <!-- Modular Frontend Architecture: CameraAdapter & FaceRecognitionServiceClient -->
    <script>
        /**
         * Interface/Class Client Face Recognition (Dummy Mode for Sprint 4)
         * Alur Integrasi API Future Production:
         * capture() -> prepareImage() -> sendToFaceRecognition() -> handleResponse() -> submitAttendance()
         */
        class FaceRecognitionServiceClient {
            constructor() {
                this.isDummy = true;
            }

            async sendToFaceRecognition(imageBase64) {
                // Simulasi latency jaringan REST API External (300ms)
                await new Promise(resolve => setTimeout(resolve, 300));
                
                return {
                    status: 200,
                    isVerified: true,
                    similarityScore: 0.98,
                    timestamp: new Date().toISOString(),
                };
            }
        }

        class CameraServiceAdapter {
            constructor() {
                this.isDummy = true;
            }

            prepareImage() {
                // Generate SVG Data URL Dummy Face Preview
                const svgString = `<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300" viewBox="0 0 300 300">
                    <rect width="100%" height="100%" fill="#E2E8F0"/>
                    <circle cx="150" cy="120" r="45" fill="#334155"/>
                    <path d="M90 230 C90 180 110 170 150 170 C190 170 210 180 210 230 Z" fill="#334155"/>
                    <text x="150" y="270" font-family="sans-serif" font-size="16" font-weight="bold" fill="#0284C7" text-anchor="middle">Face Verified (Hadir)</text>
                </svg>`;
                return 'data:image/svg+xml;base64,' + btoa(svgString);
            }
        }

        function attendanceHadirComponent() {
            const cameraAdapter = new CameraServiceAdapter();
            const faceApiClient = new FaceRecognitionServiceClient();

            return {
                latitude: '-2.97610000',
                longitude: '104.77540000',
                isCapturing: false,
                captured: false,
                photoBase64: '',
                isSubmitting: false,
                showSuccessModal: false,

                otpError: '',

                init() {
                    // Dummy Location Provider Mode: Pre-configured default coordinates
                },

                async handleCameraAction() {
                    this.isCapturing = true;
                    try {
                        // 1. Prepare Image Frame (Dummy Mode)
                        const imageBase64 = cameraAdapter.prepareImage();
                        
                        // 2. Send to Face Recognition API Client (Modular Request)
                        const response = await faceApiClient.sendToFaceRecognition(imageBase64);
                        
                        // 3. Handle API Response
                        if (response.isVerified) {
                            this.photoBase64 = imageBase64;
                            this.captured = true;
                        }
                    } catch (err) {
                        console.error('Error capture face:', err);
                    } finally {
                        this.isCapturing = false;
                    }
                },

                resetCameraAction() {
                    this.captured = false;
                    this.photoBase64 = '';
                    this.isCapturing = false;
                },

                handleSubmit(event) {
                    const guestCardInput = document.querySelector('input[name="guest_card_number"]');
                    const cardVal = guestCardInput ? guestCardInput.value : '';

                    if (!cardVal || cardVal.length < 3) {
                        event.preventDefault();
                        this.otpError = 'Nomor Kartu Tamu Wajib Diisi';
                        this.$nextTick(() => {
                            const firstInput = document.querySelector('input[inputmode="numeric"]');
                            if (firstInput) firstInput.focus();
                        });
                        return false;
                    }

                    this.otpError = '';
                    this.isSubmitting = true;
                }
            }
        }
    </script>
</x-guest-layout>
