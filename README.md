# Tạp chí điện tử "DÂN TỘC HỌC & TÔN GIÁO HỌC"

Laravel 12 · MySQL · Blade · Tailwind CSS 4 · Alpine.js · Vite · Quill 2

Bám theo mockup `docs/mockups/tap chi dien tu-01` (Trang chủ) và `-02` (Chi tiết bài viết).

## Chạy nhanh (macOS + XAMPP)

1. Mở XAMPP, **Start MySQL** (không bắt buộc Start Apache nếu dùng `artisan serve`).
2. Cần: PHP ≥ 8.2, Composer, Node.js ≥ 20.
3. Trong Terminal:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/list/thu-dien-tu
bash setup.sh          # composer install, .env, key, tạo DB, migrate --seed, storage:link, npm build
php artisan serve      # http://127.0.0.1:8000
```

Hoặc chạy từng bước thủ công:

```bash
composer install
cp .env.example .env && php artisan key:generate
# tạo database `tapchi_dantoc` (utf8mb4_unicode_ci) trong phpMyAdmin
php artisan migrate:fresh --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

| Khu vực | Địa chỉ |
|---|---|
| Trang chủ | http://127.0.0.1:8000 |
| Quản trị | http://127.0.0.1:8000/admin |
| Tài khoản admin | `admin@tapchi.vn` / `Admin@123` |

> Nếu MySQL của XAMPP có mật khẩu root hoặc cổng khác, sửa `DB_*` trong `.env`.
> Khi sửa giao diện: `npm run dev` (hot reload) thay cho `npm run build`.

## Kiểm thử

```bash
php artisan test          # cần extension pdo_sqlite + gd
php artisan route:list    # xem toàn bộ route
```

Bộ test (`tests/Feature`) seed dữ liệu rồi gọi mọi trang Client/Admin, kiểm tra phân quyền, đăng nhập,
CRUD bài viết/chuyên mục/slide/banner, upload ảnh, tăng lượt xem, cấu hình website.

## Cấu trúc

```
routes/web.php            Route Client  (/, /gioi-thieu, /chuyen-muc/{slug}, /bai-viet/{slug}, /tim-kiem)
routes/admin.php          Route Admin   (prefix /admin, name admin., ['auth','is_admin'])
app/Http/Controllers/Client|Admin
app/Http/Requests/Admin   Form Request (validation tiếng Việt)
app/Http/Middleware/EnsureUserIsAdmin.php   alias `is_admin`
app/Models                User, Category, Post, HeroSlide, FeatureBanner, Setting
app/Providers/AppServiceProvider.php   View Composer: menu, footer, cột "Tin nổi bật"
database/migrations, database/seeders
resources/views/client/…  layouts/app + partials (header, footer, sidebar-featured, pagination, post-card)
resources/views/admin/…   layouts/app + partials (sidebar, topbar, flash, toggle, pagination)
resources/css, resources/js   app.* (Client) và admin.* (Admin + Quill)
public/images/demo        Ảnh demo cắt từ ảnh gốc trong file thiết kế (tap chi dien tu.ai)
public/images/logo-*.svg  Logo vector (header/footer) lấy từ file thiết kế
```

## Ghi chú vận hành

- **Ảnh upload** lưu ở `storage/app/public/…` và truy cập qua `public/storage` (`php artisan storage:link`).
  Ảnh chèn trong trình soạn thảo lưu ở `storage/app/public/uploads`, URL dạng `/storage/uploads/...`.
- **Ảnh demo** nằm ở `public/images/demo`; trong DB lưu đường dẫn `images/demo/...`. Khi bạn upload ảnh mới
  qua Admin, ảnh demo không bị xóa khỏi ổ đĩa.
- **Phân quyền**: chỉ `role = admin` vào được `/admin` (`editor`, `user` bị chuyển về trang đăng nhập).
- **Feature banner**: chữ căn trái → "chữ chính" đứng trên "chữ viết tay" (VĂN HÓA / Người Ê Đê);
  chữ căn phải → ngược lại (Nghệ thuật / CỒNG CHIÊNG), đúng như mockup.
- **Trang chủ** chỉ lấy 2 bài `is_featured_home` mới nhất, 4 bài `is_sidebar_highlight` mới nhất và 6 bài
  nhiều lượt xem nhất (hằng số `POPULAR_LIMIT` trong `Client\HomeController`).
- Bài `published` có `published_at` ở tương lai sẽ chưa hiển thị (hẹn giờ đăng).
- Menu trên header lấy từ các chuyên mục bật "Hiện trên menu"; slug `gioi-thieu` trỏ tới trang Giới thiệu.
- Phông chữ được đóng gói sẵn qua `@fontsource` (không cần Internet): Allison, Playfair Display ExtraBold,
  Source Sans 3 (≈ Myriad Pro), Carlito (≈ Calibri), Caladea (≈ Cambria); nội dung dùng Arial của hệ thống.
- **Giao diện Client bám file thiết kế 1920px**: mọi kích thước desktop là `calc(N * var(--u))` trong
  `resources/css/app.css` (`--u` = 1px của thiết kế, co giãn theo chiều rộng màn hình, tối đa 1920px).
  Giãn dòng nội dung bài viết lấy theo thiết kế (24px/24px) – đổi biến `--article-leading` nếu muốn thoáng hơn.
- Ảnh demo đã được cắt đúng khung hiển thị của thiết kế từ ảnh gốc; ảnh bạn tải lên qua Admin được `object-fit: cover`
  vào cùng khung (tỉ lệ khung: hero 1920:450, thẻ tin chính 1012:477, thumbnail sidebar 273:194, thẻ Đọc nhiều 413:455).
- Triển khai thật: đặt `APP_ENV=production`, `APP_DEBUG=false`, trỏ document root vào thư mục `public/`,
  chạy `npm run build`, `php artisan config:cache route:cache view:cache`.

## Triển khai miễn phí lên Render (Docker)

1. Đẩy code lên GitHub (repo riêng hoặc công khai).
2. Vào https://render.com → **New → Blueprint** → chọn repo (Render đọc `render.yaml`) → **Apply**.
3. Chờ build xong, mở link `https://<tên>.onrender.com`.
4. Đăng nhập `/admin` với `admin@tapchi.vn` và mật khẩu trong **Environment → ADMIN_PASSWORD**.

Lưu ý gói Free: web "ngủ" sau ~15 phút không có người truy cập (lần đầu mở lại mất ~30–60 giây); dùng SQLite trong container nên **dữ liệu và ảnh tải lên sẽ mất khi khởi động lại/deploy lại** (tự seed lại dữ liệu mẫu). Muốn giữ dữ liệu lâu dài hãy dùng MySQL/Postgres ngoài và đặt `DB_*` trong Environment.
