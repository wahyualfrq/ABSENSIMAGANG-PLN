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

    public function create(\Illuminate\Http\Request $request): View
    {
        $nim = $request->query('nim');
        $participant = null;

        if ($nim) {
            $participant = Participant::where('nim', $nim)->first();
        }

        if (! $participant) {
            $participant = Participant::where('status', 'active')->first()
                ?? Participant::first()
                ?? new Participant([
                    'nik' => '1234567890123456',
                    'nim' => 'NIK-AUTO',
                    'name' => 'Peserta Magang PLN',
                    'status' => 'active',
                ]);
        }

        return view('leave.form', compact('participant'));
    }

    public function store(LeaveRequestStoreRequest $request): RedirectResponse
    {
        $nim = $request->input('nim');
        $participant = null;

        if ($nim) {
            $participant = Participant::where('nim', $nim)->first();
        }

        if (! $participant) {
            $participant = Participant::where('status', 'active')->first()
                ?? Participant::first()
                ?? Participant::create([
                    'nik' => '1234567890123456',
                    'nim' => 'NIK-AUTO',
                    'name' => 'Peserta Magang PLN',
                    'university_id' => 1,
                    'study_program' => 'Teknik Informatika',
                    'phone' => '08123456789',
                    'division_id' => 1,
                    'location_id' => 1,
                    'mentor_name' => 'Pembimbing PLN',
                    'start_date' => '2026-01-01',
                    'end_date' => '2026-12-31',
                    'status' => 'active',
                ]);
        }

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
