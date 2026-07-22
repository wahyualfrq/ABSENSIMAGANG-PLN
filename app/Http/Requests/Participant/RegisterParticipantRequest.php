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
            'nim' => ['required', 'string', 'max:50', 'unique:participants,nim'],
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
            'nim.unique' => 'NIM / NPM sudah terdaftar dalam sistem.',
            'end_date.after_or_equal' => 'Tanggal selesai magang harus sama atau setelah tanggal mulai magang.',
        ];
    }
}
