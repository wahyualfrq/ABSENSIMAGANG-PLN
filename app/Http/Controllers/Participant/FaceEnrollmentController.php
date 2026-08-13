<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Participant\FaceEnrollmentRequest;
use App\Models\Participant;
use App\Services\FaceEnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FaceEnrollmentController extends Controller
{
    public function __construct(
        protected FaceEnrollmentService $faceEnrollmentService
    ) {}

    public function show(Participant $participant): View
    {
        return view('registration.face-enrollment', compact('participant'));
    }

    public function store(FaceEnrollmentRequest $request, Participant $participant): RedirectResponse
    {
        $photoInput = $request->file('photo') ?? $request->input('photo_base64');
        $this->faceEnrollmentService->processEnrollment($participant, $photoInput);

        return redirect()->route('register.status', $participant->id)
            ->with('success', 'Pendaftaran foto wajah berhasil. Data Anda sedang ditinjau oleh Admin.');
    }
}
