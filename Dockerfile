# -------- Stage 1: Builder --------
FROM php:8.3-fpm AS builder
WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git curl unzip zip libpng-dev libxml2-dev libzip-dev \
 && rm -rf /var/lib/apt/lists/*

# ext yang dibutuhkan Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install deps (prod)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-progress --prefer-dist

# Copy source & autoload
COPY . .
RUN composer dump-autoload --optimize

# Permission
RUN chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

# -------- Stage 2: Runtime --------
FROM php:8.3-fpm
WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    libpng-dev libxml2-dev libzip-dev \
 && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
 && docker-php-ext-enable opcache

COPY --from=builder --chown=www-data:www-data /var/www/html /var/www/html
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

EXPOSE 9000
USER www-data
CMD ["php-fpm"]
