FROM php:7.4-cli

WORKDIR /app

COPY . .

RUN apt-get update && apt-get install -y \
    unzip git curl libzip-dev zip \
    && docker-php-ext-install zip pdo pdo_mysql

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN composer install

# Laravel needs storage permission
RUN chmod -R 777 storage bootstrap/cache

# 👇 VERY IMPORTANT
CMD php artisan serve --host=0.0.0.0 --port=10000