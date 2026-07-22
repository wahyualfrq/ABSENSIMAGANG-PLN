<x-guest-layout>
    <x-slot name="title">Face Enrollment - {{ $participant->name }}</x-slot>

    <div class="w-full max-w-xl my-6" x-data="faceCapture()">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl relative overflow-hidden">
            <div class="text-center mb-6">
                <span class="px-3 py-1 bg-pln-blue/10 border border-pln-blue/30 text-pln-cyan rounded-full text-xs font-bold uppercase tracking-wider">
                    Langkah 2: Face Enrollment
                </span>
                <h2 class="text-xl font-bold text-white tracking-tight mt-2">Pendaftaran Foto Wajah</h2>
                <p class="text-xs text-slate-400 mt-1">Gunakan kamera atau unggah foto wajah jelas berlatar terang tanpa kacamata hitam / masker</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('face-enrollment.store', $participant->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="photo_base64" x-model="photoBase64">

                <!-- WebCam Container / Upload Area -->
                <div class="relative bg-slate-950 border-2 border-dashed border-slate-800 rounded-2xl p-4 text-center overflow-hidden min-h-[260px] flex flex-col items-center justify-center">
                    <!-- Live Camera Feed -->
                    <video x-ref="video" x-show="isCameraActive && !captured" class="w-full max-h-[280px] object-cover rounded-xl" autoplay playsinline></video>

                    <!-- Captured Preview -->
                    <canvas x-ref="canvas" class="hidden"></canvas>
                    <img x-show="captured" :src="photoBase64" class="max-h-[280px] rounded-xl object-contain shadow-lg">

                    <!-- Default Placeholder -->
                    <div x-show="!isCameraActive && !captured" class="space-y-3">
                        <div class="w-16 h-16 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center mx-auto text-slate-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h0.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs text-slate-400">Tekan "Aktifkan Kamera" atau unggah file foto dari perangkat</p>
                    </div>
                </div>

                <!-- Camera Controls & File Upload Alternative -->
                <div class="flex flex-wrap gap-2 justify-center">
                    <button type="button" @click="startCamera()" x-show="!isCameraActive && !captured"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-semibold border border-slate-700 transition">
                        📷 Aktifkan Kamera
                    </button>

                    <button type="button" @click="capturePhoto()" x-show="isCameraActive && !captured"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-semibold shadow transition">
                        📸 Ambil Foto
                    </button>

                    <button type="button" @click="resetPhoto()" x-show="captured"
                        class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-semibold transition">
                        🔄 Foto Ulang
                    </button>
                </div>

                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-slate-800"></div>
                    <span class="flex-shrink mx-4 text-[10px] uppercase font-bold text-slate-500">Atau Unggah File</span>
                    <div class="flex-grow border-t border-slate-800"></div>
                </div>

                <div>
                    <input type="file" name="photo" accept="image/*" @change="handleFileUpload($event)"
                        class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 cursor-pointer">
                </div>

                <button type="submit" :disabled="!captured && !$refs.fileInput?.value"
                    class="w-full py-3.5 px-4 bg-gradient-to-r from-pln-blue to-pln-cyan text-white font-bold rounded-xl shadow-lg shadow-pln-blue/20 hover:opacity-95 transition text-xs uppercase tracking-wider disabled:opacity-50">
                    Kirim & Selesaikan Pendaftaran Wajah
                </button>
            </form>
        </div>
    </div>

    <script>
        function faceCapture() {
            return {
                isCameraActive: false,
                captured: false,
                photoBase64: '',
                stream: null,

                async startCamera() {
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                        this.$refs.video.srcObject = this.stream;
                        this.isCameraActive = true;
                    } catch (err) {
                        alert('Gagal mengakses kamera. Silakan pilih opsi unggah file foto.');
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
                },

                handleFileUpload(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.photoBase64 = e.target.result;
                            this.captured = true;
                            this.stopCamera();
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }
        }
    </script>
</x-guest-layout>
