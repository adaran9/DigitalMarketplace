<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserTypeRequest extends FormRequest
{
    public function rules(): array
    {
        return ['user_type' => ['required', Rule::enum(UserType::class)]];
    }
}
