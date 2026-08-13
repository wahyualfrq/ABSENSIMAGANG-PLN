<x-app-layout>
    <x-slot name="title">Kelola Master Data - SIMAGANG PLN</x-slot>

    <div class="space-y-6" x-data="{ activeTab: 'users' }">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Kelola Master Data</h1>
                <p class="text-xs text-slate-400 mt-1">Kelola data Pengguna, Universitas, Divisi, Lokasi Kantor, dan Pengaturan Sistem</p>
            </div>
            <!-- Navigation Tabs -->
            <div class="flex flex-wrap gap-1 bg-slate-950 p-1.5 rounded-xl border border-slate-800 text-xs font-semibold">
                <button @click="activeTab = 'users'" :class="activeTab === 'users' ? 'bg-pln-blue text-white shadow' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-lg transition">Pengguna</button>
                <button @click="activeTab = 'universities'" :class="activeTab === 'universities' ? 'bg-pln-blue text-white shadow' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-lg transition">Universitas</button>
                <button @click="activeTab = 'divisions'" :class="activeTab === 'divisions' ? 'bg-pln-blue text-white shadow' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-lg transition">Divisi</button>
                <button @click="activeTab = 'locations'" :class="activeTab === 'locations' ? 'bg-pln-blue text-white shadow' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-lg transition">Lokasi Geofence</button>
                <button @click="activeTab = 'settings'" :class="activeTab === 'settings' ? 'bg-pln-blue text-white shadow' : 'text-slate-400 hover:text-white'" class="px-3 py-1.5 rounded-lg transition">Pengaturan</button>
            </div>
        </div>

        <!-- TAB 1: USERS -->
        <div x-show="activeTab === 'users'" class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Master Pengguna (Admin & Monitoring)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-800/50">
                                <td class="px-4 py-3 font-semibold text-white">{{ $user->name }}</td>
                                <td class="px-4 py-3">{{ $user->email }}</td>
                                <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-pln-blue/20 text-pln-cyan uppercase">{{ $user->role }}</span></td>
                                <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $user->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: UNIVERSITIES -->
        <div x-show="activeTab === 'universities'" class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Master Universitas</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Universitas</th>
                            <th class="px-4 py-3">Telepon</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach ($universities as $uni)
                            <tr class="hover:bg-slate-800/50">
                                <td class="px-4 py-3 font-bold text-pln-cyan">{{ $uni->code ?? '-' }}</td>
                                <td class="px-4 py-3 font-semibold text-white">{{ $uni->name }}</td>
                                <td class="px-4 py-3">{{ $uni->phone ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: DIVISIONS -->
        <div x-show="activeTab === 'divisions'" class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Master Divisi</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Divisi</th>
                            <th class="px-4 py-3">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach ($divisions as $div)
                            <tr class="hover:bg-slate-800/50">
                                <td class="px-4 py-3 font-bold text-pln-cyan">{{ $div->code ?? '-' }}</td>
                                <td class="px-4 py-3 font-semibold text-white">{{ $div->name }}</td>
                                <td class="px-4 py-3">{{ $div->description ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4: LOCATIONS -->
        <div x-show="activeTab === 'locations'" class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Master Lokasi Kantor & Geofencing</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-300">
                    <thead class="text-xs uppercase bg-slate-950 text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-4 py-3">Nama Lokasi</th>
                            <th class="px-4 py-3">Koordinat (Lat, Long)</th>
                            <th class="px-4 py-3">Radius Geofence</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach ($locations as $loc)
                            <tr class="hover:bg-slate-800/50">
                                <td class="px-4 py-3 font-semibold text-white">{{ $loc->name }}</td>
                                <td class="px-4 py-3 font-mono text-slate-400">{{ $loc->latitude }}, {{ $loc->longitude }}</td>
                                <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-400">{{ $loc->radius_meters }} Meter</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 5: SYSTEM SETTINGS -->
        <div x-show="activeTab === 'settings'" class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-white mb-4">Pengaturan Sistem</h2>
            <form method="POST" action="{{ route('master.settings.update') }}" class="space-y-4 max-w-xl">
                @csrf
                @foreach ($settings as $setting)
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">{{ $setting->label ?? $setting->key }}</label>
                        <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-xs focus:ring-2 focus:ring-pln-blue focus:outline-none">
                    </div>
                @endforeach
                <button type="submit" class="px-4 py-2 bg-pln-blue text-white rounded-xl text-xs font-bold shadow hover:opacity-95">Simpan Pengaturan</button>
            </form>
        </div>
    </div>
</x-app-layout>
