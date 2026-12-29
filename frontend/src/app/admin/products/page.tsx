import type { Metadata } from "next";
import Link from "next/link";
import { getBrandName, getCategoryName, products } from "@/data/admin-mock";
import { paginate } from "@/lib/paginate";
import { formatVnd } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import Pagination from "@/components/ui/Pagination";

export const metadata: Metadata = { title: "Quản lý sản phẩm" };

export default async function AdminProductsPage({ searchParams }: { searchParams: Promise<{ q?: string; page?: string }> }) {
  const { q = "", page } = await searchParams;
  const filtered = products.filter((p) => `${p.name} ${p.sku}`.toLowerCase().includes(q.toLowerCase()));
  const { data, meta } = paginate(filtered, page, 5);

  return (
    <div>
      <PageHeader title="Sản phẩm" description={`${products.length} sản phẩm trong cửa hàng`} actionHref="/admin/products/create" actionLabel="+ Thêm sản phẩm" />
      <SearchForm action="/admin/products" defaultValue={q} placeholder="Tên hoặc SKU..." />

      <Table empty={data.length === 0} headers={["Sản phẩm", "Danh mục", "Thương hiệu", "Giá bán", "Tồn kho", "Trạng thái", "Thao tác"]}>
        {data.map((p) => (
          <tr key={p.id}>
            <td>
              <div className="flex items-center gap-3">
                <span className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xs font-semibold text-gray-500">
                  {p.name.slice(0, 2).toUpperCase()}
                </span>
                <div>
                  <p className="font-medium text-gray-900">{p.name}</p>
                  <p className="text-xs text-gray-500">{p.sku}</p>
                </div>
              </div>
            </td>
            <td>{getCategoryName(p.category_id)}</td>
            <td>{getBrandName(p.brand_id)}</td>
            <td className="tabular-nums">
              {formatVnd(p.sale_price ?? p.price)}
              {p.sale_price !== null && <span className="block text-xs text-gray-400 line-through">{formatVnd(p.price)}</span>}
            </td>
            <td className={`tabular-nums ${p.stock_qty === 0 ? "font-medium text-accent" : ""}`}>{p.stock_qty === 0 ? "Hết hàng" : p.stock_qty}</td>
            <td><StatusBadge status={p.status} /></td>
            <td className="space-x-3 whitespace-nowrap">
              <Link href={`/admin/products/${p.id}/edit`} className="font-medium text-brand hover:underline">Sửa</Link>
              <button className="text-accent hover:underline">Xóa</button>
            </td>
          </tr>
        ))}
      </Table>

      <p className="mt-3 text-sm text-gray-500">Hiển thị {data.length} / {meta.total} sản phẩm</p>
      <Pagination meta={meta} basePath="/admin/products" query={q ? { q } : {}} />
    </div>
  );
}
