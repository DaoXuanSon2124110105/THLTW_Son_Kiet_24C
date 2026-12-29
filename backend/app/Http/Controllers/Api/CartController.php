<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ResolvesCart;
use App\Http\Controllers\Controller;
use App\Http\Requests\CartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ResolvesCart;

    /** GET /api/cart — Xem giỏ hàng */
    public function index(Request $request): CartResource|JsonResponse
    {
        $cart = $this->findCart($request);

        if (! $cart) {
            return response()->json(['data' => CartResource::empty()]);
        }

        return new CartResource($this->loadCart($cart));
    }

    /** POST /api/cart/items — Thêm sản phẩm (đã có trong giỏ thì cộng dồn) */
    public function store(CartItemRequest $request): JsonResponse
    {
        $product = Product::active()->find($request->integer('product_id'));

        if (! $product) {
            return response()->json(['message' => 'Sản phẩm không tồn tại hoặc đã ngừng bán.'], 404);
        }

        // Sản phẩm có size/màu thì bắt buộc chọn; sản phẩm không có biến thể thì không được gửi
        $variant = null;
        $hasVariants = $product->variants()->active()->exists();
        $variantId = $request->input('product_variant_id');

        if ($hasVariants) {
            if (! $variantId) {
                return $this->invalid('product_variant_id', 'Vui lòng chọn size/màu.');
            }
            $variant = $product->variants()->active()->find($variantId);
            if (! $variant) {
                return response()->json(['message' => 'Size/màu không tồn tại hoặc đã ngừng bán.'], 404);
            }
        } elseif ($variantId) {
            return $this->invalid('product_variant_id', 'Sản phẩm này không có lựa chọn size/màu.');
        }

        $cart = $this->findCart($request, create: true);
        $item = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant?->id)
            ->first();
        $newQty = ($item?->quantity ?? 0) + $request->integer('quantity');

        if ($newQty > 100) {
            return $this->invalid('quantity', 'Mỗi dòng giỏ hàng tối đa 100 sản phẩm.');
        }
        $stock = $variant ? $variant->stock_qty : $product->stock_qty;
        if ($newQty > $stock) {
            return $this->outOfStock($product, $stock);
        }

        $price = CartResource::priceOf(
            (new \App\Models\CartItem(['product_variant_id' => $variant?->id]))->setRelation('product', $product)->setRelation('variant', $variant)
        );

        $cart->items()->updateOrCreate(
            ['product_id' => $product->id, 'product_variant_id' => $variant?->id],
            ['quantity' => $newQty, 'unit_price' => $price],
        );

        return (new CartResource($this->loadCart($cart)))->response()->setStatusCode(201);
    }

    /** PUT /api/cart/items/{itemId} — Sửa số lượng */
    public function update(CartItemRequest $request, int $itemId): CartResource|JsonResponse
    {
        $cart = $this->findCart($request);
        abort_if(! $cart, 404, 'Giỏ hàng trống.');

        // Chỉ tìm trong giỏ của chính người gọi -> đoán id của người khác cũng không sửa được
        $item = $cart->items()->with(['product' => fn ($q) => $q->withTrashed(), 'variant'])->findOrFail($itemId);

        $product = $item->product;
        if ($product->deleted_at !== null || ! $product->status || ($item->variant && ! $item->variant->status)) {
            return response()->json(['message' => 'Sản phẩm đã ngừng bán, vui lòng xóa khỏi giỏ.'], 422);
        }

        $stock = $item->variant ? $item->variant->stock_qty : $product->stock_qty;
        if ($request->integer('quantity') > $stock) {
            return $this->outOfStock($product, $stock);
        }

        $item->update(['quantity' => $request->integer('quantity')]);

        return new CartResource($this->loadCart($cart));
    }

    /** DELETE /api/cart/items/{itemId} — Xóa 1 dòng */
    public function destroy(Request $request, int $itemId): CartResource
    {
        $cart = $this->findCart($request);
        abort_if(! $cart, 404, 'Giỏ hàng trống.');

        $cart->items()->findOrFail($itemId)->delete();

        return new CartResource($this->loadCart($cart));
    }

    /** DELETE /api/cart/items — Xóa nhiều dòng một lần. Body: {"ids":[1,2,3]} */
    public function destroyMany(Request $request): CartResource
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['integer', 'distinct'],
        ], [
            'ids.required' => 'Vui lòng chọn các dòng cần xóa.',
        ]);

        $cart = $this->findCart($request);
        abort_if(! $cart, 404, 'Giỏ hàng trống.');

        // whereIn trên giỏ của chính mình: id của người khác bị bỏ qua, không xóa nhầm
        $cart->items()->whereIn('id', $data['ids'])->delete();

        return new CartResource($this->loadCart($cart));
    }

    /** DELETE /api/cart — Xóa toàn bộ giỏ (kể cả mã khuyến mãi đang áp) */
    public function clear(Request $request): JsonResponse
    {
        $cart = $this->findCart($request);
        $cart?->items()->delete();
        $cart?->update(['promotion_id' => null]);

        return response()->json(['message' => 'Đã xóa toàn bộ giỏ hàng.']);
    }

    /** POST /api/cart/promotion — Áp mã khuyến mãi. Body: {"code":"GIAM10"} */
    public function applyPromotion(Request $request): CartResource|JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:50']], [
            'code.required' => 'Vui lòng nhập mã khuyến mãi.',
        ]);

        $cart = $this->findCart($request);
        if (! $cart || ! $cart->items()->exists()) {
            return response()->json(['message' => 'Giỏ hàng trống, hãy thêm sản phẩm trước khi áp mã.'], 422);
        }

        $promotion = Promotion::active()->where('code', strtoupper(trim($data['code'])))->first();
        if (! $promotion) {
            return $this->invalid('code', 'Mã khuyến mãi không tồn tại.');
        }

        $this->loadCart($cart);
        $subtotal = (float) (new CartResource($cart))->resolve()['subtotal'];

        if ($reason = $this->promotionProblem($promotion, $subtotal, $request->user()->id)) {
            return $this->invalid('code', $reason);
        }

        $cart->update(['promotion_id' => $promotion->id]);

        return new CartResource($this->loadCart($cart->refresh()));
    }

    /** DELETE /api/cart/promotion — Bỏ mã khuyến mãi */
    public function removePromotion(Request $request): CartResource|JsonResponse
    {
        $cart = $this->findCart($request);
        if (! $cart) {
            return response()->json(['data' => CartResource::empty()]);
        }

        $cart->update(['promotion_id' => null]);

        return new CartResource($this->loadCart($cart));
    }

    /** Lý do mã không dùng được (null = dùng được). */
    private function promotionProblem(Promotion $promotion, float $subtotal, int $userId): ?string
    {
        $now = now();

        if ($promotion->starts_at && $now->lt($promotion->starts_at)) {
            return 'Mã khuyến mãi chưa đến thời gian áp dụng.';
        }
        if ($promotion->expires_at && $now->gt($promotion->expires_at)) {
            return 'Mã khuyến mãi đã hết hạn.';
        }
        if ($promotion->usage_limit !== null && $promotion->used_count >= $promotion->usage_limit) {
            return 'Mã khuyến mãi đã hết lượt sử dụng.';
        }
        if ($subtotal < (float) $promotion->min_order_amount) {
            return 'Đơn hàng tối thiểu '.number_format((float) $promotion->min_order_amount, 0, ',', '.').'đ để dùng mã này.';
        }
        if ($promotion->per_user_limit !== null) {
            $used = $promotion->orders()
                ->where('user_id', $userId)
                ->where('status', '!=', 'cancelled')
                ->count();
            if ($used >= $promotion->per_user_limit) {
                return 'Bạn đã dùng hết số lần cho phép của mã này.';
            }
        }

        return null;
    }

    private function invalid(string $field, string $message): JsonResponse
    {
        return response()->json(['message' => $message, 'errors' => [$field => [$message]]], 422);
    }

    private function outOfStock(Product $product, int $stock): JsonResponse
    {
        return response()->json([
            'message' => "Sản phẩm \"{$product->name}\" chỉ còn {$stock} trong kho.",
            'errors' => ['quantity' => ["Số lượng tối đa có thể mua là {$stock}."]],
        ], 422);
    }
}
