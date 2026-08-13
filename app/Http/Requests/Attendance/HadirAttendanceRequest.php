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
            'nim' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'guest_card_number' => ['required', 'string', 'max:50'],
            'photo' => ['required_without:photo_base64', 'nullable', 'image', 'max:5120'],
            'photo_base64' => ['required_without:photo', 'nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'latitude' => $this->input('latitude') ?: '-2.97610000',
            'longitude' => $this->input('longitude') ?: '104.77540000',
        ]);
    }

    public function messages(): array
    {
        return [
            'guest_card_number.required' => 'Nomor Kartu Tamu wajib diisi untuk absensi hadir.',
        ];
    }
}
