import Link from "next/link";
import { ORDER_STATUS_KEYS, ORDER_STATUS_LABEL, orders, products, users, type OrderStatusKey } from "@/data/admin-mock";
import { formatDate, formatVnd } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import StatCard from "@/components/admin/StatCard";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

const barColor: Record<OrderStatusKey, string> = {
  pending: "bg-amber-400",
  confirmed: "bg-blue-500",
  shipping: "bg-indigo-500",
  completed: "bg-emerald-500",
  cancelled: "bg-gray-300",
};

export default function AdminHomePage() {
  const revenue = orders.filter((o) => o.status === "completed").reduce((sum, o) => sum + o.total_amount, 0);
  const pending = orders.filter((o) => o.status === "pending").length;
  const members = users.filter((u) => u.role === "member").length;
  const recent = [...orders].sort((a, b) => b.id - a.id).slice(0, 5);
  const lowStock = products.filter((p) => p.status && p.stock_qty <= 10).sort((a, b) => a.stock_qty - b.stock_qty);
  const countBy = (k: OrderStatusKey) => orders.filter((o) => o.status === k).length;

  return (
    <div className="space-y-6">
      <PageHeader title="Tổng quan" description="Tình hình cửa hàng hiện tại." />

      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <StatCard icon="money" tone="brand" label="Doanh thu (đơn hoàn tất)" value={formatVnd(revenue)} hint={`${countBy("completed")} đơn hoàn tất`} />
        <StatCard icon="clock" tone="amber" label="Đơn chờ xác nhận" value={pending} hint="Cần xử lý" />
        <StatCard icon="box" tone="blue" label="Sản phẩm" value={products.length} hint={`${products.filter((p) => p.status).length} đang hiển thị`} />
        <StatCard icon="users" tone="rose" label="Thành viên" value={members} hint={`${users.filter((u) => u.status === "locked").length} tài khoản bị khóa`} />
      </div>

      <div className="grid gap-6 lg:grid-cols-[1fr_340px]">
        <section>
          <div className="mb-3 flex items-center justify-between">
            <h2 className="text-base font-semibold">Đơn hàng gần đây</h2>
            <Link href="/admin/orders" className="text-sm text-brand hover:underline">Xem tất cả</Link>
          </div>
          <Table headers={["Mã đơn", "Khách hàng", "Tổng tiền", "Ngày đặt", "Trạng thái"]}>
            {recent.map((o) => (
              <tr key={o.id}>
                <td className="font-medium"><Link href={`/admin/orders/${o.id}`} className="hover:text-brand">{o.order_code}</Link></td>
                <td>{o.customer_name}</td>
                <td className="tabular-nums">{formatVnd(o.total_amount)}</td>
                <td className="whitespace-nowrap text-gray-500">{formatDate(o.created_at)}</td>
                <td><StatusBadge status={o.status} type="order" /></td>
              </tr>
            ))}
          </Table>
        </section>

        <div className="space-y-6">
          <section className="card p-5">
            <h2 className="mb-4 text-base font-semibold">Đơn theo trạng thái</h2>
            <ul className="space-y-3">
              {ORDER_STATUS_KEYS.map((k) => (
                <li key={k}>
                  <div className="mb-1 flex justify-between text-sm">
                    <span className="text-gray-600">{ORDER_STATUS_LABEL[k]}</span>
                    <span className="font-medium tabular-nums">{countBy(k)}</span>
                  </div>
                  <div className="h-2 overflow-hidden rounded-full bg-gray-100">
                    <div className={`h-full rounded-full ${barColor[k]}`} style={{ width: `${(countBy(k) / orders.length) * 100}%` }} />
                  </div>
                </li>
              ))}
            </ul>
          </section>

          <section className="card p-5">
            <h2 className="mb-3 text-base font-semibold">Sắp hết hàng</h2>
            {lowStock.length === 0 ? (
              <p className="text-sm text-gray-500">Tất cả sản phẩm còn đủ hàng.</p>
            ) : (
              <ul className="divide-y text-sm">
                {lowStock.map((p) => (
                  <li key={p.id} className="flex items-center justify-between gap-3 py-2">
                    <Link href={`/admin/products/${p.id}/edit`} className="truncate hover:text-brand">{p.name}</Link>
                    <span className={`shrink-0 rounded-full px-2 py-0.5 text-xs font-medium ${p.stock_qty === 0 ? "bg-rose-50 text-rose-700" : "bg-amber-50 text-amber-700"}`}>
                      {p.stock_qty === 0 ? "Hết hàng" : `Còn ${p.stock_qty}`}
                    </span>
                  </li>
                ))}
              </ul>
            )}
          </section>
        </div>
      </div>
    </div>
  );
}
