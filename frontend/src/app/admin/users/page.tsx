import type { Metadata } from "next";
import { users } from "@/data/admin-mock";
import { paginate } from "@/lib/paginate";
import { formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import Pagination from "@/components/ui/Pagination";

export const metadata: Metadata = { title: "Quản lý thành viên" };

export default async function AdminUsersPage({ searchParams }: { searchParams: Promise<{ q?: string; page?: string }> }) {
  const { q = "", page } = await searchParams;
  const filtered = users
    .filter((u) => u.role === "member")
    .filter((u) => `${u.name} ${u.email} ${u.phone}`.toLowerCase().includes(q.toLowerCase()));
  const { data, meta } = paginate(filtered, page, 5);

  return (
    <div>
      <PageHeader title="Thành viên" description="Khách hàng đã đăng ký tài khoản." />
      <SearchForm action="/admin/users" defaultValue={q} placeholder="Tên, email, SĐT..." />

      <Table empty={data.length === 0} headers={["Thành viên", "Điện thoại", "Ngày đăng ký", "Trạng thái", "Thao tác"]}>
        {data.map((u) => (
          <tr key={u.id}>
            <td>
              <div className="flex items-center gap-3">
                <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-700">
                  {u.name.split(" ").slice(-1)[0].charAt(0).toUpperCase()}
                </span>
                <div>
                  <p className="font-medium text-gray-900">{u.name}</p>
                  <p className="text-xs text-gray-500">{u.email}</p>
                </div>
              </div>
            </td>
            <td>{u.phone}</td>
            <td className="whitespace-nowrap text-gray-500">{formatDate(u.created_at)}</td>
            <td><StatusBadge type="account" status={u.status} /></td>
            <td><button className={u.status === "active" ? "font-medium text-accent hover:underline" : "font-medium text-brand hover:underline"}>{u.status === "active" ? "Khóa" : "Mở khóa"}</button></td>
          </tr>
        ))}
      </Table>

      <Pagination meta={meta} basePath="/admin/users" query={q ? { q } : {}} />
    </div>
  );
}
