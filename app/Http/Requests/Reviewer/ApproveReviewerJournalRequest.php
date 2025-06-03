<?php

namespace App\Http\Requests\Reviewer;

use Illuminate\Foundation\Http\FormRequest;

class ApproveReviewerJournalRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Atur sesuai kebutuhan autentikasi
    }

    public function rules()
    {
        return [
            'action' => 'required|in:approve,reject',
            'comment' => 'required_if:action,reject|string|max:500',
        ];
    }
}
