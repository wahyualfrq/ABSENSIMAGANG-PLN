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
        $participants = $this->verificationService->getAllParticipants(6, $status);
        
        $today = \Carbon\Carbon::now()->format('Y-m-d');
        
        $totalParticipants = Participant::count();
        $activeParticipants = Participant::where('status', 'active')
            ->where(function($q) use ($today) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
            })->count();
        $finishedParticipants = Participant::where('status', 'finished')
            ->orWhere(function($q) use ($today) {
                $q->where('status', 'active')->where('end_date', '<', $today);
            })->count();
        
        $divisions = \App\Models\Division::orderBy('name')->get();
        $locations = \App\Models\Location::orderBy('name')->get();
        $universities = \App\Models\University::orderBy('name')->get();

        return view('admin.verifications.index', compact(
            'participants', 'status', 'totalParticipants', 'activeParticipants',
            'finishedParticipants', 'divisions', 'locations', 'universities'
        ));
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

    public function update(Request $request, Participant $participant): RedirectResponse
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:16',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|string|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
            'division_id' => 'required|exists:divisions,id',
            'location_id' => 'required|exists:locations,id',
            'mentor_name' => 'required|string|max:255',
            'status' => 'required|in:pending,active,finished,rejected',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $participant->update($validated);

        return back()->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Participant $participant): RedirectResponse
    {
        $participant->delete();
        return back()->with('success', 'Data peserta magang berhasil dihapus.');
    }
}
