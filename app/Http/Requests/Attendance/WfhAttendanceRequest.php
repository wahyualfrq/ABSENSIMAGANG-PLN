<?php

namespace App\Http\Requests\Attendance;

use Illuminate\Foundation\Http\FormRequest;

class WfhAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'daily_activity' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'photo' => ['required_without:photo_base64', 'nullable', 'image', 'max:5120'],
            'photo_base64' => ['required_without:photo', 'nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'daily_activity' => $this->input('daily_activity') ?: 'Kegiatan WFH Peserta Magang PLN',
            'latitude' => $this->input('latitude') ?: '-2.97610000',
            'longitude' => $this->input('longitude') ?: '104.77540000',
        ]);
    }

    public function messages(): array
    {
        return [
            'daily_activity.required' => 'Deskripsi aktivitas harian WFH wajib diisi.',
        ];
    }
}
