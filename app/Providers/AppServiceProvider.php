<?php

namespace App\Providers;

use App\Models\FaceEnrollment;
use App\Models\LeaveRequest;
use App\Models\Participant;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set Carbon Bahasa Indonesia locale
        Carbon::setLocale('id');

        // View Composer for Admin Topbar Notifications
        View::composer('components.admin-topbar', function ($view) {
            $notifications = collect();

            // 1. Activity from Leave Requests (Pengajuan Izin / Sakit)
            try {
                $leaveRequests = LeaveRequest::with('participant')
                    ->latest()
                    ->take(5)
                    ->get();

                foreach ($leaveRequests as $lr) {
                    $name = $lr->participant->name ?? 'Peserta';
                    $typeStr = strtolower($lr->leave_type ?? 'izin') === 'sakit' ? 'sakit' : 'izin';
                    $status = strtolower($lr->status ?? 'pending');

                    if ($status === 'pending') {
                        $title = "Pengajuan {$typeStr} baru";
                        $message = "{$name} mengajukan {$typeStr}.";
                        $badgeBg = "bg-amber-100 text-amber-800";
                    } elseif ($status === 'approved' || $status === 'verified') {
                        $title = "Pengajuan {$typeStr} disetujui";
                        $message = "Izin {$name} telah disetujui.";
                        $badgeBg = "bg-emerald-100 text-emerald-800";
                    } else {
                        $title = "Pengajuan {$typeStr} ditolak";
                        $message = "Izin {$name} telah ditolak.";
                        $badgeBg = "bg-rose-100 text-rose-800";
                    }

                    $notifications->push([
                        'title'      => $title,
                        'message'    => $message,
                        'time'       => $lr->created_at ? $lr->created_at->diffForHumans() : 'Baru saja',
                        'created_at' => $lr->created_at ?? now(),
                        'badge_bg'   => $badgeBg,
                    ]);
                }
            } catch (\Exception $e) {
                // Ignore if table not present
            }

            // 2. Activity from Participants (Registrasi & Status Konfirmasi Akun)
            try {
                $participants = Participant::latest()->take(5)->get();
                foreach ($participants as $p) {
                    $status = strtolower($p->status ?? 'pending');

                    if ($status === 'pending') {
                        $title = "Menunggu konfirmasi akun";
                        $message = "{$p->name} mendaftar & menunggu konfirmasi.";
                        $badgeBg = "bg-blue-100 text-blue-800";
                    } elseif ($status === 'verified' || $status === 'active') {
                        $title = "Akun berhasil diverifikasi";
                        $message = "Akun {$p->name} telah diverifikasi.";
                        $badgeBg = "bg-emerald-100 text-emerald-800";
                    } else {
                        $title = "Akun ditolak";
                        $message = "Pendaftaran {$p->name} ditolak.";
                        $badgeBg = "bg-rose-100 text-rose-800";
                    }

                    $notifications->push([
                        'title'      => $title,
                        'message'    => $message,
                        'time'       => $p->created_at ? $p->created_at->diffForHumans() : 'Baru saja',
                        'created_at' => $p->created_at ?? now(),
                        'badge_bg'   => $badgeBg,
                    ]);
                }
            } catch (\Exception $e) {
                // Ignore if table not present
            }

            // 3. Activity from Face Enrollment (Penyelesaian Face Enrollment)
            try {
                $faceEnrollments = FaceEnrollment::with('participant')->latest()->take(5)->get();
                foreach ($faceEnrollments as $fe) {
                    $name = $fe->participant->name ?? 'Peserta';
                    $notifications->push([
                        'title'      => "Face Enrollment Selesai",
                        'message'    => "{$name} menyelesaikan Face Enrollment.",
                        'time'       => $fe->created_at ? $fe->created_at->diffForHumans() : 'Baru saja',
                        'created_at' => $fe->created_at ?? now(),
                        'badge_bg'   => "bg-cyan-100 text-cyan-800",
                    ]);
                }
            } catch (\Exception $e) {
                // Ignore if table not present
            }

            // Sort all system activities chronologically (newest first)
            $sortedNotifications = $notifications->sortByDesc('created_at')->take(8)->values();

            // Calculate Badge Count (Total Pending Items in System)
            $pendingLeaveCount = LeaveRequest::where('status', 'pending')->count();
            $pendingParticipantCount = Participant::where('status', 'pending')->count();
            $adminNotificationCount = $pendingLeaveCount + $pendingParticipantCount;

            $view->with([
                'adminNotifications'     => $sortedNotifications,
                'adminNotificationCount' => $adminNotificationCount,
            ]);
        });
    }
}
