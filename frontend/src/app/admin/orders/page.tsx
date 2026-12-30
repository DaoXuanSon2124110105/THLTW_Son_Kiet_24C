import type { Metadata } from "next";
import Link from "next/link";
import { ORDER_STATUS_KEYS, ORDER_STATUS_LABEL, PAYMENT_LABEL, orders } from "@/data/admin-mock";
import { paginate } from "@/lib/paginate";
import { formatDate, formatVnd } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import Pagination from "@/components/ui/Pagination";

export const metadata: Metadata = { title: "Quản lý đơn hàng" };

export default async function AdminOrdersPage({ searchParams }: { searchParams: Promise<{ q?: string; status?: string; page?: string }> }) {
  const { q = "", status = "", page } = await searchParams;

  const filtered = orders
    .filter((o) => `${o.order_code} ${o.customer_name}`.toLowerCase().includes(q.toLowerCase()))
    .filter((o) => status === "" || o.status === status) // chuỗi rỗng nghĩa là lấy tất cả
    .sort((a, b) => b.id - a.id);
  const { data, meta } = paginate(filtered, page, 5);

  return (
    <div>
      <PageHeader title="Đơn hàng" description={`${orders.length} đơn hàng`} />
      <SearchForm action="/admin/orders" defaultValue={q} placeholder="Mã đơn, tên khách...">
        <select name="status" defaultValue={status} className="input max-w-48">
          <option value="">Tất cả trạng thái</option>
          {ORDER_STATUS_KEYS.map((k) => <option key={k} value={k}>{ORDER_STATUS_LABEL[k]}</option>)}
        </select>
      </SearchForm>

      <Table empty={data.length === 0} headers={["Mã đơn", "Người nhận", "Điện thoại", "Tổng tiền", "Thanh toán", "Ngày đặt", "Trạng thái", "Thao tác"]}>
        {data.map((o) => (
          <tr key={o.id}>
            <td className="font-medium">{o.order_code}</td>
            <td>{o.customer_name}</td>
            <td>{o.customer_phone}</td>
            <td className="tabular-nums">{formatVnd(o.total_amount)}</td>
            <td>
              {PAYMENT_LABEL[o.payment_method]}
              <span className={`ml-1 text-xs ${o.payment_status === "paid" ? "text-green-600" : "text-gray-400"}`}>
                ({o.payment_status === "paid" ? "đã thanh toán" : "chưa thanh toán"})
              </span>
            </td>
            <td className="whitespace-nowrap text-gray-500">{formatDate(o.created_at)}</td>
            <td><StatusBadge status={o.status} type="order" /></td>
            <td><Link href={`/admin/orders/${o.id}`} className="font-medium text-brand hover:underline">Chi tiết</Link></td>
          </tr>
        ))}
      </Table>

      <Pagination meta={meta} basePath="/admin/orders" query={{ ...(q ? { q } : {}), ...(status ? { status } : {}) }} />
    </div>
  );
}
