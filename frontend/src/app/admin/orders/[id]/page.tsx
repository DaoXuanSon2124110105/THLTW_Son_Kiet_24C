import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import { ORDER_STATUS_KEYS, ORDER_STATUS_LABEL, PAYMENT_LABEL, getOrderItems, orders } from "@/data/admin-mock";
import { formatDate, formatVnd } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import DemoForm from "@/components/ui/DemoForm";

export const metadata: Metadata = { title: "Chi tiết đơn hàng" };

export default async function AdminOrderDetailPage({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  const order = orders.find((o) => o.id === Number(id));
  if (!order) notFound();

  const items = getOrderItems(order.id);
  const done = order.status === "completed" || order.status === "cancelled";
  // Chỉ cho chuyển tới các trạng thái phía sau (không quay lui)
  const nextStatuses = ORDER_STATUS_KEYS.filter((_, i) => i > ORDER_STATUS_KEYS.indexOf(order.status));

  return (
    <div className="space-y-6">
      <PageHeader title={`Đơn hàng ${order.order_code}`} />

      <div className="grid gap-6 lg:grid-cols-[1fr_320px]">
        <section className="space-y-4">
          <Table headers={["Sản phẩm", "Size", "Đơn giá", "SL", "Thành tiền"]}>
            {items.map((i) => (
              <tr key={i.id}>
                <td className="font-medium">{i.product_name}</td>
                <td>{i.size}</td>
                <td>{formatVnd(i.unit_price)}</td>
                <td>{i.quantity}</td>
                <td>{formatVnd(i.total_price)}</td>
              </tr>
            ))}
          </Table>
          <div className="space-y-1 text-right text-sm">
            <p>Tạm tính: {formatVnd(order.subtotal)}</p>
            <p>Giảm giá: -{formatVnd(order.discount_amount)}</p>
            <p>Phí vận chuyển: {formatVnd(order.shipping_fee)}</p>
            <p className="text-lg">Tổng cộng: <b className="text-accent">{formatVnd(order.total_amount)}</b></p>
          </div>
        </section>

        <aside className="space-y-4">
          <div className="space-y-1 card p-4 text-sm">
            <p className="font-semibold">Người nhận</p>
            <p>{order.customer_name} – {order.customer_phone}</p>
            <p>{order.shipping_address}</p>
            <p>Ngày đặt: {formatDate(order.created_at)}</p>
            <p>Thanh toán: {PAYMENT_LABEL[order.payment_method]} ({order.payment_status === "paid" ? "đã thanh toán" : "chưa thanh toán"})</p>
            <p>Trạng thái: <StatusBadge status={order.status} type="order" /></p>
          </div>

          {!done && (
            <DemoForm className="space-y-3 card p-4 text-sm" message="Đã cập nhật trạng thái (dữ liệu tĩnh).">
              <p className="font-semibold">Xử lý đơn hàng</p>
              <select name="status" defaultValue={nextStatuses[0]} className="input">
                {nextStatuses.map((k) => <option key={k} value={k}>{ORDER_STATUS_LABEL[k]}</option>)}
              </select>
              <input name="note" placeholder="Ghi chú (không bắt buộc)" className="input" />
              <button className="btn w-full">Cập nhật trạng thái</button>
            </DemoForm>
          )}
          <Link href="/admin/orders" className="btn-outline w-full">← Danh sách đơn hàng</Link>
        </aside>
      </div>
    </div>
  );
}
