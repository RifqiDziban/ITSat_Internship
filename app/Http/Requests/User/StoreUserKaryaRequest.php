<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserKaryaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,zip,rar,jpg,jpeg,png,doc,docx,ppt,pptx,xls,xlsx|max:15360'
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul karya harus diisi.',
            'judul.max' => 'Judul karya maksimal 255 karakter.',
            'file.required' => 'File karya harus diupload.',
            'file.mimes' => 'Format file yang diizinkan: pdf, zip, rar, jpg, jpeg, png, doc, docx, ppt, pptx, xls, xlsx.',
            'file.max' => 'Ukuran file maksimal 15MB.',
        ];
    }
}
