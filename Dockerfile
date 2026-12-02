
FROM php:8.3-apache

# Instal ekstensi PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Aktifkan mod_rewrite Apache
RUN a2enmod rewrite

# Salin seluruh project ke direktori Apache
COPY . /var/www/html/

# Atur hak akses direktori
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
