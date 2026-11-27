<?php

namespace App\Http\Requests\Catalog;

use App\DTOs\ProductFilters;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductFilterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(array_keys(ProductFilters::SORTS))],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function filters(): ProductFilters
    {
        return ProductFilters::fromArray($this->validated());
    }
}
