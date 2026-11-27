<?php

namespace App\Http\Requests\Engagement;

use Illuminate\Foundation\Http\FormRequest;

class AuthorApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->isAuthor();
    }

    public function rules(): array
    {
        return [
            'portfolio_url' => ['required', 'url', 'max:255'],
            'specialty' => ['required', 'string', 'max:100'],
            'about' => ['required', 'string', 'min:30', 'max:3000'],
            'terms' => ['accepted'],
        ];
    }
}
