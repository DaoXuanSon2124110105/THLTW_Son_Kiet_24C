import Link from "next/link";
import type { Category } from "@/types/api";

interface NavbarProps {
  categories: Category[];
  activeSlug?: string;
}

export function Navbar({ categories, activeSlug }: NavbarProps) {
  return (
    <header className="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
      <div className="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
        <Link
          href="/"
          className="flex items-center gap-2.5 text-stone-900 transition hover:opacity-85"
        >
          <span className="flex h-9 w-9 items-center justify-center rounded-xl bg-stone-900 text-sm font-bold tracking-tight text-amber-400">
            SK
          </span>
          <div>
            <p className="text-base font-bold leading-tight tracking-tight">
              Sơn Kiệt Footwear
            </p>
            <p className="text-[11px] text-stone-500">
              Giày dép chính hãng
            </p>
          </div>
        </Link>

        <nav className="hidden items-center gap-1 md:flex">
          <Link
            href="/"
            className={`rounded-lg px-3 py-1.5 text-sm font-medium transition ${
              !activeSlug
                ? "bg-stone-900 text-white"
                : "text-stone-600 hover:bg-stone-100 hover:text-stone-900"
            }`}
          >
            Tất cả
          </Link>
          {categories.map((category) => {
            const isActive = activeSlug === category.slug;
            return (
              <Link
                key={category.id}
                href={`/categories/${category.slug}`}
                className={`rounded-lg px-3 py-1.5 text-sm font-medium transition ${
                  isActive
                    ? "bg-stone-900 text-white"
                    : "text-stone-600 hover:bg-stone-100 hover:text-stone-900"
                }`}
              >
                {category.name}
              </Link>
            );
          })}
        </nav>
      </div>

      {categories.length > 0 && (
        <nav className="flex gap-2 overflow-x-auto border-t border-stone-100 px-4 py-2 md:hidden">
          <Link
            href="/"
            className={`shrink-0 rounded-full px-3 py-1 text-xs font-medium ${
              !activeSlug
                ? "bg-stone-900 text-white"
                : "bg-stone-100 text-stone-700"
            }`}
          >
            Tất cả
          </Link>
          {categories.map((category) => (
            <Link
              key={category.id}
              href={`/categories/${category.slug}`}
              className={`shrink-0 rounded-full px-3 py-1 text-xs font-medium ${
                activeSlug === category.slug
                  ? "bg-stone-900 text-white"
                  : "bg-stone-100 text-stone-700"
              }`}
            >
              {category.name}
            </Link>
          ))}
        </nav>
      )}
    </header>
  );
}
