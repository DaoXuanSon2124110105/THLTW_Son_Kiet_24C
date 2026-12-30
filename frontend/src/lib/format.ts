export function formatVnd(amount: number): string {
  return new Intl.NumberFormat("vi-VN", {
    style: "currency",
    currency: "VND",
    maximumFractionDigits: 0,
  }).format(amount);
}

export function calcDiscountPercent(
  price: number,
  salePrice: number | null
): number | null {
  if (salePrice === null || salePrice <= 0 || salePrice >= price || price <= 0) {
    return null;
  }

  return Math.round(((price - salePrice) / price) * 100);
}

export function formatDate(iso: string): string {
  return new Date(iso).toLocaleString("vi-VN", {
    dateStyle: "short",
    timeStyle: "short",
  });
}
