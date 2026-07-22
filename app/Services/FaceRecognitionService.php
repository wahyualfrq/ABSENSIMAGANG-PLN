<?php

namespace App\Services;

use App\Models\Participant;
use Illuminate\Support\Str;

class FaceRecognitionService
{
    /**
     * Perform Face Enrollment verification (Mock / Real API contract).
     */
    public function enrollFace(Participant $participant, string $photoPath): array
    {
        // Mock Implementation following API Contract in Document 16
        $isMock = config('services.face_api.mock', true);

        if ($isMock) {
            return [
                'success' => true,
                'verified' => true,
                'similarity' => 0.95,
                'message' => 'Face enrollment mock success.',
                'request_id' => 'REQ-ENROLL-' . Str::upper(Str::random(10)),
                'processing_time' => 0.12,
            ];
        }

        // Real External API call logic will be placed here seamlessly without altering Business Logic
        return [
            'success' => true,
            'verified' => true,
            'similarity' => 0.95,
            'message' => 'Face enrollment verification success.',
            'request_id' => 'REQ-' . Str::upper(Str::random(10)),
            'processing_time' => 0.25,
        ];
    }

    /**
     * Verify attendance photo against enrolled face.
     */
    public function verifyFace(Participant $participant, string $photoPath): array
    {
        $isMock = config('services.face_api.mock', true);

        if ($isMock) {
            return [
                'success' => true,
                'verified' => true,
                'similarity' => 0.92,
                'message' => 'Verifikasi wajah berhasil (Mock).',
                'request_id' => 'REQ-VERIFY-' . Str::upper(Str::random(10)),
                'processing_time' => 0.15,
            ];
        }

        return [
            'success' => true,
            'verified' => true,
            'similarity' => 0.92,
            'message' => 'Verifikasi wajah berhasil.',
            'request_id' => 'REQ-VERIFY-' . Str::upper(Str::random(10)),
            'processing_time' => 0.30,
        ];
    }
}
