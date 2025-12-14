ARG PHP_VERSION=8.3

# Composer (prod) vendor
FROM composer:2.7 AS vendor-prod
WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --no-dev --prefer-dist --no-progress --no-scripts --optimize-autoloader

# Composer (dev) vendor for tests
FROM composer:2 AS vendor-dev
WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --prefer-dist --no-progress --no-scripts

# -------------------------
# Test stage (runs phpunit)
# -------------------------
FROM php:${PHP_VERSION}-cli-bookworm AS test
WORKDIR /var/www/html
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       git unzip libzip-dev zlib1g-dev libonig-dev libsqlite3-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_sqlite mbstring bcmath zip \
    && rm -rf /var/lib/apt/lists/*

# Copy app source and dev vendor
COPY . ./
COPY --from=vendor-dev /app/vendor ./vendor

# Set testing env via phpunit.xml; ensure an app key exists
ENV APP_ENV=testing \
    APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=

# Run tests (sqlite memory per phpunit.xml)
RUN php artisan config:clear --ansi \
 && php artisan test --ansi

# -------------------------
# Deploy stage (final image)
# -------------------------
FROM php:${PHP_VERSION}-fpm-bookworm AS deploy
WORKDIR /var/www/html

# System deps and PHP extensions
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       git unzip libzip-dev zlib1g-dev libonig-dev $PHPIZE_DEPS \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring bcmath zip opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false $PHPIZE_DEPS \
    && rm -rf /var/lib/apt/lists/*

# Copy application source
COPY . ./

# Copy production dependencies
COPY --from=vendor-prod /app/vendor ./vendor

# Opcache tuning
RUN { \
      echo "opcache.enable=1"; \
      echo "opcache.enable_cli=0"; \
      echo "opcache.jit_buffer_size=0"; \
      echo "opcache.memory_consumption=128"; \
      echo "opcache.max_accelerated_files=20000"; \
      echo "opcache.validate_timestamps=0"; \
    } > /usr/local/etc/php/conf.d/opcache.ini

# Ensure no stale cached manifests/config from local dev
RUN rm -f bootstrap/cache/packages.php bootstrap/cache/services.php || true

# Ensure storage is writable
RUN chown -R www-data:www-data storage bootstrap/cache \
    && find storage -type d -exec chmod 775 {} \; \
    && find storage -type f -exec chmod 664 {} \; \
    && chmod -R 775 bootstrap/cache

EXPOSE 9000
COPY docker/app-entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
