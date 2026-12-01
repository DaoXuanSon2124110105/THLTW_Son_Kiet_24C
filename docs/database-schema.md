# Thiết Kế Cơ Sở Dữ Liệu – Cửa Hàng Bán Giày Dép

Tài liệu thiết kế CSDL cho môn **Thực Hành Lập Trình Web (229221)** (`backend/`).

## 1. Danh sách bảng & ánh xạ chức năng

| Nhóm | Bảng | Chức năng liên quan |
| :--- | :--- | :--- |
| Tài khoản & Hệ thống | `users`, `password_reset_tokens`, `sessions` | `FUNC-MEM-01..05`, `FUNC-ADM-AUTH-01..02`, `FUNC-ADM-MEM-01..04` |
| Cấu hình website | `site_settings` | `FUNC-ADM-CONFIG-01` |
| Danh mục & Sản phẩm giày dép | `categories`, `brands`, `products`, `product_images`, `product_variants` | `FUNC-HOME-01`, `FUNC-PROD-01..03`, `FUNC-ADM-CATE-*`, `FUNC-ADM-BRAND-*`, `FUNC-ADM-PROD-*` |
| Giỏ hàng & Khuyến mãi | `carts`, `cart_items`, `promotions` | `FUNC-CART-01..03`, `FUNC-ORDER-02`, `FUNC-ADM-PROMO-*` |
| Đơn hàng & Lịch sử xử lý | `orders`, `order_items`, `order_status_histories` | `FUNC-ORDER-01..05`, `FUNC-ADM-ORDER-01..04` |
| Nội dung & Giao diện | `post_categories`, `posts`, `pages`, `menus`, `banners`, `contacts` | `FUNC-HOME-01`, `FUNC-POST-U-*`, `FUNC-PAGE-U-01`, `FUNC-CONTACT-U-01`, `FUNC-ADM-PCAT/POST/PAGE/MENU/BANNER/CONTACT-*` |
| Quản lý kho | `stock_transactions`, `stock_transaction_items` | `FUNC-ADM-STOCK-01..03` |

## 2. Sơ đồ quan hệ thực thể (ERD)

```mermaid
erDiagram
    users ||--o{ orders : places
    users ||--o| carts : owns
    users ||--o{ posts : writes
    users ||--o{ contacts : sends
    users ||--o{ stock_transactions : creates

    categories ||--o{ categories : parent_of
    categories ||--o{ products : contains
    brands ||--o{ products : owns

    products ||--o{ product_images : has
    products ||--o{ product_variants : has_sizes_colors
    products ||--o{ cart_items : in_cart
    products ||--o{ order_items : ordered
    products ||--o{ stock_transaction_items : stocked

    product_variants ||--o{ cart_items : variant
    product_variants ||--o{ order_items : variant
    product_variants ||--o{ stock_transaction_items : variant

    carts ||--o{ cart_items : contains
    promotions ||--o{ carts : applied_to
    promotions ||--o{ orders : discounted_by

    orders ||--o{ order_items : contains
    orders ||--o{ order_status_histories : tracks

    post_categories ||--o{ posts : categorizes
    menus ||--o{ menus : parent_of
    stock_transactions ||--o{ stock_transaction_items : contains
```

## 3. Ràng buộc toàn vẹn dữ liệu

- **Xóa có kiểm tra ràng buộc (`restrictOnDelete`):**
  - Không thể xóa `categories` / `brands` nếu còn `products`.
  - Không thể xóa `products` / `product_variants` nếu đã xuất hiện trong `order_items` hoặc `stock_transaction_items`.
  - Không thể xóa `users` nếu thành viên đã có `orders`.
  - Không thể xóa `post_categories` nếu còn `posts`; không thể xóa `menus` cha nếu còn `menus` con.
- **Đơn hàng & Kho:**
  - `orders` lưu cả `user_id` (nullable cho Khách vãng lai) và snapshot thông tin người nhận (`customer_name`, `customer_phone`, `shipping_address`).
  - `order_items` lưu snapshot `product_name`, `size`, `color`, `unit_price` tại thời điểm đặt hàng.
  - `stock_transaction_items` lưu `stock_before` và `stock_after` để truy vết biến động tồn kho khi nhập/xuất.

## 4. Khởi tạo CSDL trên MySQL

1. Mở MySQL (XAMPP / Laragon) và tạo database tên `thltw_son_kiet_24c` (encoding `utf8mb4_unicode_ci`).
2. Chạy migration & seeder trong thư mục `backend`:

```powershell
cd backend
php artisan migrate --seed
```

Tài khoản mẫu sau khi seed:
- **Admin:** `admin@shoeshop.vn` / `password`
- **Thành viên:** `son@shoeshop.vn` / `password` và `kiet@shoeshop.vn` / `password`
