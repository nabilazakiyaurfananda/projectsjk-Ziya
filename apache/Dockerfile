FROM php:8.5-apache

# Install ekstensi PHP untuk MySQL/MariaDB
RUN docker-php-ext-install mysqli pdo pdo_mysql

# (Opsional) Mengaktifkan mod_rewrite kalau nanti butuh
RUN a2enmod rewrite

# DocumentRoot bawaan sudah /var/www/html
WORKDIR /var/www/html

# Hardening Apache dan PHP
COPY zz-hardening.conf /etc/apache2/conf-available/
RUN a2enconf zz-hardening
RUN echo "expose_php = Off" > /usr/local/etc/php/conf.d/security.ini