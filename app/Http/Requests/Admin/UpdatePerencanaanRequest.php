<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePerencanaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Atur jika ingin pembatasan hak akses
    }

    public function rules(): array
    {
        return [
            'jobdesk' => 'required|array|min:1|max:5',
            'jobdesk.*' => 'required|string|in:IT Support,IT Operation,Full Stack Developer,Web Developer,Mobile Developer,Data Science,Data Analyst,System Analyst,UI/UX,IT Enterprise,IT Governance',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'fee' => 'nullable|string|max:20' // hanya validasi tipe string di sini, proses pembersihan nanti di controller
        ];
    }

    public function messages(): array
    {
        return [
            'jobdesk.required' => 'Pilih setidaknya satu jobdesk.',
            'jobdesk.*.in' => 'Jobdesk yang dipilih tidak valid.',
            'fee.max' => 'Fee terlalu panjang.',
        ];
    }
}
