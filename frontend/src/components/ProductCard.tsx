"use client";

import { useState } from "react";
import { resolveAssetUrl } from "@/lib/api";
import { calcDiscountPercent, formatVnd } from "@/lib/format";
import type { Product } from "@/types/api";

interface ProductCardProps {
  product: Product;
}

export function ProductCard({ product }: ProductCardProps) {
  const [imageFailed, setImageFailed] = useState(false);
  const imageUrl = resolveAssetUrl(product.thumbnail);
  const discount = calcDiscountPercent(product.price, product.sale_price);
  const displayPrice =
    product.sale_price !== null &&
    product.sale_price > 0 &&
    product.sale_price < product.price
      ? product.sale_price
      : product.price;

  return (
    <article className="group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white transition hover:-translate-y-0.5 hover:shadow-lg">
      <div className="relative aspect-[4/3] w-full overflow-hidden bg-stone-100">
        {imageUrl && !imageFailed ? (
          <img
            src={imageUrl}
            alt={product.name}
            onError={() => setImageFailed(true)}
            className="h-full w-full object-cover transition duration-300 group-hover:scale-105"
          />
        ) : (
          <div className="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-stone-100 to-stone-200 px-4 text-center">
            <svg
              viewBox="0 0 64 40"
              className="h-12 w-16 text-stone-400"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
            >
              <path d="M6 27c5 0 9-4 13-11l5 4c4 3 10 3 16 1l7-3c4 0 8 3 9 8v4H6v-3Z" />
              <path d="M6 31h50" />
            </svg>
            <span className="mt-2 text-xs font-medium text-stone-500">
              {product.brand?.name ?? "Sơn Kiệt Footwear"}
            </span>
          </div>
        )}

        <div className="absolute left-3 top-3 flex flex-wrap gap-1.5">
          {discount !== null && (
            <span className="rounded-full bg-rose-600 px-2.5 py-0.5 text-xs font-semibold text-white shadow-sm">
              -{discount}%
            </span>
          )}
          {product.is_featured && (
            <span className="rounded-full bg-amber-400 px-2.5 py-0.5 text-xs font-semibold text-stone-950 shadow-sm">
              Nổi bật
            </span>
          )}
        </div>
      </div>

      <div className="flex flex-1 flex-col p-4">
        <div className="flex items-center justify-between gap-2 text-xs text-stone-500">
          <span className="font-medium text-stone-700">
            {product.brand?.name ?? "Thương hiệu"}
          </span>
          {product.category && (
            <span className="truncate rounded bg-stone-100 px-2 py-0.5">
              {product.category.name}
            </span>
          )}
        </div>

        <h3 className="mt-2 line-clamp-2 text-base font-semibold text-stone-900">
          {product.name}
        </h3>

        {product.short_description && (
          <p className="mt-1 line-clamp-2 text-xs leading-relaxed text-stone-500">
            {product.short_description}
          </p>
        )}

        <div className="mt-auto pt-4">
          <div className="flex items-baseline gap-2">
            <span className="text-lg font-bold text-rose-600">
              {formatVnd(displayPrice)}
            </span>
            {discount !== null && (
              <span className="text-xs text-stone-400 line-through">
                {formatVnd(product.price)}
              </span>
            )}
          </div>

          <div className="mt-2 flex items-center justify-between border-t border-stone-100 pt-2 text-[11px] text-stone-500">
            <span>SKU: {product.sku}</span>
            <span>
              Còn {product.stock_qty} · Đã bán {product.sold_count}
            </span>
          </div>
        </div>
      </div>
    </article>
  );
}
