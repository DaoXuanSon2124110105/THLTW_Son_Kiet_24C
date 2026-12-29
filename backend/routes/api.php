<?php

use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MemberAuthController;
use App\Http\Controllers\Api\MemberPasswordController;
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

// ===== THÀNH VIÊN =====
Route::prefix('auth')->name('auth.')->group(function () {
    // Không cần token
    Route::post('/register', [MemberAuthController::class, 'register'])->middleware('throttle:10,1,member-register')->name('register');
    Route::post('/login', [MemberAuthController::class, 'login'])->middleware('throttle:5,1,member-login')->name('login');

    // Cần token thành viên: auth:sanctum (token hợp lệ) rồi user.type:member (đúng loại, chưa bị khóa)
    Route::middleware(['auth:sanctum', 'user.type:member'])->group(function () {
        Route::post('/logout', [MemberAuthController::class, 'logout'])->name('logout');
        Route::get('/me', [MemberAuthController::class, 'me'])->name('me');

        // Đổi mật khẩu bằng OTP qua email
        Route::post('/password/otp', [MemberPasswordController::class, 'sendOtp'])->middleware('throttle:3,1,member-otp')->name('password.otp');
        Route::put('/password', [MemberPasswordController::class, 'update'])->middleware('throttle:10,1,member-password')->name('password.update');
    });
});

// ===== QUẢN TRỊ =====
Route::prefix('admin')->name('admin.')->group(function () {
    // (1) Đăng nhập: chưa có token nên nằm NGOÀI nhóm middleware
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1,admin-login')->name('login');

    // (2) Mọi route bên dưới bắt buộc có token của admin
    Route::middleware(['auth:sanctum', 'user.type:admin'])->group(function () {
        // Tài khoản quản trị
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/me', [AdminAuthController::class, 'me'])->name('me');
        Route::post('/register', [AdminAuthController::class, 'register'])->name('register');

        // phải đứng trước apiResource, nếu không 'trashed' bị hiểu là {brand}
        Route::get('brands/trashed', [App\Http\Controllers\Api\Admin\BrandController::class, 'trashed'])->name('brands.trashed');
        Route::patch('brands/{id}/restore', [App\Http\Controllers\Api\Admin\BrandController::class, 'restore'])->whereNumber('id')->name('brands.restore');
        Route::apiResource('brands', App\Http\Controllers\Api\Admin\BrandController::class);
        // phải đứng trước apiResource, nếu không 'trashed' bị hiểu là {category}
        Route::get('categories/trashed', [App\Http\Controllers\Api\Admin\CategoryController::class, 'trashed'])->name('categories.trashed');
        Route::patch('categories/{id}/restore', [App\Http\Controllers\Api\Admin\CategoryController::class, 'restore'])->whereNumber('id')->name('categories.restore');
        Route::apiResource('categories', App\Http\Controllers\Api\Admin\CategoryController::class);
        // phải đứng trước apiResource, nếu không 'trashed' bị hiểu là {product}
        Route::get('products/trashed', [App\Http\Controllers\Api\Admin\ProductController::class, 'trashed'])->name('products.trashed');
        Route::patch('products/{id}/restore', [App\Http\Controllers\Api\Admin\ProductController::class, 'restore'])->whereNumber('id')->name('products.restore');
        Route::apiResource('products', App\Http\Controllers\Api\Admin\ProductController::class);
    });
});
