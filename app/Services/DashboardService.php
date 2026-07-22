<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Participant;

class DashboardService
{
    public function getDashboardMetrics(): array
    {
        $today = now()->toDateString();

        return [
            'total_participants' => Participant::count(),
            'active_participants' => Participant::active()->count(),
            'pending_participants' => Participant::pending()->count(),
            'today_hadir' => Attendance::today()->hadir()->count(),
            'today_wfh' => Attendance::today()->wfh()->count(),
            'today_late' => Attendance::today()->late()->count(),
            'today_leave' => LeaveRequest::whereDate('request_date', $today)->approved()->count(),
            'recent_attendances' => Attendance::with(['participant.university', 'participant.division'])
                ->latest()
                ->take(10)
                ->get(),
        ];
    }
}
