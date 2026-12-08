import Link from "next/link";
import { notFound } from "next/navigation";
import { BackendErrorBanner } from "@/components/BackendErrorBanner";
import { Footer } from "@/components/Footer";
import { Navbar } from "@/components/Navbar";
import { ProductCard } from "@/components/ProductCard";
import {
  ApiError,
  getCategories,
  getCategoryBySlug,
  getProducts,
} from "@/lib/api";

export const dynamic = "force-dynamic";

interface CategoryDetailPageProps {
  params: Promise<{ slug: string }>;
}

export default async function CategoryDetailPage({
  params,
}: CategoryDetailPageProps) {
  const { slug } = await params;

  try {
    const category = await getCategoryBySlug(slug);
    const [categories, productsRes] = await Promise.all([
      getCategories(),
      getProducts(1),
    ]);

    const matchingCategoryIds = new Set<number>([
      category.id,
      ...(category.children?.map((child) => child.id) ?? []),
    ]);

    const categoryProducts = productsRes.data.filter(
      (product) =>
        product.category && matchingCategoryIds.has(product.category.id)
    );

    return (
      <div className="flex min-h-screen flex-col">
        <Navbar categories={categories} activeSlug={category.slug} />

        <main className="mx-auto w-full max-w-7xl flex-1 space-y-8 px-4 py-8 sm:px-6 lg:px-8">
          <div className="flex items-center gap-2 text-xs text-stone-500">
            <Link href="/" className="hover:text-stone-900">
              Trang chủ
            </Link>
            <span>/</span>
            <span className="font-medium text-stone-900">{category.name}</span>
          </div>

          <section className="rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
            <p className="text-xs font-medium text-stone-400">
              Nguồn: <code>GET /api/categories/{category.slug}</code>
            </p>
            <h1 className="mt-2 text-2xl font-bold text-stone-900 sm:text-3xl">
              {category.name}
            </h1>
            {category.description && (
              <p className="mt-2 max-w-2xl text-sm text-stone-600">
                {category.description}
              </p>
            )}

            {category.children && category.children.length > 0 && (
              <div className="mt-5 flex flex-wrap gap-2">
                {category.children.map((child) => (
                  <Link
                    key={child.id}
                    href={`/categories/${child.slug}`}
                    className="rounded-full border border-stone-200 bg-stone-50 px-3.5 py-1.5 text-xs font-medium text-stone-700 transition hover:border-stone-900 hover:bg-white"
                  >
                    {child.name}
                  </Link>
                ))}
              </div>
            )}
          </section>

          <section className="space-y-4">
            <div className="flex items-center justify-between">
              <h2 className="text-lg font-bold text-stone-900">
                Sản phẩm trong danh mục
              </h2>
              <span className="text-xs text-stone-500">
                {categoryProducts.length} sản phẩm
              </span>
            </div>

            {categoryProducts.length === 0 ? (
              <div className="rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center text-sm text-stone-500">
                Hiện chưa có sản phẩm nào trong danh mục này.
              </div>
            ) : (
              <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                {categoryProducts.map((product) => (
                  <ProductCard key={product.id} product={product} />
                ))}
              </div>
            )}
          </section>
        </main>

        <Footer />
      </div>
    );
  } catch (error) {
    if (error instanceof ApiError && error.status === 404) {
      notFound();
    }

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
