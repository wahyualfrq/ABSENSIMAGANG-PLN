<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Participant;

class DashboardService
{
    public function getDashboardMetrics(?string $search = null): array
    {
        $today = now()->toDateString();
        $activeCount = Participant::active()->count();
        $totalParticipants = Participant::count();

        $todayHadir = Attendance::today()->hadir()->count();
        $todayWfh = Attendance::today()->wfh()->count();
        $todayLeave = LeaveRequest::whereDate('request_date', $today)->count();

        // 1. Peserta yang belum Absen (Search Filterable)
        $attendedParticipantIds = Attendance::today()->pluck('participant_id')->toArray();
        $unabsentQuery = Participant::active()
            ->whereNotIn('id', $attendedParticipantIds)
            ->with('division');

        if (!empty($search)) {
            $unabsentQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('division', function ($d) use ($search) {
                      $d->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $unabsentParticipants = $unabsentQuery->take(10)->get();

        // 2. Earliest & Latest Check-in
        $earliestCheckin = Attendance::today()
            ->whereNotNull('check_in_time')
            ->with('participant')
            ->orderBy('check_in_time', 'asc')
            ->first();

        $latestCheckin = Attendance::today()
            ->whereNotNull('check_in_time')
            ->with('participant')
            ->orderBy('check_in_time', 'desc')
            ->first();

        // 3. Average Check-in Time
        $todayAttendancesTimes = Attendance::today()
            ->whereNotNull('check_in_time')
            ->pluck('check_in_time');

        $avgTimeFormatted = '-';
        if ($todayAttendancesTimes->isNotEmpty()) {
            $totalSeconds = 0;
            foreach ($todayAttendancesTimes as $timeStr) {
                $parts = explode(':', $timeStr);
                $seconds = ($parts[0] * 3600) + ($parts[1] * 60) + ($parts[2] ?? 0);
                $totalSeconds += $seconds;
            }
            $avgSeconds = (int) ($totalSeconds / $todayAttendancesTimes->count());
            $hours = str_pad(floor($avgSeconds / 3600), 2, '0', STR_PAD_LEFT);
            $minutes = str_pad(floor(($avgSeconds % 3600) / 60), 2, '0', STR_PAD_LEFT);
            $avgTimeFormatted = "{$hours}.{$minutes}";
        }

        // 4. Attendance Rate Percentage
        $totalPresentToday = $todayHadir + $todayWfh;
        $attendanceRate = $activeCount > 0 
            ? round(($totalPresentToday / $activeCount) * 100) . '%'
            : '0%';

        // 5. Riwayat Absen Hari Ini (Database Pagination 10 Items per Page)
        $recentQuery = Attendance::today()
            ->with(['participant.university', 'participant.division', 'participant.faceEnrollment']);

        if (!empty($search)) {
            $recentQuery->whereHas('participant', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('division', function ($d) use ($search) {
                      $d->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $recentAttendances = $recentQuery->latest()->paginate(10)->withQueryString();

        return [
            'total_participants'     => $totalParticipants,
            'active_participants'    => $activeCount,
            'pending_participants'   => Participant::pending()->count(),
            'today_hadir'            => $todayHadir,
            'today_wfh'              => $todayWfh,
            'today_late'             => Attendance::today()->late()->count(),
            'today_leave'            => $todayLeave,
            'unabsent_participants'  => $unabsentParticipants,
            'earliest_checkin'       => $earliestCheckin,
            'latest_checkin'         => $latestCheckin,
            'avg_checkin_time'       => $avgTimeFormatted,
            'attendance_rate'        => $attendanceRate,
            'recent_attendances'     => $recentAttendances,
            'search'                 => $search,
        ];
    }
}
