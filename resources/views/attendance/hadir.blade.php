<x-guest-layout>
    <x-slot name="title">Absensi Hadir Kantor - {{ $participant->name }}</x-slot>

    <div class="w-full max-w-xl my-6" x-data="attendanceHadir()">
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm space-y-6">
            <div class="text-center space-y-1">
                <span class="inline-flex items-center px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-full text-xs font-bold uppercase tracking-wider">
                    🏢 Presensi Hadir On-Site Kantor
                </span>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight mt-2">{{ $participant->name }}</h2>
                <p class="text-xs text-slate-500 font-mono">NIM: {{ $participant->nim }} | {{ $participant->location->name ?? '-' }}</p>
            </div>

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('attendance.hadir.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="nim" value="{{ $participant->nim }}">
                <input type="hidden" name="latitude" x-model="latitude">
                <input type="hidden" name="longitude" x-model="longitude">
                <input type="hidden" name="photo_base64" x-model="photoBase64">

                <!-- GPS Location Banner -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-slate-700">Status GPS Geofence:</span>
                        <button type="button" @click="getLocation()" class="text-pln-blue hover:underline text-[11px] font-bold">
                            🔄 Perbarui Lokasi
                        </button>
                    </div>
                    <div x-show="latitude" class="font-mono text-[11px] text-emerald-700 font-medium">
                        Latitude: <span x-text="latitude"></span> | Longitude: <span x-text="longitude"></span>
                    </div>
                    <div x-show="!latitude" class="text-amber-600 font-semibold">
                        ⏳ Mengambil koordinat GPS... Mohon izinkan akses lokasi browser Anda.
                    </div>
                </div>

                <!-- Guest Card Number -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Kartu Tamu / ID Visitor *</label>
                    <input type="text" name="guest_card_number" value="{{ old('guest_card_number') }}" required placeholder="Contoh: CARD-012"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 text-xs focus:ring-2 focus:ring-pln-blue focus:border-transparent focus:outline-none">
                </div>

                <!-- WebCam Capture Area -->
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-slate-700">Foto Verifikasi Wajah *</label>
                    <div class="relative bg-slate-50 border-2 border-dashed border-slate-300 rounded-2xl p-4 text-center overflow-hidden min-h-[220px] flex flex-col items-center justify-center">
                        <video x-ref="video" x-show="isCameraActive && !captured" class="w-full max-h-[240px] object-cover rounded-xl" autoplay playsinline></video>
                        <canvas x-ref="canvas" class="hidden"></canvas>
                        <img x-show="captured" :src="photoBase64" class="max-h-[240px] rounded-xl object-contain shadow-md">

                        <div x-show="!isCameraActive && !captured" class="space-y-2">
                            <p class="text-xs text-slate-500">Tekan "Aktifkan Kamera" untuk verifikasi wajah</p>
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

                <button type="submit" :disabled="!latitude || !captured"
                    class="w-full py-3.5 px-4 bg-gradient-to-r from-pln-blue to-pln-cyan text-white font-bold rounded-xl shadow-md shadow-pln-blue/20 hover:opacity-95 transition text-xs uppercase tracking-wider disabled:opacity-50 cursor-pointer">
                    Kirim Absensi Hadir
                </button>
            </form>
        </div>
    </div>

    <script>
        function attendanceHadir() {
            return {
                latitude: '',
                longitude: '',
                isCameraActive: false,
                captured: false,
                photoBase64: '',
                stream: null,

                init() {
                    this.getLocation();
                },

                getLocation() {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(
                            (pos) => {
                                this.latitude = pos.coords.latitude;
                                this.longitude = pos.coords.longitude;
                            },
                            (err) => {
                                alert('Gagal mengambil lokasi GPS. Pastikan izin GPS diaktifkan pada browser.');
                            },
                            { enableHighAccuracy: true }
                        );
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
