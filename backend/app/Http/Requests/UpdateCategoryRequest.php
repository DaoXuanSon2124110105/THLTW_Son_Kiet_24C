<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền admin đã được chặn bằng middleware 'admin'
    }

    public function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('parent_id')->withoutTrashed()],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['sometimes', 'required', 'alpha_dash', 'max:255', Rule::unique('categories', 'slug')->ignore($this->route('category'))],
            'image' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['sometimes', 'integer', 'between:-100000,100000'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $category = $this->route('category');

            if (! $this->filled('parent_id')) {
                return;
            }

            if ((int) $this->input('parent_id') === $category->id) {
                $validator->errors()->add('parent_id', 'Danh mục không thể là cha của chính nó.');
            } elseif ($category->children()->exists()) {
                $validator->errors()->add('parent_id', 'Danh mục đang có danh mục con, không thể chuyển thành con.');
            }
        }];
    }
}
