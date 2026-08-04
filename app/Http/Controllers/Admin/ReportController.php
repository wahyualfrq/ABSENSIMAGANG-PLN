<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Participant;
use App\Models\University;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $divisionId = $request->query('division_id');
        $universityId = $request->query('university_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Participant::with([
            'university',
            'division',
            'attendances',
            'leaveRequests'
        ]);

        $today = now()->format('Y-m-d');

        if ($status && $status !== 'all') {
            if ($status === 'active') {
                $query->where('status', 'active')->where(function($q) use ($today) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
                });
            } elseif ($status === 'finished') {
                $query->where(function($q) use ($today) {
                    $q->where('status', 'finished')
                      ->orWhere(function($sub) use ($today) {
                          $sub->where('status', 'active')->where('end_date', '<', $today);
                      });
                });
            }
        }

        if ($divisionId && $divisionId !== 'all') {
            $query->where('division_id', $divisionId);
        }

        if ($universityId && $universityId !== 'all') {
            $query->where('university_id', $universityId);
        }

        if ($startDate) {
            $query->where('start_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('end_date', '<=', $endDate);
        }

        $participants = $query->latest()->paginate(10)->withQueryString();

        $totalParticipants = Participant::count();
        $activeParticipants = Participant::where('status', 'active')
            ->where(function($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            })->count();
        $finishedParticipants = Participant::where('status', 'finished')
            ->orWhere(function($q) use ($today) {
                $q->where('status', 'active')->where('end_date', '<', $today);
            })->count();

        $divisions = Division::orderBy('name')->get();
        $universities = University::orderBy('name')->get();

        return view('reports.index', compact(
            'participants',
            'totalParticipants',
            'activeParticipants',
            'finishedParticipants',
            'divisions',
            'universities',
            'status',
            'divisionId',
            'universityId',
            'startDate',
            'endDate'
        ));
    }

    public function download(Request $request): Response
    {
        $type = $request->input('type', 'kehadiran');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        return $this->reportService->generatePdfReport($type, $startDate, $endDate);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $status = $request->query('status');
        $divisionId = $request->query('division_id');
        $universityId = $request->query('university_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Participant::with(['university', 'division', 'attendances', 'leaveRequests']);
        $today = now()->format('Y-m-d');

        if ($status && $status !== 'all') {
            if ($status === 'active') {
                $query->where('status', 'active')->where(function($q) use ($today) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
                });
            } elseif ($status === 'finished') {
                $query->where(function($q) use ($today) {
                    $q->where('status', 'finished')
                      ->orWhere(function($sub) use ($today) {
                          $sub->where('status', 'active')->where('end_date', '<', $today);
                      });
                });
            }
        }

        if ($divisionId && $divisionId !== 'all') {
            $query->where('division_id', $divisionId);
        }

        if ($universityId && $universityId !== 'all') {
            $query->where('university_id', $universityId);
        }

        if ($startDate) {
            $query->where('start_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('end_date', '<=', $endDate);
        }

        $participants = $query->latest()->get();

        $fileName = 'laporan_peserta_magang_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($participants) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['Nama', 'Universitas', 'Divisi', 'Mentor', 'Periode Magang', 'Hadir', 'Izin', 'Sakit', 'Alpa', 'Status']);

            foreach ($participants as $p) {
                $hadir = $p->attendances->whereIn('type', ['hadir', 'wfh'])->count();
                $izin = $p->leaveRequests->where('request_type', 'izin')->where('status', 'approved')->count();
                $sakit = $p->leaveRequests->where('request_type', 'sakit')->where('status', 'approved')->count();
                $alpa = $p->attendances->where('status', 'alpa')->count();

                $periode = ($p->start_date ? $p->start_date->format('d/m/Y') : '') . ' - ' . ($p->end_date ? $p->end_date->format('d/m/Y') : '');
                $statusLabel = $p->computed_status_label;

                fputcsv($file, [
                    $p->name,
                    $p->university->name ?? '-',
                    $p->division->name ?? '-',
                    $p->mentor_name ?? '-',
                    $periode,
                    $hadir,
                    $izin,
                    $sakit,
                    $alpa,
                    $statusLabel
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
