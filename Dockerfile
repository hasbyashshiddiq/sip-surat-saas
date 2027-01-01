# Tahap 1: Build CSS/JS (Vite) jika proyek menggunakannya
FROM node:20-alpine AS assets
WORKDIR /app
COPY . .
RUN mkdir -p public/build && \
    if [ -f package.json ] && ( [ -f vite.config.js ] || [ -f vite.config.mjs ] || [ -f vite.config.ts ] ); then \
      (npm ci --no-audit --no-fund || npm install --no-audit --no-fund) && npm run build; \
    fi

# Tahap 2: Server PHP 8.3 + Apache untuk Laravel
FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    git curl unzip \
    libpng-dev libjpeg-dev libfreetype6-dev \
    libzip-dev libsqlite3-dev libonig-dev \
    libxml2-dev libpq-dev libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
       pdo pdo_sqlite pdo_mysql pdo_pgsql \
       mbstring exif pcntl bcmath gd zip intl \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Arahkan Apache langsung ke folder public/ Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && printf "<Directory /var/www/html/public>\n\tOptions FollowSymLinks\n\tAllowOverride All\n\tRequire all granted\n</Directory>\nServerName localhost\n" > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

# Pasang Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin isi proyek
COPY . .

# Salin hasil build aset frontend dari tahap 1
COPY --from=assets /app/public/build ./public/build

# Pastikan folder wajib Laravel tersedia sebelum install library
RUN mkdir -p storage/framework/cache/data \
             storage/framework/sessions \
             storage/framework/views \
             storage/logs \
             storage/app/public \
             bootstrap/cache \
             database

# Install library PHP (termasuk Faker agar seeder tidak error)
RUN composer install --optimize-autoloader --no-interaction

# Pasang script startup dan bersihkan format baris Windows (CRLF)
COPY start.sh /usr/local/bin/start.sh
RUN sed -i 's/\r$//' /usr/local/bin/start.sh && chmod +x /usr/local/bin/start.sh

EXPOSE 10000
CMD ["/usr/local/bin/start.sh"]
