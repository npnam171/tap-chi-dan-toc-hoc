#!/usr/bin/env bash
# Cài đặt nhanh trên macOS + XAMPP:  bash setup.sh
# Yêu cầu: XAMPP đã bật MySQL, đã cài Composer và Node.js (npm).
set -euo pipefail
cd "$(dirname "$0")"

XAMPP_BIN="/Applications/XAMPP/xamppfiles/bin"
DB_NAME="tapchi_dantoc"

# 1) Chọn PHP: ưu tiên PHP của XAMPP (cần PHP >= 8.2)
if [ -x "$XAMPP_BIN/php" ]; then PHP="$XAMPP_BIN/php"; else PHP="$(command -v php)"; fi
echo "==> Dùng PHP: $PHP ($($PHP -r 'echo PHP_VERSION;'))"
$PHP -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);' \
  || { echo "!! Cần PHP >= 8.2. Hãy cập nhật XAMPP hoặc dùng PHP 8.2+ (brew install php@8.3)."; exit 1; }

COMPOSER="$(command -v composer || true)"
[ -n "$COMPOSER" ] || { echo "!! Chưa cài Composer: https://getcomposer.org/download/"; exit 1; }

# 2) Thư viện PHP
echo "==> composer install"
$PHP "$COMPOSER" install --no-interaction --prefer-dist

# 3) File .env + APP_KEY
[ -f .env ] || cp .env.example .env
$PHP artisan key:generate --ansi

# 4) Tạo database (bỏ qua nếu không có mysql client của XAMPP)
if [ -x "$XAMPP_BIN/mysql" ]; then
  echo "==> Tạo database $DB_NAME"
  "$XAMPP_BIN/mysql" -uroot -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" \
    || echo "!! Không tạo được database tự động - hãy tạo '$DB_NAME' trong phpMyAdmin rồi chạy lại."
fi

# 5) Bảng + dữ liệu mẫu + liên kết storage
echo "==> migrate:fresh --seed"
$PHP artisan migrate:fresh --seed --force
$PHP artisan storage:link --force || true

# 6) Giao diện (Tailwind + Alpine + Quill qua Vite)
echo "==> npm install && npm run build"
npm install
npm run build

echo
echo "Hoàn tất!  Chạy:  $PHP artisan serve"
echo "  Trang chủ : http://127.0.0.1:8000"
echo "  Quản trị  : http://127.0.0.1:8000/admin   (admin@tapchi.vn / Admin@123)"
