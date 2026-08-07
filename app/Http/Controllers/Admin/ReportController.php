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

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $search = $request->query('search');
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

        // Realtime Search (Nama, Universitas, Divisi, Mentor)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mentor_name', 'like', "%{$search}%")
                  ->orWhereHas('university', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('division', function ($d) use ($search) {
                      $d->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Status Filter
        if ($status && $status !== 'all') {
            if ($status === 'active') {
                $query->whereIn('status', ['verified', 'active'])->where(function($q) use ($today) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
                });
            } elseif ($status === 'finished') {
                $query->where(function($q) use ($today) {
                    $q->where('status', 'finished')
                      ->orWhere(function($sub) use ($today) {
                          $sub->whereIn('status', ['verified', 'active'])->where('end_date', '<', $today);
                      });
                });
            }
        }

        // Division Filter
        if ($divisionId && $divisionId !== 'all') {
            $query->where('division_id', $divisionId);
        }

        // University Filter
        if ($universityId && $universityId !== 'all') {
            $query->where('university_id', $universityId);
        }

        // Periode Start Date Filter
        if ($startDate) {
            $query->where('start_date', '>=', $startDate);
        }

        // Periode End Date Filter
        if ($endDate) {
            $query->where('end_date', '<=', $endDate);
        }

        // Database Pagination (10 Peserta Per Halaman)
        $participants = $query->latest()->paginate(10)->withQueryString();

        // Summary Cards (Realtime Database Count)
        $totalParticipants = Participant::whereIn('status', ['verified', 'active', 'finished'])->count();
        if ($totalParticipants === 0) {
            $totalParticipants = Participant::count();
        }

        $activeParticipants = Participant::whereIn('status', ['verified', 'active'])
            ->where(function($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            })->count();

        $finishedParticipants = Participant::where('status', 'finished')
            ->orWhere(function($q) use ($today) {
                $q->whereIn('status', ['verified', 'active'])->where('end_date', '<', $today);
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
            'search',
            'status',
            'divisionId',
            'universityId',
            'startDate',
            'endDate'
        ));
    }

    public function download(Request $request): Response
    {
        return $this->reportService->generatePdfReport($request);
    }

    public function exportExcel(Request $request): Response
    {
        return $this->reportService->generateExcelReport($request);
    }
}
