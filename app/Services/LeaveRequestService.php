<?php

namespace App\Services;

use App\Models\LeaveRequest;
use App\Models\Participant;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class LeaveRequestService
{
    public function createLeaveRequest(Participant $participant, array $data, ?UploadedFile $attachment = null): LeaveRequest
    {
        if ($participant->status !== 'active') {
            throw new Exception('Akun peserta belum aktif.');
        }

        // Check if leave request or attendance already exists for this date
        $existingLeave = LeaveRequest::where('participant_id', $participant->id)
            ->whereDate('request_date', $data['request_date'])
            ->first();

        if ($existingLeave) {
            throw new Exception('Anda sudah membuat pengajuan izin/sakit untuk tanggal tersebut.');
        }

        $attachmentPath = null;
        if ($attachment) {
            $attachmentPath = $attachment->store('leave_attachments', 'public');
        }

        return LeaveRequest::create([
            'participant_id' => $participant->id,
            'request_type' => $data['request_type'],
            'request_date' => $data['request_date'],
            'reason' => $data['reason'],
            'attachment_path' => $attachmentPath,
            'status' => 'pending',
        ]);
    }

    public function getPaginatedLeaveRequests(int $perPage = 15, ?string $statusFilter = null): LengthAwarePaginator
    {
        $query = LeaveRequest::with(['participant.university', 'participant.division', 'approver']);

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        return $query->latest('request_date')->paginate($perPage);
    }

    public function approve(LeaveRequest $leaveRequest): bool
    {
        return $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
    }

    public function reject(LeaveRequest $leaveRequest, string $reason): bool
    {
        return $leaveRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }
}
