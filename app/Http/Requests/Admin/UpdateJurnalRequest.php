<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJurnalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Ubah sesuai kebutuhan otorisasi
    }

    public function rules(): array
    {
        return [
            'task' => 'required|string|max:10000|not_regex:/<script\b[^>]*>(.*?)<\/script>/i',
        ];
    }

    public function messages(): array
    {
        return [
            'task.required' => 'Task tidak boleh kosong.',
            'task.string' => 'Task harus berupa teks.',
            'task.max' => 'Task maksimal 10000 karakter.',
        ];
    }
}
