import Link from "next/link";
import { Footer } from "@/components/Footer";
import { Navbar } from "@/components/Navbar";

export default function CategoryNotFound() {
  return (
    <div className="flex min-h-screen flex-col">
      <Navbar categories={[]} />
      <main className="mx-auto flex w-full max-w-2xl flex-1 flex-col items-center justify-center px-4 py-16 text-center">
        <span className="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">
          404 Not Found
        </span>
        <h1 className="mt-4 text-2xl font-bold text-stone-900">
          Không tìm thấy danh mục
        </h1>
        <p className="mt-2 text-sm text-stone-600">
          Danh mục bạn tìm không tồn tại hoặc đang bị ẩn trên hệ thống.
        </p>
        <Link
          href="/"
          className="mt-6 rounded-xl bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-stone-800"
        >
          Quay về trang chủ
        </Link>
      </main>
      <Footer />
    </div>
  );
}
