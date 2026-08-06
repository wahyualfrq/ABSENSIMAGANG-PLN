<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Participant;
use App\Models\SystemSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Exception;

class AttendanceService
{
    public function __construct(
        protected LocationService $locationService,
        protected FaceRecognitionService $faceRecognitionService
    ) {}

    /**
     * Process On-Site (Hadir) Attendance.
     */
    public function recordHadir(Participant $participant, array $data, UploadedFile|string $photoInput): Attendance
    {
        if ($participant->status !== 'active') {
            throw new Exception('Akun peserta belum aktif atau telah ditolak.');
        }

        $existing = Attendance::where('participant_id', $participant->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();

        if ($existing) {
            throw new Exception('Anda sudah melakukan absensi untuk hari ini.');
        }

        $officeLocation = $participant->location;
        if (! $officeLocation) {
            throw new Exception('Lokasi kantor penempatan tidak ditemukan.');
        }

        $withinRadius = $this->locationService->isWithinRadius(
            (float) $data['latitude'],
            (float) $data['longitude'],
            $officeLocation->latitude,
            $officeLocation->longitude,
            $officeLocation->radius_meters
        );

        if (! $withinRadius) {
            throw new Exception('Posisi Anda berada di luar radius kantor penempatan (' . $officeLocation->radius_meters . 'm).');
        }

        $photoPath = $this->saveAttendancePhoto($participant, $photoInput);

        $faceResult = $this->faceRecognitionService->verifyFace($participant, $photoPath);
        if (! $faceResult['verified']) {
            throw new Exception('Verifikasi wajah tidak cocok. Silakan coba kembali.');
        }

        $workStartTime = SystemSetting::getValue('work_start_time', '08:00');
        $currentTime = now()->format('H:i');
        $isLate = $currentTime > $workStartTime;

        return Attendance::create([
            'participant_id' => $participant->id,
            'attendance_date' => now()->toDateString(),
            'type' => 'hadir',
            'check_in_time' => now()->toTimeString(),
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'photo_path' => $photoPath,
            'guest_card_number' => $data['guest_card_number'] ?? null,
            'is_late' => $isLate,
            'verification_status' => 'verified',
            'similarity_score' => $faceResult['similarity'] ?? 0.95,
            'api_request_id' => $faceResult['request_id'] ?? null,
        ]);
    }

    /**
     * Process Work From Home (WFH) Attendance.
     */
    public function recordWfh(Participant $participant, array $data, UploadedFile|string $photoInput, ?UploadedFile $attachment = null): Attendance
    {
        if ($participant->status !== 'active') {
            throw new Exception('Akun peserta belum aktif atau telah ditolak.');
        }

        $existing = Attendance::where('participant_id', $participant->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();

        if ($existing) {
            throw new Exception('Anda sudah melakukan absensi untuk hari ini.');
        }

        $photoPath = $this->saveAttendancePhoto($participant, $photoInput);

        $attachmentPath = null;
        if ($attachment) {
            $attachmentPath = $attachment->store('wfh_activities', 'public');
        }

        $faceResult = $this->faceRecognitionService->verifyFace($participant, $photoPath);
        if (! $faceResult['verified']) {
            throw new Exception('Verifikasi wajah tidak cocok. Silakan coba kembali.');
        }

        $workStartTime = SystemSetting::getValue('work_start_time', '08:00');
        $currentTime = now()->format('H:i');
        $isLate = $currentTime > $workStartTime;

        return Attendance::create([
            'participant_id' => $participant->id,
            'attendance_date' => now()->toDateString(),
            'type' => 'wfh',
            'check_in_time' => now()->toTimeString(),
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'photo_path' => $photoPath,
            'daily_activity' => $data['daily_activity'] ?? null,
            'activity_attachment_path' => $attachmentPath,
            'is_late' => $isLate,
            'verification_status' => 'verified',
            'similarity_score' => $faceResult['similarity'] ?? 0.95,
            'api_request_id' => $faceResult['request_id'] ?? null,
        ]);
    }

    /**
     * Process Check-out (Pulang) Attendance.
     */
    public function recordPulang(Participant $participant, array $data, UploadedFile|string $photoInput): Attendance
    {
        if ($participant->status !== 'active') {
            throw new Exception('Akun peserta belum aktif atau telah ditolak.');
        }

        $existing = Attendance::where('participant_id', $participant->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();

        if (! $existing) {
            throw new Exception('Belum ada data presensi masuk untuk hari ini.');
        }

        if ($existing->check_out_time) {
            throw new Exception('Anda sudah melakukan presensi pulang untuk hari ini.');
        }

        // Validate guest card number match for 'hadir'
        if ($existing->type === 'hadir') {
            $inputCard = trim($data['guest_card_number'] ?? '');
            if ($inputCard !== $existing->guest_card_number) {
                throw new Exception('Nomor kartu tidak sesuai dengan data presensi masuk.');
            }
        }

        // Save photo documentation
        $photoPath = $this->saveAttendancePhoto($participant, $photoInput);

        // Update check_out_time
        $existing->update([
            'check_out_time' => now()->toTimeString(),
        ]);

        return $existing;
    }

    private function saveAttendancePhoto(Participant $participant, UploadedFile|string $photoInput): string
    {
        if ($photoInput instanceof UploadedFile) {
            return $photoInput->store('attendances', 'public');
        }

        $imageParts = explode(';base64,', $photoInput);
        $imageTypeAux = explode('image/', $imageParts[0]);
        $imageType = $imageTypeAux[1] ?? 'jpg';
        $imageBase64 = base64_decode($imageParts[1] ?? $photoInput);

        $fileName = 'attendances/att_' . $participant->id . '_' . time() . '.' . $imageType;
        Storage::disk('public')->put($fileName, $imageBase64);
        return $fileName;
    }
}
