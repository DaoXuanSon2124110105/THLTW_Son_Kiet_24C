// Dữ liệu tĩnh cho giao diện quản trị (Buổi 1). Tên trường trùng với CSDL/API Laravel của dự án
// (users, categories, brands, products, orders, order_items, promotions) để sau này chỉ cần thay nguồn dữ liệu.

export interface AdminCategory { id: number; parent_id: number | null; name: string; slug: string; status: boolean }
export interface AdminBrand { id: number; name: string; slug: string; status: boolean }
export interface AdminProduct {
  id: number; category_id: number; brand_id: number; sku: string; name: string; slug: string;
  price: number; sale_price: number | null; stock_qty: number; short_description: string;
  is_featured: boolean; status: boolean;
}
export interface AdminUser {
  id: number; name: string; email: string; phone: string; role: "admin" | "member";
  status: "active" | "locked"; created_at: string;
}
export type OrderStatusKey = "pending" | "confirmed" | "shipping" | "completed" | "cancelled";
export interface AdminOrder {
  id: number; order_code: string; customer_name: string; customer_phone: string; shipping_address: string;
  payment_method: "cod" | "bank_transfer" | "momo"; payment_status: "unpaid" | "paid";
  status: OrderStatusKey; subtotal: number; discount_amount: number; shipping_fee: number;
  total_amount: number; created_at: string;
}
export interface AdminOrderItem {
  id: number; order_id: number; product_name: string; size: string; unit_price: number; quantity: number; total_price: number;
}
export interface AdminPromotion {
  id: number; code: string; name: string; discount_type: "percent" | "fixed"; discount_value: number;
  min_order_amount: number; usage_limit: number; used_count: number; starts_at: string; expires_at: string; status: boolean;
}

// Thứ tự = tiến trình xử lý đơn (khớp cột orders.status của backend)
export const ORDER_STATUS_KEYS: OrderStatusKey[] = ["pending", "confirmed", "shipping", "completed", "cancelled"];
export const ORDER_STATUS_LABEL: Record<OrderStatusKey, string> = {
  pending: "Chờ xác nhận",
  confirmed: "Đã xác nhận",
  shipping: "Đang giao",
  completed: "Hoàn tất",
  cancelled: "Đã hủy",
};
export const PAYMENT_LABEL: Record<string, string> = { cod: "COD", bank_transfer: "Chuyển khoản", momo: "MoMo" };

export const categories: AdminCategory[] = [
  { id: 1, parent_id: null, name: "Giày Thể Thao", slug: "giay-the-thao", status: true },
  { id: 2, parent_id: null, name: "Giày Chạy Bộ", slug: "giay-chay-bo", status: true },
  { id: 3, parent_id: null, name: "Giày Tây & Loafer", slug: "giay-tay-loafer", status: true },
  { id: 4, parent_id: null, name: "Sandal & Dép", slug: "sandal-dep", status: true },
  { id: 5, parent_id: null, name: "Phụ Kiện Giày", slug: "phu-kien-giay", status: false },
  { id: 6, parent_id: 1, name: "Sneaker Cổ Thấp", slug: "sneaker-co-thap", status: true },
];

export const brands: AdminBrand[] = [
  { id: 1, name: "Nike", slug: "nike", status: true },
  { id: 2, name: "Adidas", slug: "adidas", status: true },
  { id: 3, name: "New Balance", slug: "new-balance", status: true },
  { id: 4, name: "Converse", slug: "converse", status: true },
  { id: 5, name: "Biti's Hunter", slug: "bitis-hunter", status: true },
  { id: 6, name: "Crocs", slug: "crocs", status: false },
];

export const products: AdminProduct[] = [
  { id: 1, category_id: 6, brand_id: 1, sku: "NIKE-AF1", name: "Nike Air Force 1 Low Trắng", slug: "nike-air-force-1-low-trang", price: 2950000, sale_price: 2690000, stock_qty: 28, short_description: "Đôi sneaker huyền thoại, da mềm.", is_featured: true, status: true },
  { id: 2, category_id: 2, brand_id: 2, sku: "ADI-UBL", name: "Adidas Ultraboost Light Đen", slug: "adidas-ultraboost-light-den", price: 4200000, sale_price: 3790000, stock_qty: 24, short_description: "Đệm Boost siêu nhẹ cho chạy bộ.", is_featured: true, status: true },
  { id: 3, category_id: 1, brand_id: 3, sku: "NB-530", name: "New Balance 530 Trắng Xám", slug: "new-balance-530-trang-xam", price: 2650000, sale_price: null, stock_qty: 30, short_description: "Phong cách retro runner.", is_featured: true, status: true },
  { id: 4, category_id: 1, brand_id: 4, sku: "CV-C70H", name: "Converse Chuck 70 High Đen", slug: "converse-chuck-70-high-den", price: 1950000, sale_price: 1750000, stock_qty: 0, short_description: "Canvas dày dặn, đế cao su.", is_featured: false, status: true },
  { id: 5, category_id: 1, brand_id: 5, sku: "BT-LD", name: "Biti's Hunter X LiteDash Xanh Navy", slug: "bitis-hunter-x-litedash-xanh-navy", price: 1150000, sale_price: 990000, stock_qty: 36, short_description: "Nhẹ, êm, giá dễ chịu.", is_featured: false, status: true },
  { id: 6, category_id: 4, brand_id: 6, sku: "CR-CLG", name: "Crocs Classic Clog Kem", slug: "crocs-classic-clog-kem", price: 1490000, sale_price: 1290000, stock_qty: 29, short_description: "Dép sục chống nước.", is_featured: true, status: true },
  { id: 7, category_id: 3, brand_id: 1, sku: "LF-001", name: "Loafer Da Bò Nâu", slug: "loafer-da-bo-nau", price: 1850000, sale_price: null, stock_qty: 12, short_description: "Da bò thật, lịch sự.", is_featured: false, status: true },
  { id: 8, category_id: 2, brand_id: 1, sku: "NIKE-PEG", name: "Nike Pegasus 41", slug: "nike-pegasus-41", price: 3500000, sale_price: 3190000, stock_qty: 15, short_description: "Giày chạy bộ đa dụng.", is_featured: false, status: true },
  { id: 9, category_id: 4, brand_id: 2, sku: "ADI-ADL", name: "Adidas Adilette Shower", slug: "adidas-adilette-shower", price: 650000, sale_price: null, stock_qty: 60, short_description: "Dép quai ngang quen thuộc.", is_featured: false, status: true },
  { id: 10, category_id: 1, brand_id: 3, sku: "NB-574", name: "New Balance 574 Xanh Rêu", slug: "new-balance-574-xanh-reu", price: 2450000, sale_price: null, stock_qty: 8, short_description: "Form quốc dân.", is_featured: false, status: false },
  { id: 11, category_id: 1, brand_id: 4, sku: "CV-AS", name: "Converse Chuck Taylor All Star", slug: "converse-chuck-taylor-all-star", price: 1450000, sale_price: 1250000, stock_qty: 40, short_description: "Cổ điển, dễ phối đồ.", is_featured: false, status: true },
  { id: 12, category_id: 3, brand_id: 5, sku: "BT-DR", name: "Biti's Giày Tây Derby Đen", slug: "bitis-giay-tay-derby-den", price: 990000, sale_price: null, stock_qty: 18, short_description: "Giày công sở.", is_featured: false, status: true },
];

export const users: AdminUser[] = [
  { id: 1, name: "Quản trị viên Sơn Kiệt", email: "admin@shoeshop.vn", phone: "0900000001", role: "admin", status: "active", created_at: "2026-08-01T08:00:00" },
  { id: 2, name: "Đào Xuân Sơn", email: "son@shoeshop.vn", phone: "0912345678", role: "member", status: "active", created_at: "2026-08-05T10:30:00" },
  { id: 3, name: "Nguyễn Lương Kiệt", email: "kiet@shoeshop.vn", phone: "0923456789", role: "member", status: "active", created_at: "2026-08-12T14:15:00" },
  { id: 4, name: "Phạm Quốc Dũng", email: "dung.pham@gmail.com", phone: "0934567890", role: "member", status: "locked", created_at: "2026-09-02T09:45:00" },
  { id: 5, name: "Võ Thu Hà", email: "ha.vo@gmail.com", phone: "0945678901", role: "member", status: "active", created_at: "2026-09-10T16:20:00" },
  { id: 6, name: "Đặng Gia Huy", email: "huy.dang@gmail.com", phone: "0956789012", role: "member", status: "active", created_at: "2026-09-18T11:05:00" },
  { id: 7, name: "Trần Thị Bình", email: "binh.tran@gmail.com", phone: "0967890123", role: "member", status: "active", created_at: "2026-10-03T08:10:00" },
];

export const orders: AdminOrder[] = [
  { id: 1, order_code: "DH2610200001", customer_name: "Đào Xuân Sơn", customer_phone: "0912345678", shipping_address: "45 Nguyễn Huệ, Q1, TP.HCM", payment_method: "cod", payment_status: "paid", status: "completed", subtotal: 2690000, discount_amount: 0, shipping_fee: 0, total_amount: 2690000, created_at: "2026-10-20T09:15:00" },
  { id: 2, order_code: "DH2610210002", customer_name: "Trần Thị Bình", customer_phone: "0967890123", shipping_address: "12 Lê Lợi, Q1, TP.HCM", payment_method: "bank_transfer", payment_status: "paid", status: "shipping", subtotal: 3790000, discount_amount: 250000, shipping_fee: 0, total_amount: 3540000, created_at: "2026-10-21T14:02:00" },
  { id: 3, order_code: "DH2610220003", customer_name: "Nguyễn Lương Kiệt", customer_phone: "0923456789", shipping_address: "8 Hai Bà Trưng, Q3, TP.HCM", payment_method: "cod", payment_status: "unpaid", status: "confirmed", subtotal: 4440000, discount_amount: 0, shipping_fee: 0, total_amount: 4440000, created_at: "2026-10-22T10:40:00" },
  { id: 4, order_code: "DH2610220004", customer_name: "Phạm Quốc Dũng", customer_phone: "0934567890", shipping_address: "99 Võ Văn Tần, Q3, TP.HCM", payment_method: "momo", payment_status: "unpaid", status: "cancelled", subtotal: 990000, discount_amount: 0, shipping_fee: 30000, total_amount: 1020000, created_at: "2026-10-22T16:25:00" },
  { id: 5, order_code: "DH2610230005", customer_name: "Võ Thu Hà", customer_phone: "0945678901", shipping_address: "5 Pasteur, Q1, TP.HCM", payment_method: "cod", payment_status: "unpaid", status: "pending", subtotal: 2650000, discount_amount: 0, shipping_fee: 0, total_amount: 2650000, created_at: "2026-10-23T08:05:00" },
  { id: 6, order_code: "DH2610240006", customer_name: "Đặng Gia Huy", customer_phone: "0956789012", shipping_address: "21 Cách Mạng Tháng 8, Q10, TP.HCM", payment_method: "bank_transfer", payment_status: "unpaid", status: "pending", subtotal: 1290000, discount_amount: 0, shipping_fee: 30000, total_amount: 1320000, created_at: "2026-10-24T19:30:00" },
];

export const orderItems: AdminOrderItem[] = [
  { id: 1, order_id: 1, product_name: "Nike Air Force 1 Low Trắng", size: "42", unit_price: 2690000, quantity: 1, total_price: 2690000 },
  { id: 2, order_id: 2, product_name: "Adidas Ultraboost Light Đen", size: "41", unit_price: 3790000, quantity: 1, total_price: 3790000 },
  { id: 3, order_id: 3, product_name: "New Balance 530 Trắng Xám", size: "40", unit_price: 2650000, quantity: 1, total_price: 2650000 },
  { id: 4, order_id: 3, product_name: "Converse Chuck 70 High Đen", size: "40", unit_price: 1750000, quantity: 1, total_price: 1750000 },
  { id: 5, order_id: 4, product_name: "Biti's Hunter X LiteDash Xanh Navy", size: "39", unit_price: 990000, quantity: 1, total_price: 990000 },
  { id: 6, order_id: 5, product_name: "New Balance 530 Trắng Xám", size: "41", unit_price: 2650000, quantity: 1, total_price: 2650000 },
  { id: 7, order_id: 6, product_name: "Crocs Classic Clog Kem", size: "38", unit_price: 1290000, quantity: 1, total_price: 1290000 },
];

export const promotions: AdminPromotion[] = [
  { id: 1, code: "GIAM10", name: "Giảm 10% đơn từ 500K", discount_type: "percent", discount_value: 10, min_order_amount: 500000, usage_limit: 200, used_count: 12, starts_at: "2026-12-01T00:00:00", expires_at: "2027-03-31T23:59:59", status: true },
  { id: 2, code: "GIAM100K", name: "Giảm trực tiếp 100.000đ", discount_type: "fixed", discount_value: 100000, min_order_amount: 1500000, usage_limit: 100, used_count: 0, starts_at: "2026-12-27T00:00:00", expires_at: "2027-02-28T23:59:59", status: true },
  { id: 3, code: "FREESHIP", name: "Miễn phí vận chuyển tháng 8", discount_type: "fixed", discount_value: 30000, min_order_amount: 0, usage_limit: 50, used_count: 50, starts_at: "2026-08-01T00:00:00", expires_at: "2026-08-31T23:59:59", status: true },
];

export const getCategoryName = (id: number) => categories.find((c) => c.id === id)?.name ?? "—";
export const getBrandName = (id: number) => brands.find((b) => b.id === id)?.name ?? "—";
export const getProductById = (id: string | number) => products.find((p) => p.id === Number(id));
export const getOrderItems = (orderId: number) => orderItems.filter((i) => i.order_id === orderId);
