import Link from "next/link";
import { BackendErrorBanner } from "@/components/BackendErrorBanner";
import { CatalogBrowser } from "@/components/CatalogBrowser";
import { Footer } from "@/components/Footer";
import { Navbar } from "@/components/Navbar";
import { getBrands, getCategories, getProducts } from "@/lib/api";

export const dynamic = "force-dynamic";

interface HomePageProps {
  searchParams: Promise<{ page?: string }>;
}

export default async function HomePage({ searchParams }: HomePageProps) {
  const params = await searchParams;
  const page = Number(params.page ?? "1") || 1;

  try {
    const [categories, brands, productsRes] = await Promise.all([
      getCategories(),
      getBrands(),
      getProducts(page),
    ]);

    return (
      <div className="flex min-h-screen flex-col">
        <Navbar categories={categories} />

        <main className="mx-auto w-full max-w-7xl flex-1 space-y-12 px-4 py-8 sm:px-6 lg:px-8">
          <section className="overflow-hidden rounded-3xl bg-stone-900 px-6 py-10 text-white shadow-xl sm:px-10 sm:py-14">
            <span className="inline-flex items-center rounded-full bg-amber-400/15 px-3 py-1 text-xs font-semibold text-amber-300 ring-1 ring-amber-400/30">
              Sơn Kiệt Footwear · Bộ sưu tập 2026
            </span>
            <h1 className="mt-4 max-w-2xl text-3xl font-bold tracking-tight sm:text-4xl">
              Giày dép chính hãng – Nâng niu từng bước chân
            </h1>
            <p className="mt-3 max-w-xl text-sm leading-relaxed text-stone-300">
              Khám phá các mẫu sneaker, giày chạy bộ, giày tây và sandal chính
              hãng. Dữ liệu được tải trực tiếp từ Laravel 13 API.
            </p>
            <div className="mt-6 flex flex-wrap gap-3">
              <a
                href="#san-pham"
                className="rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-amber-300"
              >
                Xem sản phẩm
              </a>
              <a
                href="#danh-muc"
                className="rounded-xl border border-stone-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800"
              >
                Danh mục ({categories.length})
              </a>
            </div>
          </section>

          <section id="danh-muc" className="space-y-4">
            <div className="flex items-end justify-between">
              <div>
                <h2 className="text-xl font-bold text-stone-900">
                  Danh mục sản phẩm
                </h2>
                <p className="text-xs text-stone-500">
                  Nguồn: <code>GET /api/categories</code>
                </p>
              </div>
            </div>

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
              {categories.map((category) => (
                <Link
                  key={category.id}
                  href={`/categories/${category.slug}`}
                  className="group rounded-2xl border border-stone-200 bg-white p-4 transition hover:border-stone-900 hover:shadow-md"
                >
                  <p className="text-sm font-semibold text-stone-900 group-hover:text-amber-700">
                    {category.name}
                  </p>
                  {category.description && (
                    <p className="mt-1 line-clamp-2 text-xs text-stone-500">
                      {category.description}
                    </p>
                  )}
                  {category.children && category.children.length > 0 && (
                    <div className="mt-3 flex flex-wrap gap-1">
                      {category.children.map((child) => (
                        <span
                          key={child.id}
                          className="rounded bg-stone-100 px-2 py-0.5 text-[11px] text-stone-600"
                        >
                          {child.name}
                        </span>
                      ))}
                    </div>
                  )}
                </Link>
              ))}
            </div>
          </section>

          <section id="san-pham" className="space-y-5">
            <div className="flex flex-wrap items-end justify-between gap-2">
              <div>
                <h2 className="text-xl font-bold text-stone-900">
                  Danh sách sản phẩm
                </h2>
                <p className="text-xs text-stone-500">
                  Nguồn: <code>GET /api/products</code> &amp;{" "}
                  <code>GET /api/brands</code>
                </p>
              </div>
              <span className="rounded-full bg-stone-200 px-3 py-1 text-xs font-medium text-stone-700">
                {productsRes.meta.total} sản phẩm
              </span>
            </div>

            <CatalogBrowser
              products={productsRes.data}
              brands={brands}
              meta={productsRes.meta}
            />
          </section>
        </main>

        <Footer />
      </div>
    );
  } catch (error) {
    const message =
      error instanceof Error ? error.message : "Lỗi không xác định";
    return (
      <div className="flex min-h-screen flex-col">
        <Navbar categories={[]} />
        <main className="mx-auto w-full max-w-4xl flex-1 px-4 py-12">
          <BackendErrorBanner message={message} />
        </main>
        <Footer />
      </div>
    );
  }
}
