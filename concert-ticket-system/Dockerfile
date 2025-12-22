# Stage 1: Build assets
FROM node:20-alpine AS node-builder

WORKDIR /app

COPY concert-ticket-system/package*.json ./
RUN npm ci

COPY concert-ticket-system/ .
RUN npm run build

# Stage 2: PHP/Laravel
FROM php:8.2-fpm-alpine AS php-base

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    libxml2-dev \
    zip \
    unzip \
    nginx \
    supervisor

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy application files
COPY concert-ticket-system/ .

# Copy built assets from node builder
COPY --from=node-builder /app/public/build ./public/build

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Copy configuration files
COPY concert-ticket-system/docker/nginx.conf /etc/nginx/http.d/default.conf
COPY concert-ticket-system/docker/supervisord.conf /etc/supervisord.conf
COPY concert-ticket-system/docker/php.ini /usr/local/etc/php/conf.d/custom.ini

# Create required directories
RUN mkdir -p /var/log/supervisor \
    && mkdir -p /run/nginx

# Expose port
EXPOSE 80

# Start script
COPY concert-ticket-system/docker/start.sh /start.sh
RUN chmod +x /start.sh

CMD ["/start.sh"]
