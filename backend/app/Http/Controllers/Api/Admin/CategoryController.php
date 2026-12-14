<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return CategoryResource::collection(Category::query()->orderBy('sort_order')->paginate(12));
    }

    public function store(StoreCategoryRequest $request)
    {
        // refresh() để lấy cả giá trị mặc định của database
        $category = Category::create($request->validated())->refresh();

        return new CategoryResource($category);
    }

    public function show(Category $category)
    {
        return new CategoryResource($category);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return new CategoryResource($category);
    }

    public function destroy(Category $category)
    {
        abort_if($category->children()->exists(), 409, 'Danh mục còn danh mục con, không thể xóa.');
        abort_if($category->products()->exists(), 409, 'Danh mục còn sản phẩm, không thể xóa.');

        $category->delete();

        return response()->noContent();
    }
}
