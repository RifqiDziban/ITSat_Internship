<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ubah jika ingin menambahkan logika otorisasi
    }

    public function rules(): array
    {
        return [
            'photo_profile' => 'nullable|image|max:2048',
            'asal_kampus' => 'required',
            'jurusan' => 'required|string|max:100',
            'semester' => 'required|string|max:20',
            'lama_magang' => 'nullable|string|max:50',
            'no_handphone' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'gender' => 'required',
            'alamat' => 'required',
            'ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:6',
        ];
    }
}
