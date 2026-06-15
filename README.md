# Góc Lặng Shop - PHP MVC

Dự án PHP thuần dùng Laragon + MySQL, đúng format bài 1-6 trong PDF:

- Bài 1: cấu trúc MVC với `index.php`, `.htaccess`, `app/controllers`, `app/models`, `app/views`.
- Bài 2: kết nối MySQL, CRUD sản phẩm/danh mục.
- Bài 3: giỏ hàng, đặt hàng, thanh toán COD/chuyển khoản/ví điện tử.
- Bài 4: đăng ký, đăng nhập, phân quyền Admin/User.
- Bài 5: RESTful API sản phẩm.
- Bài 6: bảo mật API bằng JWT.

## Chạy với Laragon

1. Copy thư mục `GocLang_Shop` vào `C:\laragon\www\GocLang_Shop` nếu chưa nằm trong web root.
2. Start All trong Laragon.
3. Chạy `composer install` để cài `firebase/php-jwt` cho Bài 6.
4. Mở `http://localhost/GocLang_Shop/install.php` để tạo database và seed dữ liệu mẫu.
5. Nếu muốn làm thủ công, import `database/schema.sql` bằng phpMyAdmin/HeidiSQL.
6. Kiểm tra cấu hình MySQL tại `app/config/database.php`.
7. Truy cập `http://localhost/GocLang_Shop/`.

Tài khoản mặc định:

- Admin: `admin@goclang.vn` / `Admin@123`
- User: `user@goclang.vn` / `User@123`

API:

- `GET /api/products`
- `GET /api/products/{id}`
- `GET /api/categories`
- `GET /api/categories/{id}`
- `POST /api/auth` hoặc `POST /product/api/auth`
- `POST /api/categories`, `PUT /api/categories/{id}`, `DELETE /api/categories/{id}` cần header `Authorization: Bearer <token>` của admin.
- Alias theo PDF: `/api/product` và `/api/category`.
- Alias trong demo: `/product/api/products`, `/product/api/categories`, `/product/api/product`, `/product/api/category`.
- `POST /api/products`, `PUT /api/products/{id}`, `DELETE /api/products/{id}` cần header `Authorization: Bearer <token>` của admin.

## Email xác nhận

Luồng đặt hàng, đặt chỗ và đặt lại mật khẩu đã có gửi email. Nếu muốn dùng SMTP thật, cài PHPMailer và cấu hình biến môi trường:

```bash
composer require phpmailer/phpmailer
```

Biến môi trường hỗ trợ: `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASS`, `SMTP_SECURE`, `MAIL_FROM`, `MAIL_FROM_NAME`.

Nếu chưa cấu hình SMTP, hệ thống thử `mail()` của PHP; nếu không gửi được sẽ ghi nội dung vào `app/storage/mail.log` để test local.
