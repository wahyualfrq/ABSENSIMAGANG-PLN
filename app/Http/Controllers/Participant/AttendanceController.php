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
        $participant = Participant::where('nim', $nim)->first();

        if (! $participant) {
            return redirect()->route('attendance.show')->with('error', 'NIM / NPM peserta tidak ditemukan.');
        }

        if ($participant->status !== 'active') {
            return redirect()->route('attendance.show')->with('error', 'Status akun peserta belum aktif. Silakan hubungi Admin.');
        }

        return view('attendance.hadir', compact('participant'));
    }

    public function storeHadir(HadirAttendanceRequest $request): RedirectResponse
    {
        $participant = Participant::where('nim', $request->input('nim'))->firstOrFail();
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
        $participant = Participant::where('nim', $nim)->first();

        if (! $participant) {
            return redirect()->route('attendance.show')->with('error', 'NIM / NPM peserta tidak ditemukan.');
        }

        if ($participant->status !== 'active') {
            return redirect()->route('attendance.show')->with('error', 'Status akun peserta belum aktif.');
        }

        return view('attendance.wfh', compact('participant'));
    }

    public function storeWfh(WfhAttendanceRequest $request): RedirectResponse
    {
        $participant = Participant::where('nim', $request->input('nim'))->firstOrFail();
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
}
