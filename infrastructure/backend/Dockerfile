FROM php:8.3-cli
WORKDIR /var/www/html
COPY backend/ /var/www/html/
RUN docker-php-ext-install pdo_pgsql
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

