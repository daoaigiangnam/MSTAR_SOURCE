FROM composer:2 AS composer
FROM php:8.3-fpm-alpine

RUN docker-php-ext-install pdo_mysql opcache \
    && addgroup -g 10001 app \
    && adduser -D -u 10001 -G app app

COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/app
COPY . .
COPY docker/php/security.ini /usr/local/etc/php/conf.d/zz-security.ini
RUN composer install --no-dev --no-interaction --prefer-dist --no-progress \
    && composer dump-autoload --no-dev --optimize \
    && chown -R app:app /var/www/app

USER app
EXPOSE 9000
CMD ["php-fpm", "-F"]