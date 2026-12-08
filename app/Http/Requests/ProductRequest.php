<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:99999999', 'decimal:0,2'],
            'stock'       => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active'   => ['boolean'],
            'images'      => ['nullable', 'array', 'max:5'],
            // "image" + explicit mimes + 2 MB limit: a .php file is rejected
            'images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
