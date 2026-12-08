import { getApiBaseUrl } from "@/lib/api";

interface BackendErrorBannerProps {
  message: string;
}

export function BackendErrorBanner({ message }: BackendErrorBannerProps) {
  return (
    <div className="rounded-2xl border border-rose-200 bg-rose-50 p-6 text-rose-900">
      <h2 className="text-base font-bold">
        Không kết nối được tới Laravel API
      </h2>
      <p className="mt-1 text-sm text-rose-700">
        Địa chỉ API đang cấu hình: <code>{getApiBaseUrl()}</code>
      </p>
      <p className="mt-2 text-xs text-rose-600">Chi tiết: {message}</p>
      <div className="mt-4 rounded-xl bg-white p-4 text-xs text-stone-700">
        <p className="font-semibold text-stone-900">
          Kiểm tra nhanh trong thư mục backend:
        </p>
        <pre className="mt-2 overflow-x-auto rounded bg-stone-900 p-3 text-stone-100">
          {`cd d:\\THLTW\\THLTW_Son_Kiet_24C\\backend\nphp artisan serve`}
        </pre>
      </div>
    </div>
  );
}
