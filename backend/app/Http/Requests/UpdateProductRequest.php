<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền admin đã được chặn bằng middleware 'admin'
    }

    public function rules(): array
    {
        return [
            'category_id' => ['sometimes', 'required', 'integer', Rule::exists('categories', 'id')->withoutTrashed()],
            'brand_id' => ['nullable', 'integer', Rule::exists('brands', 'id')->withoutTrashed()],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['sometimes', 'required', 'alpha_dash', 'max:255', Rule::unique('products', 'slug')->ignore($this->route('product'))],
            'sku' => ['nullable', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($this->route('product'))],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0', 'max:9999999999999'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'stock_qty' => ['sometimes', 'integer', 'min:0', 'max:1000000000'],
            'gender' => ['sometimes', 'in:unisex,men,women,kids'],
            'material' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // PATCH có thể chỉ gửi 1 trong 2 giá, nên so với giá đang lưu
            $product = $this->route('product');
            $price = $this->input('price', $product->price);
            $salePrice = $this->exists('sale_price') ? $this->input('sale_price') : $product->sale_price;

            if ($salePrice !== null && (float) $salePrice >= (float) $price) {
                $validator->errors()->add('sale_price', 'Giá khuyến mãi phải nhỏ hơn giá gốc.');
            }
        }];
    }
}
