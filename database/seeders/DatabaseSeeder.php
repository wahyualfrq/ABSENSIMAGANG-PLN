<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Location;
use App\Models\SystemSetting;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (Admin & Monitoring)
        User::firstOrCreate(
            ['email' => 'admin@pln.co.id'],
            [
                'name' => 'Administrator PLN',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'monitoring@pln.co.id'],
            [
                'name' => 'Monitoring PLN',
                'password' => Hash::make('password'),
                'role' => 'monitoring',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'monitoring@pln.ac.id'],
            [
                'name' => 'Monitoring PLN',
                'password' => Hash::make('password'),
                'role' => 'monitoring',
                'is_active' => true,
            ]
        );

        // 2. Seed System Settings
        $settings = [
            ['key' => 'work_start_time', 'value' => '08:00', 'label' => 'Jam Masuk Kerja'],
            ['key' => 'late_tolerance_minutes', 'value' => '0', 'label' => 'Toleransi Keterlambatan (menit)'],
            ['key' => 'geofence_radius_meters', 'value' => '100', 'label' => 'Radius Geofencing (meter)'],
            ['key' => 'face_recognition_mock', 'value' => 'true', 'label' => 'Status Mock Face Recognition'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::setValue($setting['key'], $setting['value'], $setting['label']);
        }

        // 3. Seed Universities
        $universities = [
            ['name' => 'Universitas Sriwijaya', 'code' => 'UNSRI', 'address' => 'Palembang - Indralaya', 'phone' => '0711-580069'],
            ['name' => 'UIN Raden Fatah Palembang', 'code' => 'UINRF', 'address' => 'Jl. Prof. K. H. Zainal Abidin Fikri, Palembang', 'phone' => '0711-354668'],
            ['name' => 'Universitas Multi Data Palembang', 'code' => 'UMDP', 'address' => 'Jl. Rajawali No. 14, Palembang', 'phone' => '0711-376400'],
        ];

        foreach ($universities as $uni) {
            University::firstOrCreate(['code' => $uni['code']], $uni);
        }

        // 4. Seed Divisions
        $divisions = [
            ['name' => 'Keuangan, Komunikasi & Umum', 'code' => 'KKU', 'description' => 'Divisi Keuangan, Komunikasi, dan Umum PLN UID S2JB'],
            ['name' => 'Niaga', 'code' => 'NGA', 'description' => 'Divisi Niaga dan Pelayanan Pelanggan'],
            ['name' => 'Perencanaan & Pengadaan', 'code' => 'PENG', 'description' => 'Divisi Perencanaan Sistem dan Pengadaan'],
            ['name' => 'Distribusi', 'code' => 'DIS', 'description' => 'Divisi Distribusi Tenaga Listrik'],
            ['name' => 'Keselamatan & Kesehatan Kerja (K3)', 'code' => 'K3', 'description' => 'Divisi K3 dan Lindungan Lingkungan'],
            ['name' => 'UP3 Palembang', 'code' => 'UP3-PLG', 'description' => 'Unit Pelaksana Pelayanan Pelanggan Palembang'],
        ];

        foreach ($divisions as $div) {
            Division::firstOrCreate(['code' => $div['code']], $div);
        }

        // 5. Seed Locations
        $locations = [
            [
                'name' => 'PT PLN (Persero) UID S2JB',
                'address' => 'Jl. Kapten A. Rivai No.37, Sungai Pangeran, Kec. Ilir Timur I, Palembang, Sumatera Selatan 30129',
                'latitude' => -2.97610000,
                'longitude' => 104.77540000,
                'radius_meters' => 100,
            ],
            [
                'name' => 'UP3 Palembang',
                'address' => 'Jl. Eka Bakti No. 2, Palembang, Sumatera Selatan 30129',
                'latitude' => -2.97720000,
                'longitude' => 104.77600000,
                'radius_meters' => 100,
            ],
        ];

        foreach ($locations as $loc) {
            Location::firstOrCreate(['name' => $loc['name']], $loc);
        }
    }
}
