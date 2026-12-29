"use client";

import { useState, type FormEvent, type ReactNode } from "react";

interface Props {
  children: ReactNode;
  className?: string;
  message?: string;
}

// Form dùng tạm ở Buổi 1: chặn submit, chỉ hiện thông báo. Buổi sau thay bằng lời gọi API.
export default function DemoForm({ children, className = "", message = "Đã ghi nhận (dữ liệu tĩnh)." }: Props) {
  const [done, setDone] = useState(false);

  function handleSubmit(e: FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setDone(true);
  }

  return (
    <form onSubmit={handleSubmit} className={className}>
      {done && <p className="mb-4 rounded-md bg-green-50 px-3 py-2 text-sm text-green-700">{message}</p>}
      {children}
    </form>
  );
}
