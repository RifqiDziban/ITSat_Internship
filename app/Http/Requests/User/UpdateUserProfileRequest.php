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
            'photo_profile' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'asal_kampus' => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'semester' => 'required|string|max:2',
            'lama_magang' => 'required|string|max:50',
            'no_handphone' => 'required|string|max:15',
            'tempat_lahir' => 'required|string|max:75',
            'tanggal_lahir' => 'required|date',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string|max:255',
            'ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'password' => 'nullable|min:8',
        ];
    }
}
