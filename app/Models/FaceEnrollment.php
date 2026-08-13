<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FaceEnrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'participant_id',
        'face_photo_path',
        'status',
        'external_reference_id',
        'last_verification_at',
    ];

    protected function casts(): array
    {
        return [
            'last_verification_at' => 'datetime',
        ];
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }
}
