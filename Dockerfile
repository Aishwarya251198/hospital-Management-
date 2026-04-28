FROM php:7.4-cli

WORKDIR /app

COPY . .

RUN apt-get update && apt-get install -y \
    unzip git curl libzip-dev zip \
    && docker-php-ext-install zip pdo pdo_mysql

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN composer install

# 👇 IMPORTANT LINE
WORKDIR /app/public

CMD ["php", "-S", "0.0.0.0:10000", "server.php"]