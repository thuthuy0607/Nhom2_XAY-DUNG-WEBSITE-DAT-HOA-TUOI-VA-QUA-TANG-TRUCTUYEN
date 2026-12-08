# Nhom2_XAY-DUNG-WEBSITE-DAT-HOA-TUOI-VA-QUA-TANG-TRUC-TUYEN
# Bloom & Gift – Website bán hoa tươi và quà tặng trực tuyến

Dự án môn Lập trình Mã nguồn mở, xây dựng bằng Laravel. README này hướng dẫn cài đặt dự án trên một máy tính mới.

## 1. Công nghệ và yêu cầu

- PHP **8.3 trở lên** và các extension PHP thông dụng: `mbstring`, `openssl`, `pdo_mysql` (nếu dùng MySQL), `sqlite3`/`pdo_sqlite` (nếu dùng SQLite), `tokenizer`, `xml`, `ctype`, `fileinfo`, `bcmath`, `gd` hoặc `imagick`.
- Composer.
- Node.js và npm.
- MySQL 8.x (nếu chọn MySQL) hoặc SQLite.
- Git (không bắt buộc, chỉ cần nếu clone từ repository).

> Dự án khai báo Laravel `^13.17` trong `composer.json`, vì vậy cần dùng phiên bản PHP đáp ứng yêu cầu của Laravel và Composer dependencies.

## 2. Giải nén dự án

Giải nén file. Mở Terminal/PowerShell tại thư mục dự án, tức thư mục có các file `artisan`, `composer.json` và `package.json`.

Ví dụ:

```bash
cd Web
```

Nếu dùng Git, clone repository của nhóm rồi chuyển vào thư mục chứa `artisan`.

## 3. Cài đặt thư viện PHP và tạo file môi trường

Chạy tại thư mục dự án:

```bash
composer install
```

Tạo file `.env` từ mẫu. Nếu `.env` đã có sẵn, không ghi đè file đó:

**Windows PowerShell**
```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

**macOS / Linux**
```bash
cp -n .env.example .env
```

Tạo khóa ứng dụng:

```bash
php artisan key:generate
```

## 4. Cấu hình cơ sở dữ liệu

Chỉ chọn **một** trong hai cách dưới đây. Mở file `.env` bằng trình soạn thảo và cập nhật cấu hình tương ứng.

### Cách A – MySQL

1. Khởi động MySQL và tạo database (ví dụ tên `bloom_gift`) bằng phpMyAdmin hoặc MySQL client:

```sql
CREATE DATABASE bloom_gift
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

2. Cập nhật các dòng sau trong `.env` bằng thông tin MySQL trên máy của bạn:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bloom_gift
DB_USERNAME=root
DB_PASSWORD=mat_khau_mysql_cua_ban
```

Thay `DB_USERNAME` và `DB_PASSWORD` theo tài khoản MySQL thực tế. Nếu mật khẩu có ký tự đặc biệt, hãy bảo đảm giá trị được ghi đúng định dạng dotenv.

### Cách B – SQLite

1. Bảo đảm PHP có extension SQLite (`pdo_sqlite` và `sqlite3`).
2. Tạo file database nếu chưa có:

**Windows PowerShell**
```powershell
New-Item -ItemType File -Force database/database.sqlite
```

**macOS / Linux**
```bash
touch database/database.sqlite
```

3. Trong `.env`, đặt:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Không cần khai báo `DB_HOST`, `DB_PORT`, `DB_USERNAME` hoặc `DB_PASSWORD` khi dùng SQLite.

Sau khi thay đổi `.env`, có thể xóa cache cấu hình bằng:

```bash
php artisan config:clear
```

## 5. Tạo bảng và dữ liệu mẫu

Chạy:

```bash
php artisan migrate --seed
```

Lệnh này chạy các migration và seeder của dự án, tạo cấu hình vai trò, tài khoản demo và dữ liệu minh họa.

Nếu muốn xóa toàn bộ dữ liệu hiện có trong database rồi tạo lại từ đầu, chỉ dùng lệnh dưới đây khi chắc chắn không cần giữ dữ liệu:

```bash
php artisan migrate:fresh --seed
```

## 6. Cài đặt và build giao diện

```bash
npm install
npm run build
```

Nếu chỉ muốn chạy server để xem giao diện đã build, bước build ở trên là cần thiết. Khi phát triển giao diện, có thể mở thêm một terminal và chạy:

```bash
npm run dev
```

Giữ terminal này hoạt động trong lúc phát triển.

## 7. Khởi chạy website

Trong thư mục dự án, chạy:

```bash
php artisan serve
```

Mở trình duyệt tại:

**http://127.0.0.1:8000**

Dừng server bằng `Ctrl + C` trong terminal.

## 8. Tài khoản demo

Các tài khoản dưới đây được khai báo trong `database/seeders/DatabaseSeeder.php`. Dùng sau khi đã chạy `php artisan migrate --seed`.

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên       | `admin@example.com`      | `Admin@123456`     |
| Người bán           | `seller@example.com`     | `Seller@123456`    |
| Nhân viên bán hàng  | `sales@example.com`      | `Sales@123456`     |
| Nhân viên kho       | `warehouse@example.com`  | `Warehouse@123456` |
| Nhân viên giao hàng | `shipper@example.com`    | `Shipper@123456`   |
| Khách hàng          | `an.nguyen@example.com`  | `An@123456`        |

Đây là tài khoản phục vụ chạy thử đồ án. Không sử dụng các mật khẩu demo trên môi trường thật.

## 9. Một số lệnh hữu ích

```bash
# Xem trạng thái migration
php artisan migrate:status

# Chạy các migration mới
php artisan migrate

# Nạp lại dữ liệu mẫu (không xóa bảng trước)
php artisan db:seed

# Xóa cache ứng dụng
php artisan optimize:clear

# Chạy kiểm thử
php artisan test
```

## 10. Lỗi thường gặp

- **`composer` hoặc `php` không được nhận diện:** cài PHP/Composer và thêm vào `PATH`, sau đó mở terminal mới.
- **Thiếu PHP extension:** bật extension được báo trong cấu hình PHP đang dùng, rồi chạy lại `composer install`.
- **Không kết nối được MySQL:** kiểm tra MySQL đang chạy, tên database, cổng, username và password trong `.env`.
- **SQLite báo không tìm thấy database:** kiểm tra file `database/database.sqlite` đã được tạo và `DB_DATABASE` trỏ đúng đường dẫn.
- **Trang báo lỗi sau khi sửa `.env`:** chạy `php artisan config:clear`.
- **Giao diện thiếu CSS/JS:** chạy lại `npm install` và `npm run build`.
- **Ảnh upload không hiển thị:** chạy `php artisan storage:link`.

## 11. Lưu ý khi chuyển dự án sang máy khác

- Không gửi hoặc đưa file `.env` chứa mật khẩu, khóa ứng dụng hay API key lên repository công khai. Chỉ chia sẻ `.env.example`; mỗi máy tự tạo `.env` và cấu hình riêng.
- Không cần chuyển thư mục `vendor` hoặc `node_modules` nếu người nhận sẽ cài lại dependencies bằng Composer và npm.
- Nếu dự án có dữ liệu cần giữ, hãy xuất/backup database và chuyển riêng; `migrate --seed` chỉ tạo schema và dữ liệu mẫu, không chuyển dữ liệu cá nhân từ máy cũ.
- Các API key tùy chọn (ví dụ bản đồ hoặc thời tiết) cần được chủ dự án cung cấp và cấu hình riêng nếu chức năng tương ứng cần dùng.


## 👥 Thành viên nhóm

| MSSV       | Họ và tên              | Vai trò trong nhóm     |
|------------|------------------------|------------------------|
|2044240352  | Tiêu Thị Thu Thủy      |       Nhóm trưởng      |
|2044240267  | Trương Như Phúc        |         Thành viên     |
|2044240353  | Lê Khánh Thy           |        Thành viên      |
|2044240311  | Nguyễn Công Thành      |        Thành viên      |


---
