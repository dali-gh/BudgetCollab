FROM php:8.3-fpm

# dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev zip unzip git curl

# PHP extensions
RUN docker-php-ext-install pdo pdo_pgsql

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www