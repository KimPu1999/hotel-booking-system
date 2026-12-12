FROM composer:2.8.8 AS vendor
WORKDIR /src
COPY backend/composer.json backend/composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader

FROM php:8.3.15-fpm-bookworm
WORKDIR /var/www/html
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq5 libicu72 libzip4 \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql intl opcache
COPY --from=vendor /src/vendor ./vendor
COPY backend/ ./
RUN mkdir -p storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache
COPY infrastructure/docker/php-production.ini /usr/local/etc/php/conf.d/zz-luxora-production.ini
USER www-data
EXPOSE 9000
CMD ["php-fpm", "-F"]
