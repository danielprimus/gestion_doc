FROM composer:2.9 AS vendor

WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
      --no-dev \
      --no-scripts \
      --no-interaction \
      --prefer-dist \
      --optimize-autoloader

FROM php:8.3-fpm-alpine AS runtime

# postgresql-dev solo para compilar; luego se queda libpq.
RUN apk add --no-cache libpq \
    && apk add --no-cache --virtual .build-deps postgresql-dev \
    && docker-php-ext-install pdo_pgsql pgsql bcmath \
    && apk del .build-deps

WORKDIR /var/www/html


COPY . .
COPY --from=vendor /app/vendor ./vendor


RUN chmod +x docker-entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data
EXPOSE 9000

ENTRYPOINT ["./docker-entrypoint.sh"]
CMD ["php-fpm"]