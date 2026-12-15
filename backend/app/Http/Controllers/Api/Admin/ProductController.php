<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return ProductResource::collection(Product::query()->with(['category', 'brand'])->latest('id')->paginate(12));
    }

    public function store(StoreProductRequest $request)
    {
        // refresh() để lấy cả giá trị mặc định của database
        $product = Product::create($request->validated())->refresh();

        return new ProductResource($product->load(['category', 'brand']));
    }

    public function show(Product $product)
    {
        return new ProductResource($product->load(['category', 'brand']));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return new ProductResource($product->load(['category', 'brand']));
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->noContent();
    }

    public function trashed()
    {
        return ProductResource::collection(Product::onlyTrashed()->with(['category', 'brand'])->latest('deleted_at')->paginate(12));
    }

    public function restore(int $id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        abort_unless($product->category()->exists(), 409, 'Hãy khôi phục danh mục của sản phẩm trước.');
        abort_if(
            $product->brand_id !== null && ! $product->brand()->exists(),
            409,
            'Hãy khôi phục thương hiệu của sản phẩm trước.'
        );

        $product->restore();

        return new ProductResource($product->load(['category', 'brand']));
    }
}
