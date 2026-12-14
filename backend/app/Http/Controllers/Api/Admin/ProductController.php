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
        abort_if(
            $product->orderItems()->exists() || $product->stockTransactionItems()->exists(),
            409,
            'Sản phẩm đã có đơn hàng hoặc phiếu kho, hãy ẩn (status = false) thay vì xóa.'
        );

        $product->delete();

        return response()->noContent();
    }
}
