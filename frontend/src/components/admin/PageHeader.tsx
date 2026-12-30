import Link from "next/link";

// Tiêu đề trang quản trị + mô tả ngắn + nút hành động (nếu có)
export default function PageHeader({ title, description, actionHref, actionLabel }: {
  title: string; description?: string; actionHref?: string; actionLabel?: string;
}) {
  return (
    <div className="mb-6 flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 className="text-2xl font-bold tracking-tight text-gray-900">{title}</h1>
        {description && <p className="mt-1 text-sm text-gray-500">{description}</p>}
      </div>
      {actionHref && <Link href={actionHref} className="btn">{actionLabel}</Link>}
    </div>
  );
}
