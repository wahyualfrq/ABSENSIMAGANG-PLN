<?php

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;

class HadirAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'exists:participants,nim'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'guest_card_number' => ['required', 'string', 'max:50'],
            'photo' => ['required_without:photo_base64', 'nullable', 'image', 'max:5120'],
            'photo_base64' => ['required_without:photo', 'nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.exists' => 'NIM / NPM tidak ditemukan.',
            'guest_card_number.required' => 'Nomor Kartu Tamu wajib diisi untuk absensi hadir.',
            'latitude.required' => 'Posisi GPS wajib diaktifkan.',
        ];
    }
}
