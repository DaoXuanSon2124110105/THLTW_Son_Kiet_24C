<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            // chỉ xuất hiện ở bản ghi đã xóa mềm
            'deleted_at' => $this->when($this->deleted_at !== null, $this->deleted_at),
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'thumbnail' => $this->thumbnail,
            'short_description' => $this->short_description,
            'price' => (float) $this->price,
            'sale_price' => $this->sale_price !== null ? (float) $this->sale_price : null,
            'stock_qty' => $this->stock_qty,
            'sold_count' => $this->sold_count,
            'gender' => $this->gender,
            'material' => $this->material,
            'is_featured' => $this->is_featured,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'brand' => new BrandResource($this->whenLoaded('brand')),
            // size/màu còn bán: frontend cần product_variant_id để thêm vào giỏ
            'variants' => $this->whenLoaded('variants', fn () => $this->variants->map(fn ($v) => [
                'id' => $v->id,
                'size' => $v->size,
                'color' => $v->color,
                'stock_qty' => $v->stock_qty,
            ])->values()),
        ];
    }
}
