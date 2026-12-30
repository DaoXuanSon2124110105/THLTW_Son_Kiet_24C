import type { ReactNode } from "react";

// Khung bảng dùng chung. empty = true: hiện dòng "không có dữ liệu" thay cho nội dung bảng.
export default function Table({ headers, children, empty = false }: { headers: string[]; children: ReactNode; empty?: boolean }) {
  return (
    <div className="card overflow-x-auto">
      <table className="w-full text-sm">
        <thead className="bg-gray-50/80 text-left text-xs font-medium text-gray-500">
          <tr>{headers.map((h) => <th key={h} className="whitespace-nowrap px-4 py-3">{h}</th>)}</tr>
        </thead>
        <tbody className="[&_td]:border-t [&_td]:px-4 [&_td]:py-3 [&_tr:hover]:bg-gray-50/70">
          {empty ? (
            <tr>
              <td colSpan={headers.length} className="!py-12 text-center text-gray-500">
                Không có dữ liệu phù hợp. Thử đổi từ khóa hoặc bộ lọc.
              </td>
            </tr>
          ) : children}
        </tbody>
      </table>
    </div>
  );
}
