import type { Metadata } from "next";
import { promotions, type AdminPromotion } from "@/data/admin-mock";
import { formatDate, formatVnd } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import Table from "@/components/admin/Table";

export const metadata: Metadata = { title: "Quản lý khuyến mãi" };

// Tình trạng của mã tại thời điểm hiện tại
function stateOf(p: AdminPromotion): [string, string] {
  const now = new Date();
  if (!p.status) return ["Tạm tắt", "bg-red-100 text-red-700"];
  if (now < new Date(p.starts_at)) return ["Sắp diễn ra", "bg-blue-100 text-blue-700"];
  if (now > new Date(p.expires_at) || p.used_count >= p.usage_limit) return ["Hết hạn", "bg-gray-200 text-gray-600"];
  return ["Đang chạy", "bg-green-100 text-green-700"];
}

export default function AdminPromotionsPage() {
  return (
    <div>
      <PageHeader title="Quản lý khuyến mãi" />
      <Table headers={["Mã", "Tên chương trình", "Mức giảm", "Đơn tối thiểu", "Đã dùng", "Thời gian", "Tình trạng"]}>
        {promotions.map((p) => {
          const [label, color] = stateOf(p);
          return (
            <tr key={p.id}>
              <td className="font-mono font-semibold">{p.code}</td>
              <td>{p.name}</td>
              <td>{p.discount_type === "percent" ? `${p.discount_value}%` : formatVnd(p.discount_value)}</td>
              <td>{formatVnd(p.min_order_amount)}</td>
              <td>{p.used_count}/{p.usage_limit}</td>
              <td className="whitespace-nowrap text-xs">{formatDate(p.starts_at)}<br />{formatDate(p.expires_at)}</td>
              <td><span className={`rounded-full px-2 py-0.5 text-xs font-medium ${color}`}>{label}</span></td>
            </tr>
          );
        })}
      </Table>
    </div>
  );
}
