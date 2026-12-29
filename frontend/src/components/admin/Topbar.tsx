import Link from "next/link";
import Icon from "./Icon";

export default function Topbar() {
  return (
    <header className="sticky top-0 z-10 flex items-center justify-between border-b bg-white/90 px-6 py-3 backdrop-blur">
      <Link href="/" className="flex items-center gap-2 text-sm text-gray-500 transition hover:text-brand">
        <Icon name="store" />
        Xem cửa hàng
      </Link>
      <div className="flex items-center gap-4 text-sm">
        <div className="flex items-center gap-2.5">
          <span className="flex h-8 w-8 items-center justify-center rounded-full bg-brand text-xs font-semibold text-white">QT</span>
          <div className="leading-tight">
            <p className="font-medium text-gray-900">Quản trị viên</p>
            <p className="text-xs text-gray-500">admin@shoeshop.vn</p>
          </div>
        </div>
        <Link href="/admin/login" className="btn-outline py-1.5">
          <Icon name="logout" />
          Đăng xuất
        </Link>
      </div>
    </header>
  );
}
