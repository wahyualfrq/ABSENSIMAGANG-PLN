<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leave\LeaveRequestApprovalRequest;
use App\Models\LeaveRequest;
use App\Services\LeaveRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLeaveRequestController extends Controller
{
    public function __construct(
        protected LeaveRequestService $leaveService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $leaveRequests = $this->leaveService->getPaginatedLeaveRequests(15, $status);

        return view('admin.leave-requests.index', compact('leaveRequests', 'status'));
    }

    public function process(LeaveRequestApprovalRequest $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        if (auth()->user()?->isMonitoring()) {
            return back()->with('error', 'Role Monitoring tidak diizinkan mengubah data (Read-Only).');
        }

        if ($request->input('action') === 'approve') {
            $this->leaveService->approve($leaveRequest);
            return back()->with('success', 'Pengajuan izin/sakit berhasil disetujui.');
        }

        $this->leaveService->reject($leaveRequest, $request->input('rejection_reason'));
        return back()->with('success', 'Pengajuan izin/sakit ditolak.');
    }
}
