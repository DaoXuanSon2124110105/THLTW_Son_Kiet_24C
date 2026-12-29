<?php

namespace App\Http\Resources;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Tiền và tồn kho LUÔN do server tính từ giá hiện tại, không tin số client gửi.
 * cart_items.unit_price chỉ là giá lúc thêm (tham khảo).
 */
class CartResource extends JsonResource
{
    /** Giá hiện hành của một dòng: ưu tiên giá biến thể, rồi tới giá sản phẩm (sale_price nếu có). */
    public static function priceOf(CartItem $item): float
    {
        $product = $item->product;
        $variant = $item->variant;

        if ($variant) {
            $sale = $variant->sale_price;
            $base = $variant->price ?? $product->price;
            if ($sale !== null && (float) $sale > 0 && (float) $sale < (float) $base) {
                return (float) $sale;
            }
            if ($variant->price !== null) {
                return (float) $variant->price;
            }
        }

        return (float) $product->effectivePrice();
    }

    public function toArray(Request $request): array
    {
        $items = $this->items->map(function (CartItem $item) {
            /** @var Product $product */
            $product = $item->product;
            $variant = $item->variant;
            $price = self::priceOf($item);
            $stock = $variant ? $variant->stock_qty : $product->stock_qty;
            $sellable = $product->deleted_at === null && $product->status
                && (! $variant || $variant->status);

            return [
                'id' => $item->id,
                'product_id' => $product->id,
                'product_variant_id' => $item->product_variant_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'thumbnail' => $product->thumbnail,
                'size' => $variant?->size,
                'color' => $variant?->color,
                'price' => $price,
                'quantity' => $item->quantity,
                'stock' => $stock,
                // false khi sản phẩm bị ẩn/xóa hoặc không đủ hàng -> frontend hiện cảnh báo
                'available' => $sellable && $item->quantity <= $stock,
                'subtotal' => $price * $item->quantity,
            ];
        })->values();

        $subtotal = (float) $items->sum('subtotal');
        $promotion = $this->promotion;
        $discount = $promotion ? $promotion->calculateDiscount($subtotal) : 0.0;

        return [
            'id' => $this->id,
            'items' => $items,
            'total_quantity' => (int) $items->sum('quantity'),
            'subtotal' => $subtotal,
            'promotion' => $promotion ? [
                'code' => $promotion->code,
                'name' => $promotion->name,
                // false: mã còn gắn vào giỏ nhưng tạm tính hiện không đạt điều kiện (VD đã xóa bớt hàng)
                'valid' => $promotion->isValidForSubtotal($subtotal),
                'min_order_amount' => (float) $promotion->min_order_amount,
            ] : null,
            'discount_amount' => $discount,
            'total_amount' => max(0.0, $subtotal - $discount),
        ];
    }

    /** Giỏ rỗng (chưa từng thêm gì): không tạo bản ghi thừa trong DB. */
    public static function empty(): array
    {
        return [
            'id' => null, 'items' => [], 'total_quantity' => 0, 'subtotal' => 0,
            'promotion' => null, 'discount_amount' => 0, 'total_amount' => 0,
        ];
    }
}
