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

    public function success(Attendance $attendance): View
    {
        $attendance->load('participant.university', 'participant.division');
        return view('attendance.success', compact('attendance'));
    }

    public function history(Request $request): View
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
                    'study_program' => 'Teknik Informatika',
                    'status' => 'active',
                ]);
        }

        $participantId = $participant->id ?? 0;

        // Build filtered attendance query
        $query = Attendance::with('participant')
            ->where('participant_id', $participantId);

        if ($request->filled('start_date')) {
            $query->whereDate('attendance_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('attendance_date', '<=', $request->end_date);
        }
        if ($request->filled('status')) {
            if ($request->status === 'terlambat') {
                $query->where('is_late', true);
            } elseif (in_array($request->status, ['hadir', 'wfh'])) {
                $query->where('type', $request->status);
            }
        }

        $attendances = $query->latest('attendance_date')->paginate(10)->withQueryString();

        // Compute real stats from ALL attendance records (no date filter for summary)
        $allAttendances = Attendance::where('participant_id', $participantId)->get();
        $stats = [
            'total_hadir'    => $allAttendances->where('type', 'hadir')->count(),
            'total_wfh'      => $allAttendances->where('type', 'wfh')->count(),
            'total_izin'     => \App\Models\LeaveRequest::where('participant_id', $participantId)->count(),
            'total_terlambat' => $allAttendances->where('is_late', true)->count(),
        ];

        return view('attendance.history', compact('participant', 'attendances', 'stats'));
    }
}
