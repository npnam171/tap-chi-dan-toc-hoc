# Xuất website tĩnh lên GitHub Pages

Thư mục `site/` là bản tĩnh của website (HTML + ảnh + font), GitHub Actions tự đăng lên
https://npnam171.github.io/tap-chi-dan-toc-hoc/ mỗi khi push nhánh `main`.

Bật lần đầu: GitHub repo → Settings → Pages → Build and deployment → Source: **GitHub Actions**.

## Cập nhật nội dung sau khi sửa trong admin
```
php artisan serve --port=8000          # APP_URL phải là http://localhost:8000
php artisan site:search-index          # chỉ mục cho ô tìm kiếm
python3 scripts/export_static.py --base /tap-chi-dan-toc-hoc
git add -A && git commit -m "Cập nhật bản tĩnh" && git push
```
Dùng tên miền riêng hoặc repo `<user>.github.io` thì đổi thành `--base ""`.
Bản tĩnh không có trang quản trị / đăng nhập (chỉ để khách xem).
