
# PHP dan FrankenPHP
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_mysql \
    && printf 'upload_max_filesize=100M\npost_max_size=110M\n' > "$PHP_INI_DIR/conf.d/zz-uploads.ini"

WORKDIR /app

# Build frontend Vite
FROM node:22-alpine AS assets

WORKDIR /app

COPY package*.json .npmrc ./
ENV NPM_CONFIG_CACHE=/root/.npm
RUN env -u NPM_CONFIG_CACHE_DIR \
    -u npm_config_cache_dir \
    -u npm_config_cache-dir \
    npm ci --cache=/root/.npm

COPY . .
RUN env -u NPM_CONFIG_CACHE_DIR \
    -u npm_config_cache_dir \
    -u npm_config_cache-dir \
    npm run build

# Install dependency Laravel
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .

# Masukkan hasil build Vite
COPY --from=assets /app/public/build ./public/build

# Persiapkan Laravel
RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative

# Image produksi
FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app

COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    CACHE_STORE=array \
    SESSION_DRIVER=database \
    QUEUE_CONNECTION=sync

USER root

CMD ["sh", "-c", "chown www-data:www-data /app/storage/app/public && php artisan storage:link --force && exec su -p -s /bin/sh www-data -c 'exec frankenphp run --config /etc/frankenphp/Caddyfile'"]
