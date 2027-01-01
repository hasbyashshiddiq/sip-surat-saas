#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Sesuaikan port Apache dengan port yang diberikan Render
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Hapus file hot Vite jika tidak sengaja terbawa
rm -f /var/www/html/public/hot

# Pastikan seluruh folder wajib tersedia
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public \
         bootstrap/cache \
         database

# Bersihkan cache konfigurasi lama
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Siapkan SQLite otomatis (migrate + seed saat file DB baru dibuat)
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
  DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
  if [ ! -f "$DB_PATH" ]; then
    mkdir -p "$(dirname "$DB_PATH")"
    touch "$DB_PATH"
    php artisan migrate --force
    php artisan db:seed --force
  else
    php artisan migrate --force
  fi
else
  php artisan migrate --force
fi

# Buat link folder storage agar logo kop / upload tampil
rm -rf /var/www/html/public/storage
php artisan storage:link || true

# Berikan izin tulis ke Apache (wajib setelah migrate)
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache database
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ] && [ -f "${DB_DATABASE:-/var/www/html/database/database.sqlite}" ]; then
  chmod 664 "${DB_DATABASE:-/var/www/html/database/database.sqlite}"
fi

# Jalankan server web
exec apache2-foreground
