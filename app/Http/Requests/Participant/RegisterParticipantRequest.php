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
            'nik' => ['required', 'regex:/^[0-9]+$/', 'digits:16', 'unique:participants,nik'],
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'gender' => ['required', 'string', 'in:Laki-laki,Perempuan'],
            'university_name_display' => ['required', 'string'],
            'university_id' => ['required', 'exists:universities,id'],
            'nim' => ['nullable', 'string', 'max:50'],
            'study_program' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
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
            // NIK
            'nik.required' => 'NIK wajib diisi.',
            'nik.regex' => 'NIK hanya boleh berisi angka.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',

            // Nama Lengkap
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal terdiri dari 3 karakter.',

            // Jenis Kelamin
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin wajib dipilih.',

            // Asal Universitas
            'university_name_display.required' => 'Asal universitas wajib diisi.',
            'university_id.required' => 'Asal universitas wajib diisi.',

            // NIM / NPM
            'nim.required' => 'NIM/NPM wajib diisi.',
            'nim.regex' => 'NIM/NPM hanya boleh berisi angka.',
            'nim.unique' => 'NIM/NPM sudah digunakan.',

            // Program Studi
            'study_program.required' => 'Program studi wajib diisi.',

            // Nomor HP
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka.',
            'phone.min' => 'Nomor HP harus terdiri dari 10–15 digit.',
            'phone.max' => 'Nomor HP harus terdiri dari 10–15 digit.',

            // Divisi Penempatan
            'division_id.required' => 'Divisi penempatan wajib dipilih.',
            'division_id.exists' => 'Divisi penempatan tidak valid.',

            // Lokasi Penempatan
            'location_id.required' => 'Lokasi penempatan wajib dipilih.',
            'location_id.exists' => 'Lokasi penempatan tidak valid.',

            // Mentor
            'mentor_name.required' => 'Nama mentor wajib diisi.',

            // Tanggal Magang
            'start_date.required' => 'Tanggal mulai wajib dipilih.',
            'end_date.required' => 'Tanggal selesai wajib dipilih.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}
