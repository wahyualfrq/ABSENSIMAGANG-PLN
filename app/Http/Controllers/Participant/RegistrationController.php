<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Participant\RegisterParticipantRequest;
use App\Models\Participant;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(
        protected RegistrationService $registrationService
    ) {}

    public function showRegistrationForm(): View
    {
        $formData = $this->registrationService->getRegistrationFormData();
        return view('registration.form', $formData);
    }

    public function register(RegisterParticipantRequest $request): RedirectResponse
    {
        $participant = $this->registrationService->registerParticipant($request->validated());

        return redirect()->route('face-enrollment.show', $participant->id)
            ->with('success', 'Data pendaftaran berhasil disimpan. Silakan lakukan pendaftaran wajah (Face Enrollment).');
    }

    public function status(Participant $participant): View
    {
        return view('registration.status', compact('participant'));
    }
}
