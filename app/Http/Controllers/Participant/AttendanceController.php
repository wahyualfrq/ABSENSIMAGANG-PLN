<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\HadirAttendanceRequest;
use App\Http\Requests\Attendance\WfhAttendanceRequest;
use App\Models\Attendance;
use App\Models\Participant;
use App\Services\AttendanceService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService
    ) {}

    public function showSelection(): View
    {
        return view('attendance.select');
    }

    public function showHadirForm(Request $request): View|RedirectResponse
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

        return view('attendance.hadir', compact('participant'));
    }

    public function storeHadir(HadirAttendanceRequest $request): RedirectResponse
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

        $photoInput = $request->file('photo') ?? $request->input('photo_base64');

        try {
            $attendance = $this->attendanceService->recordHadir($participant, $request->validated(), $photoInput);
            return redirect()->route('attendance.success', $attendance->id)
                ->with('success', 'Absensi Hadir berhasil dicatat!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function showWfhForm(Request $request): View|RedirectResponse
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

        return view('attendance.wfh', compact('participant'));
    }

    public function storeWfh(WfhAttendanceRequest $request): RedirectResponse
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

        $photoInput = $request->file('photo') ?? $request->input('photo_base64');
        $attachment = $request->file('attachment');

        try {
            $attendance = $this->attendanceService->recordWfh($participant, $request->validated(), $photoInput, $attachment);
            return redirect()->route('attendance.success', $attendance->id)
                ->with('success', 'Absensi WFH berhasil dicatat!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function showPulangForm(Request $request): View|RedirectResponse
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

        return view('attendance.pulang', compact('participant'));
    }

    public function storePulang(Request $request): RedirectResponse
    {
        $request->validate([
            'guest_card_number' => ['required', 'string'],
        ], [
            'guest_card_number.required' => 'Nomor kartu tamu wajib diisi.',
        ]);

        $nim = $request->input('nim');
        $participant = null;

        if ($nim) {
            $participant = Participant::where('nim', $nim)->first();
        }

        if (! $participant) {
            $participant = Participant::where('status', 'active')->first()
                ?? Participant::first();
        }

        if (! $participant) {
            return back()->withInput()->with('error', 'Peserta tidak ditemukan.');
        }

        $photoInput = $request->file('photo') ?? $request->input('photo_base64');

        try {
            $attendance = $this->attendanceService->recordPulang($participant, $request->all(), $photoInput);
            return redirect()->route('attendance.success', $attendance->id)
                ->with('success', 'Absensi Pulang berhasil dicatat!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success(Attendance $attendance): View
    {
        $attendance->load('participant.university', 'participant.division');
        return view('attendance.success', compact('attendance'));
    }

    public function history(Request $request): RedirectResponse
    {
        // History page is removed per latest UX revision requirement
        return redirect()->route('attendance.show');
    }
}
