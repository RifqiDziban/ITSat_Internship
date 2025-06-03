<?php

namespace App\Http\Requests\Reviewer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReviewerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Sesuaikan jika ada otorisasi khusus
    }

    public function rules(): array
    {
        return [
            'no_handphone' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'gender' => 'required',
            'password' => 'nullable|min:6',
            'photo_profile' => 'nullable|image|max:2048',
        ];
    }
}
