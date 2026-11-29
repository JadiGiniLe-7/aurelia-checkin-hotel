FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libcurl4-openssl-dev \
        libonig-dev \
        libxml2-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" curl mbstring opcache pdo_mysql xml zip \
    && rm -rf /var/lib/apt/lists/*

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN a2enmod rewrite \
    && sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && printf '%s\n' \
        '<Directory /var/www/html/public>' \
        '    AllowOverride All' \
        '    Require all granted' \
        '</Directory>' \
        > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

WORKDIR /var/www/html

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-progress \
    --no-scripts

COPY . .

RUN composer dump-autoload --no-dev --optimize --no-interaction --no-scripts \
    && php artisan package:discover --ansi \
    && mkdir -p \
        /tmp/laravel-storage/app/private \
        /tmp/laravel-storage/app/public \
        /tmp/laravel-storage/framework/cache/data \
        /tmp/laravel-storage/framework/sessions \
        /tmp/laravel-storage/framework/views \
        /tmp/laravel-storage/logs \
        bootstrap/cache \
    && rm -rf storage \
    && ln -s /tmp/laravel-storage storage \
    && chown -R www-data:www-data /tmp/laravel-storage bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]
