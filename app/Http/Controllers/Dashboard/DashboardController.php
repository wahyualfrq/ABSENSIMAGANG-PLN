<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function index(Request $request): View
    {
        $search = $request->query('search');
        $metrics = $this->dashboardService->getDashboardMetrics($search);
        return view('dashboard.index', $metrics);
    }
}
