FROM docker.io/library/composer:2@sha256:e9b7acaf51666397cca0df2e570b7e1bf01a3bb8154737244025b6e215baaa0e AS composer

FROM docker.io/dunglas/frankenphp:php8.4-alpine@sha256:c6dc5464075c8a1bb16d73c33be338990962709586514ac2232a991e585386f6 AS base

FROM base AS vendor
WORKDIR /app
COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-scripts --no-autoloader
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-interaction

FROM docker.io/library/node:26-alpine@sha256:5f34ae846dc28d3666d2929d94301a3cf79ca946c36f467525ee869dfb171e33 AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY . .
# Tailwind reads the pagination views from the framework package.
COPY --from=vendor /app/vendor vendor
RUN npm run build

FROM base
WORKDIR /app
RUN apk upgrade --no-cache \
    && setcap -r /usr/local/bin/frankenphp \
    && addgroup -S -g 10001 app \
    && adduser -S -D -H -u 10001 -G app app \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY deploy/php-production.ini.example /usr/local/etc/php/conf.d/99-dear-coffee.ini
COPY deploy/Caddyfile /etc/frankenphp/Caddyfile
COPY --from=vendor /app /app
COPY --from=assets /app/public/build /app/public/build
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache /var/lib/dear-coffee \
    && chown -R app:app storage bootstrap/cache /var/lib/dear-coffee /config /data
# TRUSTED_PROXIES: the port is only published on the host loopback, behind its reverse proxy.
ENV APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/lib/dear-coffee/database.sqlite \
    LOG_CHANNEL=stderr \
    TRUSTED_PROXIES=*
USER 10001:10001
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 CMD curl -fsS -o /dev/null http://127.0.0.1:8080/up || exit 1
ENTRYPOINT ["sh", "/app/deploy/entrypoint.sh"]
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]
