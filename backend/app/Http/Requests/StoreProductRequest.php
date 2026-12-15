<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền admin đã được chặn bằng middleware 'admin'
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->withoutTrashed()],
            'brand_id' => ['nullable', 'integer', Rule::exists('brands', 'id')->withoutTrashed()],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'alpha_dash', 'max:255', 'unique:products,slug'],
            'sku' => ['nullable', 'string', 'max:80', 'unique:products,sku'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_qty' => ['sometimes', 'integer', 'min:0', 'max:1000000000'],
            'gender' => ['sometimes', 'in:unisex,men,women,kids'],
            'material' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
