FROM php:8.4-cli

# Install ekstensi PHP dan tools yang dibutuhkan Laravel 12 + MySQL
RUN apt-get update && apt-get install -y \
    git curl unzip libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring zip gd bcmath \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Salin seluruh file proyek
COPY . .

# Install dependensi Laravel untuk produksi
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Pastikan izin folder storage & cache bisa ditulis
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

# Jalankan server Laravel di port 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
