# syntax=docker/dockerfile:1

# ---------- Composer dependencies (PHPMailer) ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

# ---------- Runtime ----------
FROM php:8.2-apache

# PHP extensions used by the application:
#   mysqli (database), gd (profile photo processing), zip (CBT bulk upload)
RUN apt-get update \
 && apt-get install -y --no-install-recommends libpng-dev libjpeg62-turbo-dev libwebp-dev libfreetype6-dev libzip-dev \
 && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
 && docker-php-ext-install -j"$(nproc)" mysqli gd zip \
 && a2enmod rewrite headers \
 && apt-get purge -y --auto-remove \
 && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/zz-associa8.ini
COPY docker/apache.conf /etc/apache2/conf-available/associa8.conf
RUN a2enconf associa8

# The application expects to live under /associa8/ (RewriteBase, absolute asset URLs).
WORKDIR /var/www/html/associa8
COPY --chown=www-data:www-data . .
COPY --from=vendor --chown=www-data:www-data /app/vendor ./vendor

# Configuration in a container comes from environment variables only.
# inc/db.php and inc/mail-config.php are git-ignored; provide the env-driven templates when absent.
RUN [ -f inc/db.php ] || cp inc/db.php.example inc/db.php; \
    [ -f inc/mail-config.php ] || cp inc/mail-config.php.example inc/mail-config.php; \
    rm -f inc/db.local.php; \
    mkdir -p admin/uploads/documents admin/uploads/cbt-questions admin/member/uploads/profile-photos; \
    chown -R www-data:www-data admin/uploads admin/member/uploads

EXPOSE 80
