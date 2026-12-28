# syntax=docker/dockerfile:1

FROM php:8.4-fpm-alpine AS base

RUN apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev \
        libpq-dev \
    && docker-php-ext-install -j"$(nproc)" intl pdo_pgsql opcache \
    && apk add --no-cache icu-libs libpq \
    && apk del .build-deps

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini

FROM base AS builder

RUN apk add --no-cache git unzip
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock symfony.lock ./
RUN composer install \
        --no-dev \
        --prefer-dist \
        --no-interaction \
        --no-progress \
        --no-scripts \
        --no-autoloader

COPY . .
COPY .env.example .env

RUN composer dump-autoload --no-dev --classmap-authoritative --optimize \
    && APP_ENV=prod APP_DEBUG=0 APP_SECRET=build-only \
        php bin/console cache:warmup --no-debug \
    && APP_ENV=prod APP_DEBUG=0 APP_SECRET=build-only \
        php bin/console asset-map:compile

FROM base AS runtime

ENV APP_ENV=prod \
    APP_DEBUG=0

RUN apk add --no-cache nginx supervisor \
    && addgroup -g 10001 -S app \
    && adduser -u 10001 -S -G app -h /app app

COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

COPY --from=builder --chown=10001:10001 /app /app

RUN mkdir -p \
        /app/var/share \
        /app/var/cache \
        /app/var/log \
        /tmp/nginx \
        /tmp/php \
    && chown -R 10001:10001 /app/var /tmp/nginx /tmp/php

USER 10001
WORKDIR /app
EXPOSE 8080
VOLUME ["/app/var/share"]

HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 \
    CMD wget -qO- http://127.0.0.1:8080/healthz >/dev/null || exit 1

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
