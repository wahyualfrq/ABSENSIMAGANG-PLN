<x-guest-layout>
    <x-slot name="title">Absensi WFH - {{ $participant->name }}</x-slot>

    <div class="w-full max-w-xl my-6" x-data="attendanceWfh()">
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="text-center space-y-1">
                <span class="inline-flex items-center px-3 py-1 bg-sky-50 border border-sky-200 text-sky-700 rounded-full text-xs font-bold uppercase tracking-wider">
                    🏠 Presensi Work From Home (WFH)
                </span>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight mt-2">{{ $participant->name }}</h2>
                <p class="text-xs text-slate-500 font-mono">NIM: {{ $participant->nim }}</p>
            </div>

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('attendance.wfh.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="nim" value="{{ $participant->nim }}">
                <input type="hidden" name="latitude" x-model="latitude">
                <input type="hidden" name="longitude" x-model="longitude">
                <input type="hidden" name="photo_base64" x-model="photoBase64">

                <!-- Daily Activity Description -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Rencana & Deskripsi Aktivitas Harian WFH *</label>
                    <textarea name="daily_activity" rows="3" required placeholder="Jelaskan secara singkat rencana tugas/pekerjaan yang dikerjakan hari ini..."
                        class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:ring-2 focus:ring-pln-blue focus:border-transparent focus:outline-none">{{ old('daily_activity') }}</textarea>
                </div>

                <!-- Attachment (Optional) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Dokumen / Foto Bukti Kegiatan (Opsional)</label>
                    <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                </div>

                <!-- WebCam Capture Area -->
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-slate-700">Foto Verifikasi Wajah *</label>
                    <div class="relative bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl p-4 text-center overflow-hidden min-h-[220px] flex flex-col items-center justify-center">
                        <video x-ref="video" x-show="isCameraActive && !captured" class="w-full max-h-[240px] object-cover rounded-xl" autoplay playsinline></video>
                        <canvas x-ref="canvas" class="hidden"></canvas>
                        <img x-show="captured" :src="photoBase64" class="max-h-[240px] rounded-xl object-contain shadow-md">

                        <div x-show="!isCameraActive && !captured" class="space-y-2">
                            <p class="text-xs text-slate-500">Tekan "Aktifkan Kamera" untuk verifikasi foto selfie WFH</p>
                        </div>
                    </div>

                    <div class="flex gap-2 justify-center pt-1">
                        <button type="button" @click="startCamera()" x-show="!isCameraActive && !captured"
                            class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-semibold">
                            📷 Aktifkan Kamera
                        </button>
                        <button type="button" @click="capturePhoto()" x-show="isCameraActive && !captured"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-semibold shadow-sm">
                            📸 Ambil Foto Presensi
                        </button>
                        <button type="button" @click="resetPhoto()" x-show="captured"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold border border-slate-300">
                            🔄 Foto Ulang
                        </button>
                    </div>
                </div>

                <button type="submit" :disabled="!captured"
                    class="w-full py-3.5 px-4 bg-gradient-to-r from-pln-blue to-pln-cyan text-white font-bold rounded-xl shadow-md shadow-pln-blue/20 hover:opacity-95 transition text-xs uppercase tracking-wider disabled:opacity-50 cursor-pointer">
                    Kirim Absensi WFH
                </button>
            </form>
        </div>
    </div>

    <script>
        function attendanceWfh() {
            return {
                latitude: '',
                longitude: '',
                isCameraActive: false,
                captured: false,
                photoBase64: '',
                stream: null,

                init() {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition((pos) => {
                            this.latitude = pos.coords.latitude;
                            this.longitude = pos.coords.longitude;
                        });
                    }
                },

                async startCamera() {
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                        this.$refs.video.srcObject = this.stream;
                        this.isCameraActive = true;
                    } catch (err) {
                        alert('Gagal membuka kamera.');
                    }
                },

                capturePhoto() {
                    const video = this.$refs.video;
                    const canvas = this.$refs.canvas;
                    canvas.width = video.videoWidth || 640;
                    canvas.height = video.videoHeight || 480;

                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                    this.photoBase64 = canvas.toDataURL('image/jpeg');
                    this.captured = true;
                    this.stopCamera();
                },

                resetPhoto() {
                    this.captured = false;
                    this.photoBase64 = '';
                    this.startCamera();
                },

                stopCamera() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(track => track.stop());
                        this.isCameraActive = false;
                    }
                }
            }
        }
    </script>
</x-guest-layout>
