<x-app-layout>
    <x-slot name="title">Detail Peserta - {{ $participant->name }}</x-slot>

    <div class="space-y-6">
        <!-- Top Navigation / Back Button -->
        <div>
            <a href="{{ route('verifications.index') }}" class="inline-flex items-center text-xs text-slate-400 hover:text-white transition">
                &larr; Kembali ke Daftar Verifikasi
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Face Photo -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 text-center space-y-4">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">Foto Face Enrollment</h3>

                @if ($participant->faceEnrollment && $participant->faceEnrollment->face_photo_path)
                    <div class="relative rounded-2xl overflow-hidden border-2 border-pln-blue/50 max-w-[240px] mx-auto shadow-xl">
                        <img src="{{ asset('storage/' . $participant->faceEnrollment->face_photo_path) }}" alt="Face Photo" class="w-full h-auto object-cover">
                    </div>
                    <p class="text-[10px] text-emerald-400 font-mono">Status Foto: {{ strtoupper($participant->faceEnrollment->status) }}</p>
                @else
                    <div class="p-8 border-2 border-dashed border-slate-800 rounded-2xl text-slate-500 text-xs">
                        Belum mengunggah foto wajah (Face Enrollment).
                    </div>
                @endif
            </div>

            <!-- Right Column: Participant Details & Actions -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Detail Info Card -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <div>
                            <h2 class="text-xl font-bold text-white">{{ $participant->name }}</h2>
                            <p class="text-xs text-slate-400 font-mono">NIM / NPM: {{ $participant->nim }}</p>
                        </div>
                        <div>
                            @if ($participant->status === 'pending')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">PENDING</span>
                            @elseif ($participant->status === 'active')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">AKTIF</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30">DITOLAK</span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block mb-0.5">Universitas / Institut:</span>
                            <span class="text-white font-semibold block">{{ $participant->university->name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-0.5">Program Studi:</span>
                            <span class="text-white font-semibold block">{{ $participant->study_program }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-0.5">Divisi Penempatan:</span>
                            <span class="text-pln-cyan font-semibold block">{{ $participant->division->name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-0.5">Lokasi Kantor Magang:</span>
                            <span class="text-white font-semibold block">{{ $participant->location->name ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-0.5">Nama Mentor:</span>
                            <span class="text-white font-semibold block">{{ $participant->mentor_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-0.5">Nomor Telepon / WA:</span>
                            <span class="text-white font-semibold block">{{ $participant->phone }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block mb-0.5">Periode Magang:</span>
                            <span class="text-white font-semibold block">{{ $participant->start_date?->format('d M Y') }} s/d {{ $participant->end_date?->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Admin Action Card -->
                @if(auth()->user()?->isAdmin())
                    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4" x-data="{ actionType: 'approve' }">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider">Tindakan Verifikasi Admin</h3>

                        <form method="POST" action="{{ route('verifications.verify', $participant->id) }}" class="space-y-4">
                            @csrf
                            <div class="flex gap-4">
                                <label class="flex items-center space-x-2 text-xs font-semibold text-emerald-400 cursor-pointer">
                                    <input type="radio" name="action" value="approve" x-model="actionType" class="text-emerald-500 focus:ring-emerald-500">
                                    <span>Setujui (Aktifkan Akun)</span>
                                </label>
                                <label class="flex items-center space-x-2 text-xs font-semibold text-rose-400 cursor-pointer">
                                    <input type="radio" name="action" value="reject" x-model="actionType" class="text-rose-500 focus:ring-rose-500">
                                    <span>Tolak Pendaftaran</span>
                                </label>
                            </div>

                            <div x-show="actionType === 'reject'" class="space-y-2">
                                <label class="block text-xs font-semibold text-slate-300">Alasan Penolakan *</label>
                                <textarea name="rejection_reason" rows="3" placeholder="Jelaskan alasan penolakan pendaftaran..." class="w-full p-3 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-none"></textarea>
                            </div>

                            <button type="submit" class="px-6 py-2.5 bg-pln-blue hover:bg-pln-cyan text-white font-bold rounded-xl text-xs shadow transition">
                                Simpan Keputusan Verifikasi
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
