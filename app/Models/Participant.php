<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Participant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nik',
        'nim',
        'name',
        'gender',
        'university_id',
        'study_program',
        'phone',
        'division_id',
        'location_id',
        'mentor_name',
        'start_date',
        'end_date',
        'status',
        'rejection_reason',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    // Relationships
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function faceEnrollment(): HasOne
    {
        return $this->hasOne(FaceEnrollment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    public function scopeFinished(Builder $query): Builder
    {
        return $query->where('status', 'finished');
    }

    // Accessors for Dynamic Progress & Status
    public function getProgressAttribute(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }

        $start = \Carbon\Carbon::parse($this->start_date)->startOfDay();
        $end = \Carbon\Carbon::parse($this->end_date)->startOfDay();
        $today = \Carbon\Carbon::now()->startOfDay();

        if ($today->lt($start)) {
            return 0;
        }

        if ($today->gte($end)) {
            return 100;
        }

        $totalDays = max(1, $start->diffInDays($end));
        $passedDays = max(0, $start->diffInDays($today));

        return min(100, max(0, (int) round(($passedDays / $totalDays) * 100)));
    }

    public function getComputedStatusAttribute(): string
    {
        if ($this->status === 'rejected') {
            return 'rejected';
        }
        if ($this->status === 'pending') {
            return 'pending';
        }

        return $this->progress >= 100 ? 'finished' : 'active';
    }

    public function getComputedStatusLabelAttribute(): string
    {
        return match ($this->computed_status) {
            'finished' => 'Selesai',
            'active' => 'Aktif',
            'pending' => 'Pending',
            'rejected' => 'Ditolak',
            default => 'Aktif',
        };
    }
}
