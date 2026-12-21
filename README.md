# BTL_PHP — Quản lý sách

Ứng dụng PHP thuần (PDO + MySQL + Bootstrap 5) quản lý **Thể loại**, **Nhà xuất bản** và **Sách**.

## Chức năng
- CRUD 3 bảng: `category`, `publisher`, `book`
- Hiển thị toàn bộ sách, tìm kiếm theo **tiêu đề** và **khoảng giá**
- Đăng ký / đăng nhập / đăng xuất (mật khẩu mã hóa bằng `password_hash`)
- Phân quyền:
  - **admin**: toàn quyền thêm / sửa / xóa, quản lý tài khoản
  - **user**: chỉ xem và tìm kiếm
  - Tài khoản đăng ký đầu tiên tự động là admin
- Email nhà xuất bản dạng `nxb<tên>@gmail.com`

## Cơ sở dữ liệu
| Bảng | Cột |
|---|---|
| category | id, name, description |
| publisher | id, name, email |
| book | id, title, author_id (→ publisher.id), category_id (→ category.id), quantity, price |
| users | id, username, password, role, created_at |

## Cài đặt
1. Bật MySQL trong XAMPP.
2. Import `database.sql` (phpMyAdmin hoặc `mysql -uroot < database.sql`).
3. Sửa thông tin kết nối trong `config/db.php` nếu cần (`DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`).
4. Chạy:
   ```
   php -S localhost:8000
   ```
   rồi mở http://localhost:8000 — hoặc chép thư mục vào `xampp/htdocs`.
5. Vào `register.php` tạo tài khoản đầu tiên (sẽ là admin).

## Cấu trúc
```
config/db.php            Kết nối PDO + hàm tiện ích
includes/auth.php        Kiểm tra đăng nhập, phân quyền
includes/header.php      Menu, thông báo
includes/footer.php
includes/auth_layout.php Giao diện trang đăng nhập/đăng ký
index.php                Danh sách + tìm kiếm sách
book.php                 Thêm / sửa / xóa sách
category.php             CRUD thể loại
publisher.php            CRUD nhà xuất bản
users.php                Quản lý tài khoản (admin)
login.php, register.php, logout.php
database.sql             Script tạo CSDL + dữ liệu mẫu
```
