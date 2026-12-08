export function Footer() {
  return (
    <footer className="mt-16 border-t border-stone-200 bg-stone-900 text-stone-300">
      <div className="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:grid-cols-3 sm:px-6 lg:px-8">
        <div>
          <h3 className="text-base font-bold text-white">Sơn Kiệt Footwear</h3>
          <p className="mt-2 text-sm text-stone-400">
            Giày dép chính hãng – Nâng niu từng bước chân.
          </p>
        </div>
        <div className="text-sm">
          <p className="font-semibold text-white">Thông tin cửa hàng</p>
          <p className="mt-2 text-stone-400">
            123 Lê Lợi, Quận 1, TP. Hồ Chí Minh
          </p>
          <p className="mt-1 text-stone-400">
            Giờ mở cửa: 08:30 - 21:30 (Thứ 2 - Chủ Nhật)
          </p>
        </div>
        <div className="text-sm">
          <p className="font-semibold text-white">Liên hệ</p>
          <p className="mt-2 text-stone-400">Hotline: 1900 6868</p>
          <p className="mt-1 text-stone-400">Email: contact@shoeshop.vn</p>
        </div>
      </div>
      <div className="border-t border-stone-800 px-4 py-4 text-center text-xs text-stone-500">
        © 2026 Sơn Kiệt Footwear — THLTW_V1 (Laravel 13 + Next.js + MySQL)
      </div>
    </footer>
  );
}
