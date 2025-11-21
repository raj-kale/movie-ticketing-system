# ----------------------------
# STAGE 1 — Build composer deps
# ----------------------------
FROM composer:2 AS build

WORKDIR /app

# Copy entire Laravel project first
COPY . .

# Install dependencies
RUN composer install --no-dev --prefer-dist --no-progress --no-interaction

# ----------------------------
# STAGE 2 — PHP-FPM App runtime
# ----------------------------
FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    zip unzip curl nano libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring xml gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY --from=build /app /var/www/html

RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]

