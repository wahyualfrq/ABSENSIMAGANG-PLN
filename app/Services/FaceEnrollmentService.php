<?php

namespace App\Services;

use App\Models\FaceEnrollment;
use App\Models\Participant;
use Illuminate\Http\UploadedFile;

class FaceEnrollmentService
{
    public function __construct(
        protected FaceRecognitionService $faceRecognitionService
    ) {}

    public function processEnrollment(Participant $participant, UploadedFile|string $photoInput): FaceEnrollment
    {
        // 1. Save Photo to Storage
        if ($photoInput instanceof UploadedFile) {
            $path = $photoInput->store('faces', 'public');
        } else {
            // Base64 Data URL processing if taken via WebCam
            $imageParts = explode(';base64,', $photoInput);
            $imageTypeAux = explode('image/', $imageParts[0]);
            $imageType = $imageTypeAux[1] ?? 'jpg';
            $imageBase64 = base64_decode($imageParts[1] ?? $photoInput);

            $fileName = 'faces/face_' . $participant->id . '_' . time() . '.' . $imageType;
            \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $imageBase64);
            $path = $fileName;
        }

        // 2. Call Face Recognition Service (Mock/API)
        $apiResult = $this->faceRecognitionService->enrollFace($participant, $path);

        // 3. Create or Update FaceEnrollment record
        return FaceEnrollment::updateOrCreate(
            ['participant_id' => $participant->id],
            [
                'face_photo_path' => $path,
                'status' => $apiResult['verified'] ? 'verified' : 'rejected',
                'external_reference_id' => $apiResult['request_id'] ?? null,
                'last_verification_at' => now(),
            ]
        );
    }
}
