<?php

namespace App\Http\Requests\Reviewer;

use Illuminate\Foundation\Http\FormRequest;

class ApproveReviewerJournalBlockRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Atur sesuai kebutuhan autentikasi
    }

    public function rules()
    {
        return [
            'user_id' => 'required|exists:users,id',
            'status' => 'required|array',
            'status.*' => 'in:approve,reject',
            'comments' => 'nullable|array',
            'comments.*' => 'nullable|string|max:500',
        ];
    }
}
