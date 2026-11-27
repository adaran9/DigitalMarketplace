<?php

namespace App\Http\Requests\Author;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAuthor();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', Rule::exists(Category::class, 'id')],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:20000'],
            'features_text' => ['nullable', 'string', 'max:3000'],
            'tags_text' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:1', 'max:10000'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'preview_url' => ['nullable', 'url', 'max:255'],
            'file_type' => ['nullable', 'string', 'max:50'],
            'file_size' => ['nullable', 'string', 'max:30'],
            'thumbnail' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
