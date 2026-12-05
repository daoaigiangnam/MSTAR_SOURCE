FROM composer:2 AS composer
FROM php:8.3-fpm-alpine

RUN docker-php-ext-install pdo_mysql opcache \
    && addgroup -g 10001 app \
    && adduser -D -u 10001 -G app app

COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/app
COPY composer.json ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress || true
COPY . .
RUN composer dump-autoload --no-dev --optimize
RUN chown -R app:app /var/www/app

USER app
EXPOSE 9000
CMD ["php-fpm", "-F"]