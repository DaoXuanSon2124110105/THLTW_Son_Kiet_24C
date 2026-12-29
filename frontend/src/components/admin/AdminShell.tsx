"use client";

import { usePathname } from "next/navigation";
import type { ReactNode } from "react";
import Sidebar from "./Sidebar";
import Topbar from "./Topbar";

// Khung trang quản trị. Riêng /admin/login không có Sidebar, Topbar.
// Khi nối API: component này sẽ kiểm tra thêm việc đã đăng nhập (có token) hay chưa.
export default function AdminShell({ children }: { children: ReactNode }) {
  const pathname = usePathname();

  if (pathname === "/admin/login") {
    return <main className="min-h-screen bg-white [&_*]:border-gray-200">{children}</main>;
  }

  return (
    <div className="flex min-h-screen bg-gray-100/70 text-gray-800 [&_*]:border-gray-200">
      <Sidebar />
      <div className="flex flex-1 flex-col">
        <Topbar />
        <main className="mx-auto w-full max-w-7xl flex-1 p-6 lg:p-8">{children}</main>
      </div>
    </div>
  );
}
