<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function index(): View
    {
        return view('reports.index');
    }

    public function download(Request $request): Response
    {
        $type = $request->input('type', 'kehadiran');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        return $this->reportService->generatePdfReport($type, $startDate, $endDate);
    }
}
