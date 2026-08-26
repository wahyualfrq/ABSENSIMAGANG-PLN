<?php

use App\Http\Controllers\Api\ApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes for SIMAGANG React Frontend Integration
|--------------------------------------------------------------------------
*/

// Authentication
Route::post('/login', [ApiController::class, 'login']);

// Dashboard Data
Route::get('/dashboard', [ApiController::class, 'dashboard']);

// Peserta Magang
Route::get('/peserta', [ApiController::class, 'peserta']);

// Absensi
Route::get('/absensi', [ApiController::class, 'absensi']);

// Konfirmasi Izin / Pengajuan
Route::get('/pengajuan', [ApiController::class, 'pengajuan']);
Route::get('/leave-requests', [ApiController::class, 'pengajuan']);

// Laporan & Exports
Route::get('/laporan', [ApiController::class, 'laporan']);
Route::get('/reports', [ApiController::class, 'laporan']);
Route::get('/laporan/export/pdf', [ApiController::class, 'exportPdf']);
Route::get('/laporan/export/excel', [ApiController::class, 'exportExcel']);
