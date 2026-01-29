FROM php:8.2-fpm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpq-dev \
        libicu-dev \
        libzip-dev \
        libpng-dev \
    && docker-php-ext-install -j$(nproc) pdo pdo_pgsql intl zip gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/backend

COPY backend/composer.json /var/www/backend/composer.json

RUN composer install --no-interaction --no-progress --prefer-dist

COPY backend /var/www/backend

RUN composer dump-autoload --no-interaction

# Ensure writable directories exist for Yii (runtime + uploads)
RUN mkdir -p /var/www/backend/runtime /var/www/backend/storage/image \
    && chown -R www-data:www-data /var/www/backend/runtime /var/www/backend/storage

CMD ["php-fpm"]
