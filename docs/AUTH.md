# API xác thực (Auth) – Laravel Sanctum

Triển khai theo bài giảng **"Hướng dẫn xây dựng API với Laravel – Phần 3: AUTH"**, điều chỉnh cho CSDL thực tế của dự án
(**một bảng `users`** có cột `role` = `admin|member`, `status` = `active|locked`).

## 1. Cài đặt sau khi cập nhật code

```bash
cd backend
php artisan migrate        # thêm cột users.last_login_at
```

Không cần `migrate:fresh`, dữ liệu cũ giữ nguyên. Không có package mới.

## 2. Điểm khác so với bài giảng

| Bài giảng | Dự án này | Lý do |
|---|---|---|
| 2 bảng `members` / `admins` | 1 bảng `users`, phân biệt bằng `role` | Đúng với `database-schema.md` |
| Admin đăng nhập bằng `username` | Admin đăng nhập bằng **`email`** | Bảng `users` không có `username` |
| Vai trò admin / editor / sale | Chỉ `admin` và `member` | Schema chỉ có 2 role |
| `status` kiểu số | `active` / `locked` | Theo schema |
| `password` tối thiểu 6 ký tự | Giữ nguyên 6 | Dữ liệu mẫu của môn dùng `123456` |

`role` và `status` **không bao giờ** nhận từ client: `/auth/register` luôn tạo `member`, `/admin/register` luôn tạo `admin`.

## 3. Endpoint

Header cho mọi API có token: `Authorization: Bearer <token>` và `Accept: application/json`.

### Thành viên (`/api/auth/*`)

| Method | URL | Token | Mô tả |
|---|---|---|---|
| POST | `/auth/register` | – | Đăng ký, trả về token luôn. Throttle 10/phút |
| POST | `/auth/login` | – | Đăng nhập. Throttle **5/phút** |
| POST | `/auth/logout` | member | Xóa token hiện tại |
| GET | `/auth/me` | member | Thông tin tài khoản |
| POST | `/auth/password/otp` | member | Gửi OTP 6 số về email (cần `current_password`). Throttle 3/phút |
| PUT | `/auth/password` | member | Đổi mật khẩu bằng OTP (`otp`, `password`, `password_confirmation`) |

### Quản trị (`/api/admin/*`)

| Method | URL | Token | Mô tả |
|---|---|---|---|
| POST | `/admin/login` | – | Đăng nhập admin bằng email. Throttle **5/phút** |
| POST | `/admin/logout` | admin | Đăng xuất |
| GET | `/admin/me` | admin | Thông tin admin |
| POST | `/admin/register` | admin | Admin tạo thêm admin (không trả token) |
| * | `/admin/brands`, `/admin/categories`, `/admin/products` … | admin | CRUD cũ, **nay bắt buộc token admin** |

Các API công khai (`GET /api/brands`, `/categories`, `/products`…) **không đổi**.

### Ví dụ

```http
POST /api/auth/login
{ "email": "son@shoeshop.vn", "password": "password" }

200 { "message": "Đăng nhập thành công.", "token": "1|abc…", "token_type": "Bearer",
      "member": { "id": 2, "name": "…", "email": "…", "status": "active", … } }
```

### Mã lỗi

| Mã | Khi nào |
|---|---|
| 401 | Sai email/mật khẩu (**cùng một thông báo** cho "sai email" và "sai mật khẩu" để không lộ email nào tồn tại); thiếu/sai/hết hạn token |
| 403 | Token hợp lệ nhưng sai loại tài khoản (member gọi `/admin/*`, admin gọi `/auth/*`); tài khoản bị khóa |
| 422 | Dữ liệu không hợp lệ (email trùng, mật khẩu xác nhận không khớp, OTP sai/hết hạn…) |
| 429 | Vượt giới hạn throttle |

Tài khoản **bị khóa sau khi đã đăng nhập** cũng bị chặn ngay ở request kế tiếp (middleware kiểm tra `status` mỗi lần).

## 4. Đổi mật khẩu bằng OTP

1. `POST /auth/password/otp` với `current_password` → server tạo mã 6 số, **lưu dạng băm** vào `password_reset_tokens`, gửi email.
2. `PUT /auth/password` với `otp`, `password`, `password_confirmation`.

Quy tắc: OTP sống **10 phút**, dùng **1 lần**, sai tối đa **5 lần** (sau đó phải xin mã mới), xin mã mới thì mã cũ mất hiệu lực.
Đổi thành công → các token ở **thiết bị khác bị thu hồi**, token đang dùng được giữ.

> Lưu ý: file PDF mình đọc dừng ở mục 7 nên **chưa có nội dung chi tiết mục 8**. Phần OTP được làm theo lộ trình trong bài; nếu thầy
> yêu cầu khác (ví dụ OTP gửi cho người *quên* mật khẩu, chưa đăng nhập) thì chỉ cần chỉnh `MemberPasswordController`.

### Xem OTP khi chạy local

`.env` đang để `MAIL_MAILER=log` nên email **không gửi thật** mà ghi vào `storage/logs/laravel.log`: tìm dòng có "Mã OTP".
Muốn gửi thật qua Gmail, đặt trong `.env`:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=<App Password 16 ký tự>
MAIL_SCHEME=null   # hoặc để null với port 587
MAIL_FROM_ADDRESS=your@gmail.com
```

## 5. Frontend

- Lưu `token` sau khi login, gửi kèm `Authorization: Bearer <token>` cho **mọi** `/api/admin/*` (trước đây không cần).
- Token Sanctum mặc định **không hết hạn** (`'expiration' => null` trong `backend/config/sanctum.php`); muốn hết hạn thì đổi thành số phút, ví dụ `60 * 24`.
- Frontend (Next.js) chạy khác origin: Laravel 13 đã bật CORS mặc định cho `api/*`; gửi header `Authorization` bình thường. Nếu bị chặn CORS thì chạy `php artisan config:publish cors` rồi chỉnh `allowed_origins`.

## 6. Tài khoản seed

| Email | Role | Mật khẩu |
|---|---|---|
| `admin@shoeshop.vn` | admin | `password` |
| `son@shoeshop.vn`, `kiet@shoeshop.vn` | member | `password` |

## 7. Ghi chú kỹ thuật

- Middleware `user.type:admin|member` (`EnsureUserType`) chạy **sau** `auth:sanctum`. Middleware cũ `admin` (`EnsureAdmin`) không còn được route nào dùng, giữ lại file để không xóa code của bạn; có thể xóa nếu muốn.
- Test: `php artisan test` (25 test, trong đó 16 test mới ở `tests/Feature/Api/AuthTest.php`), đã chạy trên SQLite và MySQL.
