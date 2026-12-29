import type { Metadata } from "next";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata: Metadata = { title: "Đăng nhập quản trị" };

// Backend đăng nhập admin bằng EMAIL (POST /api/admin/login)
export default function AdminLoginPage() {
  return (
    <div className="grid min-h-screen lg:grid-cols-[1.1fr_1fr]">
      <section className="relative hidden flex-col justify-between overflow-hidden bg-gray-900 p-12 text-white lg:flex">
        <div className="flex items-center gap-3">
          <span className="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-400 font-bold text-gray-900">SK</span>
          <span className="text-lg font-semibold">Sơn Kiệt Footwear</span>
        </div>
        <div className="relative z-10 max-w-md">
          <h2 className="text-4xl font-bold leading-tight">Quản lý cửa hàng giày trong một nơi.</h2>
          <p className="mt-4 text-gray-300">Theo dõi đơn hàng, tồn kho theo size, khuyến mãi và khách hàng.</p>
        </div>
        <p className="relative z-10 text-sm text-gray-500">© 2026 Sơn Kiệt Footwear</p>
        <svg viewBox="0 0 400 400" className="pointer-events-none absolute -bottom-24 -right-24 h-[28rem] w-[28rem] text-white/5" fill="none" stroke="currentColor" strokeWidth="14" aria-hidden="true">
          <circle cx="200" cy="200" r="180" />
          <circle cx="200" cy="200" r="120" />
          <circle cx="200" cy="200" r="60" />
        </svg>
      </section>

      <section className="flex items-center justify-center p-6">
        <div className="w-full max-w-sm">
          <h1 className="text-2xl font-bold text-gray-900">Đăng nhập quản trị</h1>
          <p className="mb-8 mt-1 text-sm text-gray-500">Dùng tài khoản quản trị viên để tiếp tục.</p>
          <DemoForm className="space-y-4" message="Đăng nhập quản trị sẽ nối API ở bước sau.">
            <Field label="Email"><input type="email" name="email" defaultValue="admin@shoeshop.vn" required className="input" /></Field>
            <Field label="Mật khẩu"><input type="password" name="password" required className="input" placeholder="Nhập mật khẩu" /></Field>
            <button className="btn w-full py-2.5">Đăng nhập</button>
          </DemoForm>
        </div>
      </section>
    </div>
  );
}
