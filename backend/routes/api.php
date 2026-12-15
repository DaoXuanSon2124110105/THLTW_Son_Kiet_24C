<?php

use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);
Route::get('/brands', [BrandController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // phải đứng trước apiResource, nếu không 'trashed' bị hiểu là {brand}
    Route::get('brands/trashed', [\App\Http\Controllers\Api\Admin\BrandController::class, 'trashed'])->name('brands.trashed');
    Route::patch('brands/{id}/restore', [\App\Http\Controllers\Api\Admin\BrandController::class, 'restore'])->whereNumber('id')->name('brands.restore');
    Route::apiResource('brands', \App\Http\Controllers\Api\Admin\BrandController::class);
    // phải đứng trước apiResource, nếu không 'trashed' bị hiểu là {category}
    Route::get('categories/trashed', [\App\Http\Controllers\Api\Admin\CategoryController::class, 'trashed'])->name('categories.trashed');
    Route::patch('categories/{id}/restore', [\App\Http\Controllers\Api\Admin\CategoryController::class, 'restore'])->whereNumber('id')->name('categories.restore');
    Route::apiResource('categories', \App\Http\Controllers\Api\Admin\CategoryController::class);
    // phải đứng trước apiResource, nếu không 'trashed' bị hiểu là {product}
    Route::get('products/trashed', [\App\Http\Controllers\Api\Admin\ProductController::class, 'trashed'])->name('products.trashed');
    Route::patch('products/{id}/restore', [\App\Http\Controllers\Api\Admin\ProductController::class, 'restore'])->whereNumber('id')->name('products.restore');
    Route::apiResource('products', \App\Http\Controllers\Api\Admin\ProductController::class);
});
