<x-guest-layout>
    <x-slot name="title">Form Pendaftaran Magang - PLN UID S2JB</x-slot>

    <div class="w-full max-w-2xl my-6">
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-8 shadow-2xl relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-48 h-48 bg-pln-blue/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="text-center mb-8">
                <span class="px-3 py-1 bg-pln-blue/10 border border-pln-blue/30 text-pln-cyan rounded-full text-xs font-bold uppercase tracking-wider">
                    Registrasi Mandiri Peserta Magang
                </span>
                <h2 class="text-2xl font-extrabold text-white tracking-tight mt-3">Formulir Pendaftaran</h2>
                <p class="text-xs text-slate-400 mt-1">Isi data diri Anda dengan akurat sesuai dengan kartu mahasiswa dan surat penerimaan magang</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf

                <!-- NIM & Nama -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">NIM / NPM *</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 09021282126000"
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-600 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai KTP/KTM"
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-600 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                </div>

                <!-- Universitas & Program Studi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Universitas / Perguruan Tinggi *</label>
                        <select name="university_id" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                            <option value="">-- Pilih Universitas --</option>
                            @foreach ($universities as $uni)
                                <option value="{{ $uni->id }}" {{ old('university_id') == $uni->id ? 'selected' : '' }}>{{ $uni->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Program Studi / Jurusan *</label>
                        <input type="text" name="study_program" value="{{ old('study_program') }}" required placeholder="Contoh: Teknik Informatika"
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-600 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                </div>

                <!-- Nomor HP & Mentor -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Nomor WhatsApp / HP *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890"
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-600 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Mentor / Pembimbing Field *</label>
                        <input type="text" name="mentor_name" value="{{ old('mentor_name') }}" required placeholder="Nama mentor di PLN"
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-600 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                </div>

                <!-- Divisi & Lokasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Divisi Penempatan *</label>
                        <select name="division_id" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                            <option value="">-- Pilih Divisi --</option>
                            @foreach ($divisions as $div)
                                <option value="{{ $div->id }}" {{ old('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Lokasi Kantor Penempatan *</label>
                        <select name="location_id" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Tanggal Mulai & Selesai Magang -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal Mulai Magang *</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Tanggal Selesai Magang *</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-pln-blue to-pln-cyan text-white font-bold rounded-xl shadow-lg shadow-pln-blue/20 hover:opacity-95 transition text-xs uppercase tracking-wider">
                        Lanjut ke Pendaftaran Wajah (Face Enrollment) &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
