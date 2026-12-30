import { ORDER_STATUS_LABEL, type OrderStatusKey } from "@/data/admin-mock";

const orderTones: Record<OrderStatusKey, string> = {
  pending: "bg-amber-50 text-amber-700 ring-amber-600/20",
  confirmed: "bg-blue-50 text-blue-700 ring-blue-600/20",
  shipping: "bg-indigo-50 text-indigo-700 ring-indigo-600/20",
  completed: "bg-emerald-50 text-emerald-700 ring-emerald-600/20",
  cancelled: "bg-gray-100 text-gray-600 ring-gray-500/20",
};
const good = "bg-emerald-50 text-emerald-700 ring-emerald-600/20";
const bad = "bg-rose-50 text-rose-700 ring-rose-600/20";
const off = "bg-gray-100 text-gray-600 ring-gray-500/20";

type Props =
  | { type: "order"; status: OrderStatusKey }
  | { type?: "visible"; status: boolean }
  | { type: "account"; status: "active" | "locked" };

// type="order": trạng thái đơn hàng; "account": hoạt động/bị khóa; mặc định: Hiển thị / Ẩn
export default function StatusBadge(props: Props) {
  let label: string;
  let tone: string;

  if (props.type === "order") {
    label = ORDER_STATUS_LABEL[props.status];
    tone = orderTones[props.status];
  } else if (props.type === "account") {
    const ok = props.status === "active";
    label = ok ? "Hoạt động" : "Bị khóa";
    tone = ok ? good : bad;
  } else {
    label = props.status ? "Hiển thị" : "Ẩn";
    tone = props.status ? good : off;
  }

  return (
    <span className={`inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset ${tone}`}>
      <span className="h-1.5 w-1.5 rounded-full bg-current" />
      {label}
    </span>
  );
}
