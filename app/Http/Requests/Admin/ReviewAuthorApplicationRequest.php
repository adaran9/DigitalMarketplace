<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ReviewAuthorApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:approve,reject'],
            'admin_note' => ['required_if:decision,reject', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function approved(): bool
    {
        return $this->validated('decision') === 'approve';
    }
}
