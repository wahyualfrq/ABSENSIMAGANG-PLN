<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerificationRequest;
use App\Models\Participant;
use App\Services\AdminVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminVerificationController extends Controller
{
    public function __construct(
        protected AdminVerificationService $verificationService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $participants = $this->verificationService->getAllParticipants(15, $status);

        return view('admin.verifications.index', compact('participants', 'status'));
    }

    public function show(Participant $participant): View
    {
        $participant->load(['university', 'division', 'location', 'faceEnrollment', 'verifier']);
        return view('admin.verifications.show', compact('participant'));
    }

    public function verify(VerificationRequest $request, Participant $participant): RedirectResponse
    {
        if ($request->input('action') === 'approve') {
            $this->verificationService->approve($participant);
            return redirect()->route('verifications.index')
                ->with('success', 'Peserta ' . $participant->name . ' telah berhasil disetujui (Aktif).');
        }

        $this->verificationService->reject($participant, $request->input('rejection_reason'));
        return redirect()->route('verifications.index')
            ->with('success', 'Pendaftaran peserta ' . $participant->name . ' telah ditolak.');
    }
}
