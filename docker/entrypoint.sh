#!/bin/sh
set -e
cd /var/www/html

# Render cấp cổng qua biến PORT
PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Khóa ứng dụng: nếu chưa cấu hình thì tự sinh (phiên đăng nhập sẽ mất khi khởi động lại)
if [ -z "$APP_KEY" ]; then
    export APP_KEY="$(php artisan key:generate --show)"
fi

# Dùng SQLite (miễn phí, không cần máy chủ DB) khi không cấu hình DB khác
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    export DB_CONNECTION=sqlite
    export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    NEW_DB=0
    if [ ! -f "$DB_DATABASE" ]; then touch "$DB_DATABASE"; NEW_DB=1; fi
    chown www-data:www-data "$DB_DATABASE" "$(dirname "$DB_DATABASE")"
fi

php artisan migrate --force
if [ "${NEW_DB:-0}" = "1" ] || [ "${RUN_SEED:-0}" = "1" ]; then
    php artisan db:seed --force
fi

php artisan storage:link >/dev/null 2>&1 || true
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
