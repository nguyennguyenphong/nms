
FROM php:8.4-fpm-alpine

ARG APK_CACHE_BUST=0

WORKDIR /var/www

RUN set -eux; \
    echo "APK cache bust: ${APK_CACHE_BUST}"; \
    apk update; \
    apk add --no-cache \
        ffmpeg \
        freetype \
        libjpeg-turbo \
        libpng \
        libzip \
        oniguruma \
        postgresql-libs; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libzip-dev \
        postgresql-dev; \
    apk upgrade --no-cache; \
    apk add --no-cache --upgrade \
        openssl \
        libcrypto3 \
        libssl3; \
    apk info -v openssl libcrypto3 libssl3; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" exif gd pcntl pdo_pgsql zip; \
    apk del .build-deps; \
    rm -rf /var/cache/apk/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

COPY . .

COPY --from=asset-builder /app/public/build /var/www/public/build

COPY docker/php/uploads.ini /usr/local/etc/php/conf.d/uploads.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN php artisan package:discover --ansi \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

ENTRYPOINT ["entrypoint.sh"]

EXPOSE 9000

CMD ["php-fpm"]
