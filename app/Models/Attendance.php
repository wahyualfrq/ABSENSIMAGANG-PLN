<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'participant_id',
        'attendance_date',
        'type',
        'check_in_time',
        'check_out_time',
        'latitude',
        'longitude',
        'photo_path',
        'guest_card_number',
        'daily_activity',
        'activity_attachment_path',
        'is_late',
        'verification_status',
        'similarity_score',
        'api_request_id',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'latitude' => 'float',
            'longitude' => 'float',
            'is_late' => 'boolean',
            'similarity_score' => 'float',
        ];
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    // Scopes
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('attendance_date', now()->toDateString());
    }

    public function scopeHadir(Builder $query): Builder
    {
        return $query->where('type', 'hadir');
    }

    public function scopeWfh(Builder $query): Builder
    {
        return $query->where('type', 'wfh');
    }

    public function scopeLate(Builder $query): Builder
    {
        return $query->where('is_late', true);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verification_status', 'verified');
    }
}
