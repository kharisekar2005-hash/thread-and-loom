<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => [
                'nullable',
                'string',
                'max:200',
                Rule::unique('products', 'slug')->ignore($productId),
            ],
            'sku' => [
                'required',
                'string',
                'max:64',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'short_description' => ['nullable', 'string', 'max:320'],
            'description' => ['nullable', 'string', 'max:5000'],
            'fabric_type' => ['required', 'string', 'max:80'],
            'weave_pattern' => ['nullable', 'string', 'max:80'],
            'gsm' => ['nullable', 'integer', 'min:20', 'max:1200'],
            'width_cm' => ['nullable', 'integer', 'min:20', 'max:400'],
            'unit_type' => ['required', 'string', Rule::in(['piece', 'meter'])],
            'price' => ['required', 'numeric', 'min:1', 'max:999999.99'],
            'compare_at_price' => ['nullable', 'numeric', 'min:1', 'max:999999.99'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'care_instructions' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:3072'],
            // Optional initial variant fields when creating a product
            'variant_color_name' => ['nullable', 'string', 'max:60'],
            'variant_color_hex' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'variant_size_label' => ['nullable', 'string', 'max:40'],
            'variant_sku' => ['nullable', 'string', 'max:64', 'unique:product_variants,sku'],
            'variant_stock' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
