<?php

namespace App\Services;

use App\Models\Participant;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class AdminVerificationService
{
    public function getPendingParticipants(int $perPage = 10): LengthAwarePaginator
    {
        return Participant::with(['university', 'division', 'location', 'faceEnrollment'])
            ->pending()
            ->latest()
            ->paginate($perPage);
    }

    public function getAllParticipants(int $perPage = 10, ?string $statusFilter = null): LengthAwarePaginator
    {
        $query = Participant::with(['university', 'division', 'location', 'faceEnrollment']);

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        return $query->latest()->paginate($perPage);
    }

    public function approve(Participant $participant): bool
    {
        return $participant->update([
            'status' => 'active',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function reject(Participant $participant, string $reason): bool
    {
        return $participant->update([
            'status' => 'rejected',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }
}
