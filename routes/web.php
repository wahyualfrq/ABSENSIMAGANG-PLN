<?php

use App\Http\Controllers\Admin\AdminLeaveRequestController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Master\MasterController;
use App\Http\Controllers\Participant\AttendanceController;
use App\Http\Controllers\Participant\FaceEnrollmentController;
use App\Http\Controllers\Participant\LeaveRequestController;
use App\Http\Controllers\Participant\RegistrationController;
use Illuminate\Support\Facades\Route;

// Redirect root to login or dashboard
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Guest Only Routes (Form Login Admin & Monitoring)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Public Participant Routes (Tanpa Login / Tanpa Middleware Guest)
// Public Registration & Face Enrollment
Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])->name('register.show');
Route::post('/register', [RegistrationController::class, 'register'])->name('register.store');
Route::get('/register/status/{participant}', [RegistrationController::class, 'status'])->name('register.status');

Route::get('/register/face-enrollment/{participant}', [FaceEnrollmentController::class, 'show'])->name('face-enrollment.show');
Route::post('/register/face-enrollment/{participant}', [FaceEnrollmentController::class, 'store'])->name('face-enrollment.store');

// Public Attendance Portal (Hadir, WFH, Pulang, History)
Route::get('/attendance', [AttendanceController::class, 'showSelection'])->name('attendance.show');
Route::get('/attendance/hadir', [AttendanceController::class, 'showHadirForm'])->name('attendance.hadir');
Route::post('/attendance/hadir', [AttendanceController::class, 'storeHadir'])->name('attendance.hadir.store');
Route::get('/attendance/wfh', [AttendanceController::class, 'showWfhForm'])->name('attendance.wfh');
Route::post('/attendance/wfh', [AttendanceController::class, 'storeWfh'])->name('attendance.wfh.store');
Route::get('/attendance/pulang', [AttendanceController::class, 'showPulangForm'])->name('attendance.pulang');
Route::post('/attendance/pulang', [AttendanceController::class, 'storePulang'])->name('attendance.pulang.store');
Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
Route::get('/attendance/success/{attendance}', [AttendanceController::class, 'success'])->name('attendance.success');

// Public Leave Request Portal
Route::get('/leave', [LeaveRequestController::class, 'create'])->name('leave.create');
Route::post('/leave', [LeaveRequestController::class, 'store'])->name('leave.store');

// Authenticated Routes (Admin & Monitoring)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin & Monitoring Verification List & Edit
    Route::get('/verifications', [AdminVerificationController::class, 'index'])->name('verifications.index');
    Route::get('/verifications/{participant}/edit', [AdminVerificationController::class, 'edit'])->name('verifications.edit');
    Route::get('/verifications/{participant}', [AdminVerificationController::class, 'show'])->name('verifications.show');
    Route::post('/verifications/{participant}', [AdminVerificationController::class, 'verify'])->name('verifications.verify');

    // Admin & Monitoring Leave Request List
    Route::get('/admin/leave-requests', [AdminLeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::post('/admin/leave-requests/{leaveRequest}', [AdminLeaveRequestController::class, 'process'])->name('leave-requests.process');

    // Reports PDF & Excel
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::match(['get', 'post'], '/reports/download', [ReportController::class, 'download'])->name('reports.download');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Admin Only Master Data Routes
    Route::middleware(\App\Http\Middleware\CheckRole::class.':admin')->prefix('master')->name('master.')->group(function () {
        Route::get('/', [MasterController::class, 'index'])->name('index');

        // Users
        Route::post('/users', [MasterController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [MasterController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [MasterController::class, 'destroyUser'])->name('users.destroy');

        // Universities
        Route::post('/universities', [MasterController::class, 'storeUniversity'])->name('universities.store');
        Route::put('/universities/{university}', [MasterController::class, 'updateUniversity'])->name('universities.update');
        Route::delete('/universities/{university}', [MasterController::class, 'destroyUniversity'])->name('universities.destroy');

        // Divisions
        Route::post('/divisions', [MasterController::class, 'storeDivision'])->name('divisions.store');
        Route::put('/divisions/{division}', [MasterController::class, 'updateDivision'])->name('divisions.update');
        Route::delete('/divisions/{division}', [MasterController::class, 'destroyDivision'])->name('divisions.destroy');

        // Locations
        Route::post('/locations', [MasterController::class, 'storeLocation'])->name('locations.store');
        Route::put('/locations/{location}', [MasterController::class, 'updateLocation'])->name('locations.update');
        Route::delete('/locations/{location}', [MasterController::class, 'destroyLocation'])->name('locations.destroy');

        // Settings
        Route::post('/settings', [MasterController::class, 'updateSettings'])->name('settings.update');
    });

    // Data Peserta Magang & Participants routes
    Route::get('/participants', [AdminVerificationController::class, 'participantsList'])->name('participants.index');
    Route::put('/participants/{participant}', [AdminVerificationController::class, 'update'])->name('participants.update');
    Route::delete('/participants/{participant}', [AdminVerificationController::class, 'destroy'])->name('participants.destroy');
    Route::get('/attendances', [AdminVerificationController::class, 'participantsList'])->name('attendances.index');
});
