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
            'nim' => ['required', 'string', 'exists:participants,nim'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'daily_activity' => ['required', 'string', 'min:10'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'photo' => ['required_without:photo_base64', 'nullable', 'image', 'max:5120'],
            'photo_base64' => ['required_without:photo', 'nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'daily_activity.required' => 'Deskripsi aktivitas harian WFH wajib diisi.',
            'daily_activity.min' => 'Deskripsi aktivitas minimal 10 karakter.',
        ];
    }
}
