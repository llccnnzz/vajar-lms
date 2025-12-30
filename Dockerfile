# ============================================
# VAJAR LMS - Production Dockerfile
# Multi-stage build - Optimized for size & performance
# Image Size: ~280MB | OPcache + JIT enabled
# ============================================

# ============================================
# Stage 1: Build Frontend Assets
# ============================================
FROM node:18-alpine AS assets

WORKDIR /app

# Copy package files
COPY package.json webpack.mix.js ./

# Install dependencies
RUN npm install --production=false --prefer-offline --no-audit --legacy-peer-deps

# Copy source files needed for compilation
COPY resources/ resources/
COPY public/ public/

# Build production assets & cleanup
RUN npm run production && rm -rf node_modules

# ============================================
# Stage 2: Install PHP Dependencies
# ============================================
FROM composer:2 AS vendor

WORKDIR /app

ARG PERSONAL_GITHUB_TOKEN
RUN if [ -n "$PERSONAL_GITHUB_TOKEN" ]; then \
        composer config -g github-oauth.github.com $PERSONAL_GITHUB_TOKEN; \
    fi

# Copy composer files (layer cache optimization)
COPY composer.json composer.lock ./

# Install dependencies (production only, no scripts)
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --ignore-platform-reqs \
    --no-interaction

# Copy application code for autoloader
COPY app ./app
COPY bootstrap ./bootstrap
COPY config ./config
COPY database ./database
COPY routes ./routes
COPY artisan ./artisan

# Generate classmap authoritative autoloader (fastest)
RUN composer dump-autoload \
    --optimize \
    --classmap-authoritative \
    --no-dev \
    --no-scripts

# ============================================
# Stage 3: Production Runtime
# ============================================
FROM php:8.0-fpm-alpine

WORKDIR /var/www/html

# Update package index and install runtime dependencies
RUN apk update && apk add --no-cache \
    nginx \
    supervisor \
    dcron \
    mysql-client \
    freetype \
    libjpeg-turbo \
    libpng \
    libzip \
    oniguruma \
    icu-libs \
    libxml2 \
    imagemagick \
    libgomp \
    curl \
    bash \
    tzdata

# Install build dependencies and PHP extensions
RUN apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    libxml2-dev \
    imagemagick-dev

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        xml \
        soap \
        opcache

# Install imagick via PECL
RUN pecl install imagick redis \
    && docker-php-ext-enable imagick redis

# Cleanup build dependencies and temp files
RUN apk del .build-deps \
    && rm -rf /tmp/* /var/cache/apk/* /usr/src/* /tmp/pear

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set timezone to Jakarta
RUN ln -sf /usr/share/zoneinfo/Asia/Jakarta /etc/localtime \
    && echo "Asia/Jakarta" > /etc/timezone

# Create directory structure with proper permissions
RUN mkdir -p \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/testing \
    /var/www/html/storage/logs \
    /var/www/html/storage/app/public \
    /var/www/html/bootstrap/cache \
    /var/www/html/public/storage \
    /tmp/opcache \
    && chown -R www-data:www-data \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache \
        /tmp/opcache \
    && chmod -R 2775 \
        /var/www/html/storage \
        /var/www/html/bootstrap/cache

# Copy application code first
COPY --chown=www-data:www-data app ./app
COPY --chown=www-data:www-data bootstrap ./bootstrap
COPY --chown=www-data:www-data config ./config
COPY --chown=www-data:www-data database ./database
COPY --chown=www-data:www-data public ./public
COPY --chown=www-data:www-data resources ./resources
COPY --chown=www-data:www-data routes ./routes
COPY --chown=www-data:www-data storage ./storage
COPY --chown=www-data:www-data artisan server.php composer.json ./
COPY --chown=www-data:www-data .env.example ./.env.example

# Copy vendor from composer stage (overwrites empty vendor)
COPY --from=vendor --chown=www-data:www-data /app/vendor ./vendor

# Copy compiled assets from assets stage (overwrites source assets)
COPY --from=assets --chown=www-data:www-data /app/public/css ./public/css
COPY --from=assets --chown=www-data:www-data /app/public/js ./public/js
COPY --from=assets --chown=www-data:www-data /app/public/mix-manifest.json ./public/mix-manifest.json

# Copy Docker configuration files (HIGH PERFORMANCE)
COPY docker/php/upload.ini /usr/local/etc/php/conf.d/upload.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/php/php-fpm-pool-highperf.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/php-fpm/zz-custom.conf /usr/local/etc/php-fpm.d/zz-custom.conf
COPY docker/nginx/nginx-highperf.conf /etc/nginx/nginx.conf
COPY docker/nginx/default-highperf.conf /etc/nginx/http.d/default.conf
COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/cron/crontab /etc/crontabs/root

# Create supervisor log directory
RUN mkdir -p /var/log/supervisor

# Set proper permissions (CRITICAL for Laravel)
RUN chmod 0644 /etc/crontabs/root \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && find /var/www/html/storage -type d -exec chmod 2775 {} \; \
    && find /var/www/html/storage -type f -exec chmod 664 {} \; \
    && find /var/www/html/bootstrap/cache -type d -exec chmod 2775 {} \; \
    # Fix public/assets/images permissions for logo upload
    && mkdir -p /var/www/html/public/assets/images \
    && chown -R www-data:www-data /var/www/html/public/assets/images \
    && chmod -R 755 /var/www/html/public/assets/images

# Copy entrypoint script
COPY docker/scripts/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Create health check endpoint
RUN echo '<?php http_response_code(200); echo "healthy\n";' > /var/www/html/public/health.php

# Health check (optimized for production)
HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 \
    CMD curl -sf http://localhost/health || exit 1

# Expose ports
EXPOSE 80 9000

# Volume declaration for persistent data
VOLUME ["/var/www/html/storage", "/var/www/html/public/storages", "/var/www/html/public/quiz-answers"]

# Set entrypoint and command
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]

# Build metadata
LABEL maintainer="Dseva Digital Solution"
LABEL version="2.0.0"
LABEL description="Vajar LMS - Optimized Multi-Stage Production Build"
LABEL org.opencontainers.image.source="https://github.com/bariqid/vajar-lms"
