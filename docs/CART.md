# API Giỏ hàng & Sửa thông tin thành viên

Tất cả route dưới đây cần header `Authorization: Bearer <token thành viên>`.
Thiếu token → 401, token admin → 403. Tiền và tồn kho luôn do server tính.

## Sửa thông tin thành viên

| Method | URL | Body | Ghi chú |
|---|---|---|---|
| GET | /api/auth/me | — | xem thông tin |
| PUT | /api/auth/profile | `name`, `phone`, `address`, `avatar` (gửi trường nào sửa trường đó) | **không** sửa được email, password (đổi qua OTP), role, status |

## Giỏ hàng

| Method | URL | Body | Kết quả |
|---|---|---|---|
| GET | /api/cart | — | 200 giỏ (rỗng nếu chưa có) |
| POST | /api/cart/items | `product_id`, `product_variant_id` (size/màu), `quantity` | 201; thêm lại cùng size thì cộng dồn; 404 sản phẩm/size ngừng bán; 422 thiếu size hoặc vượt tồn |
| PUT | /api/cart/items/{id} | `quantity` | 200; `{id}` là id dòng giỏ (cart_items.id) |
| DELETE | /api/cart/items/{id} | — | xóa 1 dòng |
| DELETE | /api/cart/items | `{"ids":[1,2]}` | xóa nhiều dòng |
| DELETE | /api/cart | — | xóa toàn bộ giỏ + bỏ mã |
| POST | /api/cart/promotion | `{"code":"GIAM10"}` | áp mã khuyến mãi (kiểm tra hạn, lượt dùng, đơn tối thiểu, giới hạn mỗi người) |
| DELETE | /api/cart/promotion | — | bỏ mã |

`product_variant_id` lấy từ `GET /api/products` → `data[].variants[]` (id, size, color, stock_qty).

Mọi API thay đổi giỏ trả về **toàn bộ giỏ mới**: `items`, `total_quantity`, `subtotal`, `promotion`, `discount_amount`, `total_amount`.
Mỗi dòng có `available` (false khi sản phẩm bị ẩn/xóa hoặc tồn kho không đủ) để frontend cảnh báo.

Giá một dòng: giá riêng của size (nếu có) → `sale_price` → `price`. `cart_items.unit_price` chỉ là giá lúc thêm.
