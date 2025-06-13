<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserPerencanaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jobdesk' => 'required|array|min:1|max:5',
            'jobdesk.*' => 'required|string|in:IT Support,IT Operation,Full Stack Developer,Web Developer,Mobile Developer,Data Science,Data Analyst,System Analyst,UI/UX,IT Enterprise,IT Governance',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ];
    }

    public function messages(): array
    {
        return [
            'jobdesk.required' => 'Pilih setidaknya satu jobdesk.',
            'jobdesk.*.in' => 'Jobdesk yang dipilih tidak valid.',
            'tanggal_akhir.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ];
    }
}
