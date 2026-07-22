<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Participant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ReportService
{
    /**
     * Generate PDF Report based on type and date filters.
     */
    public function generatePdfReport(string $type, ?string $startDate = null, ?string $endDate = null): Response
    {
        $startDate = $startDate ?? now()->startOfMonth()->toDateString();
        $endDate = $endDate ?? now()->endOfMonth()->toDateString();

        $data = [];
        $title = 'Laporan Absensi Peserta Magang';

        switch ($type) {
            case 'wfh':
                $title = 'Laporan Absensi Work From Home (WFH)';
                $records = Attendance::with(['participant.university', 'participant.division'])
                    ->wfh()
                    ->whereBetween('attendance_date', [$startDate, $endDate])
                    ->latest('attendance_date')
                    ->get();
                break;

            case 'izin_sakit':
                $title = 'Laporan Pengajuan Izin dan Sakit';
                $records = LeaveRequest::with(['participant.university', 'participant.division', 'approver'])
                    ->whereBetween('request_date', [$startDate, $endDate])
                    ->latest('request_date')
                    ->get();
                break;

            case 'participants':
                $title = 'Laporan Data Peserta Magang';
                $records = Participant::with(['university', 'division', 'location'])
                    ->latest()
                    ->get();
                break;

            case 'kehadiran':
            default:
                $title = 'Laporan Rekapitulasi Kehadiran Peserta Magang';
                $records = Attendance::with(['participant.university', 'participant.division', 'participant.location'])
                    ->whereBetween('attendance_date', [$startDate, $endDate])
                    ->latest('attendance_date')
                    ->get();
                break;
        }

        $pdf = Pdf::loadView('reports.pdf-template', [
            'title' => $title,
            'type' => $type,
            'records' => $records,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'printedBy' => auth()->user()?->name ?? 'Administrator',
            'printedAt' => now()->format('d F Y H:i') . ' WIB',
        ])->setPaper('a4', 'landscape');

        return $pdf->download(str_replace(' ', '_', strtolower($title)) . '_' . date('Ymd_His') . '.pdf');
    }
}
