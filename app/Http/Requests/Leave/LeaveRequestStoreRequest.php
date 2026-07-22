<?php

namespace App\Http\Requests\Leave;

use Illuminate\Foundation\Http\FormRequest;

class LeaveRequestStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim' => ['required', 'string', 'exists:participants,nim'],
            'request_type' => ['required', 'in:izin,sakit'],
            'request_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.exists' => 'NIM / NPM peserta tidak terdaftar.',
            'request_type.in' => 'Jenis pengajuan harus berupa Izin atau Sakit.',
            'reason.required' => 'Alasan pengajuan izin/sakit wajib diisi.',
        ];
    }
}
