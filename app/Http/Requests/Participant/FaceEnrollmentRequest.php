<?php

namespace App\Http\Requests\Participant;

use Illuminate\Foundation\Http\FormRequest;

class FaceEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'photo' => ['required_without:photo_base64', 'nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
            'photo_base64' => ['required_without:photo', 'nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'photo.required_without' => 'Foto wajah wajib diunggah atau diambil menggunakan kamera.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
