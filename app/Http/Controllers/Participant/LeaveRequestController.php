<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leave\LeaveRequestStoreRequest;
use App\Models\Participant;
use App\Services\LeaveRequestService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function __construct(
        protected LeaveRequestService $leaveService
    ) {}

    public function create(): View
    {
        return view('leave.form');
    }

    public function store(LeaveRequestStoreRequest $request): RedirectResponse
    {
        $participant = Participant::where('nim', $request->input('nim'))->firstOrFail();
        $attachment = $request->file('attachment');

        try {
            $this->leaveService->createLeaveRequest($participant, $request->validated(), $attachment);
            return redirect()->route('leave.create')
                ->with('success', 'Pengajuan izin/sakit berhasil dikirim! Menunggu persetujuan Admin.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
