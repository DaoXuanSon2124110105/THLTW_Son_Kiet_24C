"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import Icon, { type IconName } from "./Icon";

// Menu quản trị chia nhóm
const groups: { title: string; items: { href: string; label: string; icon: IconName }[] }[] = [
  { title: "", items: [{ href: "/admin", label: "Tổng quan", icon: "dashboard" }] },
  {
    title: "Bán hàng",
    items: [
      { href: "/admin/orders", label: "Đơn hàng", icon: "orders" },
      { href: "/admin/promotions", label: "Khuyến mãi", icon: "promo" },
      { href: "/admin/users", label: "Thành viên", icon: "users" },
    ],
  },
  {
    title: "Sản phẩm",
    items: [
      { href: "/admin/products", label: "Sản phẩm", icon: "box" },
      { href: "/admin/categories", label: "Danh mục", icon: "layers" },
      { href: "/admin/brands", label: "Thương hiệu", icon: "award" },
    ],
  },
];

export default function Sidebar() {
  const pathname = usePathname(); // cần "use client" để dùng hook này
  const isActive = (href: string) => (href === "/admin" ? pathname === "/admin" : pathname.startsWith(href));

  return (
    <aside className="sticky top-0 hidden h-screen w-60 shrink-0 flex-col border-r bg-white md:flex">
      <div className="flex items-center gap-3 px-5 py-5">
        <span className="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-900 text-sm font-bold text-amber-400">SK</span>
        <div className="leading-tight">
          <p className="text-sm font-semibold text-gray-900">Sơn Kiệt Footwear</p>
          <p className="text-xs text-gray-500">Quản trị cửa hàng</p>
        </div>
      </div>

      <nav className="flex-1 space-y-5 overflow-y-auto px-3 pb-6 pt-2">
        {groups.map((g) => (
          <div key={g.title || "home"} className="space-y-0.5">
            {g.title && <p className="mb-1 px-3 text-xs font-medium text-gray-400">{g.title}</p>}
            {g.items.map((item) => {
              const active = isActive(item.href);
              return (
                <Link
                  key={item.href}
                  href={item.href}
                  aria-current={active ? "page" : undefined}
                  className={`relative flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition ${
                    active ? "bg-brand/10 font-medium text-brand" : "text-gray-600 hover:bg-gray-100 hover:text-gray-900"
                  }`}
                >
                  {active && <span className="absolute -left-3 top-1.5 h-6 w-1 rounded-r bg-brand" />}
                  <Icon name={item.icon} />
                  {item.label}
                </Link>
              );
            })}
          </div>
        ))}
      </nav>
    </aside>
  );
}
