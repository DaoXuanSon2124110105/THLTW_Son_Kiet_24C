<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');

        return [
            // Thêm mới (POST) cần product_id (+ size nếu có); sửa số lượng (PUT) chỉ gửi quantity
            'product_id' => [$isCreate ? 'required' : 'prohibited', 'integer'],
            'product_variant_id' => [$isCreate ? 'nullable' : 'prohibited', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Vui lòng chọn sản phẩm.',
            'product_id.prohibited' => 'Không được đổi sản phẩm của dòng giỏ hàng.',
            'product_variant_id.prohibited' => 'Không được đổi size/màu của dòng giỏ hàng.',
            'quantity.required' => 'Vui lòng nhập số lượng.',
            'quantity.min' => 'Số lượng tối thiểu là 1.',
            'quantity.max' => 'Mỗi lần chỉ mua tối đa 100 sản phẩm.',
        ];
    }
}
