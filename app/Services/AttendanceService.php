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
        // 1. Validate Business Rule: Participant must be Active
        if ($participant->status !== 'active') {
            throw new Exception('Akun peserta belum aktif atau telah ditolak.');
        }

        // 2. Check for duplicate attendance today
        $existing = Attendance::where('participant_id', $participant->id)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();

        if ($existing) {
            throw new Exception('Anda sudah melakukan absensi untuk hari ini.');
        }

        // 3. Geofencing Validation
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

        // 4. Save Photo to Storage
        $photoPath = $this->saveAttendancePhoto($participant, $photoInput);

        // 5. Verify Face Recognition (Mock/API)
        $faceResult = $this->faceRecognitionService->verifyFace($participant, $photoPath);
        if (! $faceResult['verified']) {
            throw new Exception('Verifikasi wajah tidak cocok. Silakan coba kembali.');
        }

        // 6. Check Late Status (> 08:00 WIB)
        $workStartTime = SystemSetting::getValue('work_start_time', '08:00');
        $currentTime = now()->format('H:i');
        $isLate = $currentTime > $workStartTime;

        // 7. Store Attendance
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
            'daily_activity' => $data['daily_activity'],
            'activity_attachment_path' => $attachmentPath,
            'is_late' => $isLate,
            'verification_status' => 'verified',
            'similarity_score' => $faceResult['similarity'] ?? 0.95,
            'api_request_id' => $faceResult['request_id'] ?? null,
        ]);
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
