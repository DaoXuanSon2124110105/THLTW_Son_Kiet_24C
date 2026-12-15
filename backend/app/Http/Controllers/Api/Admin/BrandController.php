<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        return BrandResource::collection(Brand::query()->orderBy('sort_order')->paginate(12));
    }

    public function store(StoreBrandRequest $request)
    {
        // refresh() để lấy cả giá trị mặc định của database
        $brand = Brand::create($request->validated())->refresh();

        return new BrandResource($brand);
    }

    public function show(Brand $brand)
    {
        return new BrandResource($brand);
    }

    public function update(UpdateBrandRequest $request, Brand $brand)
    {
        $brand->update($request->validated());

        return new BrandResource($brand);
    }

    public function destroy(Brand $brand)
    {
        abort_if($brand->products()->exists(), 409, 'Thương hiệu còn sản phẩm, không thể xóa.');

        $brand->delete();

        return response()->noContent();
    }

    public function trashed()
    {
        return BrandResource::collection(Brand::onlyTrashed()->latest('deleted_at')->paginate(12));
    }

    public function restore(int $id)
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);

        $brand->restore();

        return new BrandResource($brand);
    }
}
