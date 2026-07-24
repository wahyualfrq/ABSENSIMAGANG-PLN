<?php

namespace App\Http\Requests\Participant;

use Illuminate\Foundation\Http\FormRequest;

class RegisterParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nik' => ['required', 'string', 'digits:16', 'unique:participants,nik'],
            'nim' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'university_id' => ['required', 'exists:universities,id'],
            'study_program' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'division_id' => ['required', 'exists:divisions,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'mentor_name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar dalam sistem.',
            'nim.required' => 'NIM / NPM wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai magang harus sama atau setelah tanggal mulai magang.',
        ];
    }
}
