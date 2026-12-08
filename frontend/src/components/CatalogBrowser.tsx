"use client";

import Link from "next/link";
import { useMemo, useState } from "react";
import { ProductCard } from "@/components/ProductCard";
import type { Brand, PaginationMeta, Product } from "@/types/api";

interface CatalogBrowserProps {
  products: Product[];
  brands: Brand[];
  meta: PaginationMeta;
  basePath?: string;
}

export function CatalogBrowser({
  products,
  brands,
  meta,
  basePath = "/",
}: CatalogBrowserProps) {
  const [selectedBrandSlug, setSelectedBrandSlug] = useState<string>("all");

  const filteredProducts = useMemo(() => {
    if (selectedBrandSlug === "all") {
      return products;
    }

    return products.filter(
      (product) => product.brand?.slug === selectedBrandSlug
    );
  }, [products, selectedBrandSlug]);

  const pages = Array.from({ length: meta.last_page }, (_, idx) => idx + 1);

  return (
    <div className="space-y-6">
      {brands.length > 0 && (
        <div className="flex flex-wrap items-center gap-2">
          <span className="mr-1 text-xs font-semibold uppercase tracking-wider text-stone-500">
            Thương hiệu:
          </span>
          <button
            type="button"
            onClick={() => setSelectedBrandSlug("all")}
            className={`cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium transition ${
              selectedBrandSlug === "all"
                ? "bg-stone-900 text-white"
                : "border border-stone-200 bg-white text-stone-700 hover:border-stone-400"
            }`}
          >
            Tất cả ({products.length})
          </button>
          {brands.map((brand) => {
            const active = selectedBrandSlug === brand.slug;
            return (
              <button
                key={brand.id}
                type="button"
                onClick={() => setSelectedBrandSlug(brand.slug)}
                className={`cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium transition ${
                  active
                    ? "bg-stone-900 text-white"
                    : "border border-stone-200 bg-white text-stone-700 hover:border-stone-400"
                }`}
              >
                {brand.name}
              </button>
            );
          })}
        </div>
      )}

      {filteredProducts.length === 0 ? (
        <div className="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center text-sm text-stone-500">
          Không có sản phẩm nào phù hợp với bộ lọc hiện tại.
        </div>
      ) : (
        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
          {filteredProducts.map((product) => (
            <ProductCard key={product.id} product={product} />
          ))}
        </div>
      )}

      {meta.last_page > 1 && (
        <div className="flex flex-wrap items-center justify-between gap-4 border-t border-stone-200 pt-6">
          <p className="text-xs text-stone-500">
            Trang {meta.current_page} / {meta.last_page} · Tổng {meta.total} sản
            phẩm ({meta.per_page}/trang)
          </p>
          <div className="flex items-center gap-1.5">
            {pages.map((pageNum) => {
              const isCurrent = pageNum === meta.current_page;
              return (
                <Link
                  key={pageNum}
                  href={`${basePath}?page=${pageNum}`}
                  className={`rounded-lg px-3 py-1.5 text-xs font-semibold transition ${
                    isCurrent
                      ? "bg-stone-900 text-white"
                      : "border border-stone-200 bg-white text-stone-700 hover:bg-stone-100"
                  }`}
                >
                  {pageNum}
                </Link>
              );
            })}
          </div>
        </div>
      )}
    </div>
  );
}
