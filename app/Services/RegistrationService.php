<?php

namespace App\Services;

use App\Models\Division;
use App\Models\Location;
use App\Models\Participant;
use App\Models\University;

class RegistrationService
{
    public function getRegistrationFormData(): array
    {
        return [
            'universities' => University::orderBy('name')->get(),
            'divisions' => Division::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ];
    }

    public function registerParticipant(array $data): Participant
    {
        $data['status'] = 'pending';
        if (empty($data['nim'])) {
            $data['nim'] = '-';
        }
        return Participant::create($data);
    }
}
