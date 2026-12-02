
FROM php:8.3-apache

# Instal dependensi sistem untuk ekstensi PHP
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    unzip \
    && docker-php-ext-install pdo pdo_mysql zip gd mbstring \
    && rm -rf /var/lib/apt/lists/*

# Salin Composer dari image resmi
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Aktifkan mod_rewrite Apache
RUN a2enmod rewrite

WORKDIR /var/www/html

# Salin file konfigurasi Composer
COPY composer.json composer.lock ./

# Instal library PHP
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

# Salin seluruh source code aplikasi
COPY . .

# Atur hak akses
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
