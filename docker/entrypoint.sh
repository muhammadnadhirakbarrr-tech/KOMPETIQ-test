#!/bin/bash
set -e

cd /var/www/html

# Generate app key kalau belum ada (biasanya sudah di-set via environment variable APP_KEY di Render)
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Cache config, route, view supaya performanya lebih baik
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Jalankan migrasi database (aman dipakai berulang, migrasi yang sudah jalan akan di-skip)
php artisan migrate --force

# Buat symlink storage kalau belum ada
php artisan storage:link || true

# Jalankan supervisor (yang akan start nginx + php-fpm)
exec supervisord -c /etc/supervisord.conf
