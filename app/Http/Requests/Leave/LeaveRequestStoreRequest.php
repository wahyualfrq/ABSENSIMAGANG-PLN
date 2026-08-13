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
            'nim' => ['nullable', 'string'],
            'request_type' => ['required', 'in:izin,sakit'],
            'request_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'request_type.required' => 'Jenis Pengajuan wajib dipilih.',
            'request_type.in' => 'Jenis Pengajuan harus berupa Izin atau Sakit.',
            'request_date.required' => 'Tanggal Pengajuan wajib dipilih.',
            'reason.required' => 'Alasan pengajuan wajib diisi.',
            'reason.min' => 'Alasan pengajuan minimal 5 karakter.',
        ];
    }
}
