<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Cart;
use Illuminate\Http\Request;

trait ResolvesCart
{
    /**
     * Tìm giỏ hàng của thành viên đang đăng nhập.
     * Route đã gắn auth:sanctum + user.type:member nên $request->user() luôn là thành viên.
     * $create = true: chưa có giỏ thì tạo mới.
     */
    protected function findCart(Request $request, bool $create = false): ?Cart
    {
        $cart = $request->user()->cart();

        return $create ? $cart->firstOrCreate() : $cart->first();
    }

    /** Nạp sẵn dòng giỏ + sản phẩm (kể cả đã xóa mềm) + biến thể + mã khuyến mãi: tránh N+1 trong Resource. */
    protected function loadCart(Cart $cart): Cart
    {
        return $cart->load([
            'items.product' => fn ($q) => $q->withTrashed(),
            'items.variant',
            'promotion',
        ]);
    }
}
