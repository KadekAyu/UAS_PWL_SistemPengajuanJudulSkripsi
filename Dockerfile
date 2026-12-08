FROM php:8.3-apache

# Install dependensi sistem, ekstensi PHP untuk Laravel & PostgreSQL, serta Node.js
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    libpq-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        pgsql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        opcache \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Arahkan DocumentRoot Apache ke folder public Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Ambil Composer dari image resmi
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin file dependensi terlebih dahulu agar layer cache optimal
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# Salin seluruh kode aplikasi
COPY . .

# Jalankan post-autoload scripts Composer jika ada
RUN composer dump-autoload --optimize

# Build aset frontend (Vite/Tailwind) bila package.json tersedia
RUN if [ -f package.json ]; then \
        if [ -f package-lock.json ]; then npm ci; else npm install; fi \
        && npm run build; \
    fi

# Atur hak akses storage dan bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Sesuaikan port Apache dengan variabel PORT dari Railway (default 80) dan jalankan migrasi + cache
CMD bash -c ' \
    PORT_NUM=${PORT:-80}; \
    sed -ri "s/Listen 80/Listen ${PORT_NUM}/g" /etc/apache2/ports.conf; \
    sed -ri "s/:80>/:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf; \
    php artisan config:clear || true; \
    php artisan migrate --force || true; \
    apache2-foreground \
'