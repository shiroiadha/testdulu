FROM php:8.2-apache

# Menginstall ekstensi PDO dan MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Mengaktifkan mod_rewrite Apache untuk kebutuhan routing
RUN a2enmod rewrite

# Menentukan folder kerja di dalam kontainer
WORKDIR /var/www/html

# Menyesuaikan hak akses folder web
RUN chown -R www-data:www-data /var/www/html