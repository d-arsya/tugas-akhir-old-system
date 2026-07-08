# Stage 1: Build assets
FROM node:18-alpine AS asset-builder
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN if [ -f webpack.mix.js ]; then npm run prod; else npm run build; fi

# Stage 2: Final image
FROM dunglas/frankenphp:php8.2

ENV SERVER_NAME=":80"

WORKDIR /app

# Install supervisor and other system dependencies
RUN apt-get update && apt-get install -y \
    supervisor \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions required by Laravel
RUN install-php-extensions \
    pdo_mysql \
    mbstring \
    intl \
    pcntl \
    bcmath \
    exif \
    gd \
    zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files
COPY --chown=www-data:www-data . /app

# Copy compiled assets from asset-builder stage
COPY --from=asset-builder --chown=www-data:www-data /app/public /app/public

# Copy custom configurations
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

# Ensure storage and cache directories exist and are writable
RUN mkdir -p storage bootstrap/cache && \
    chown -R www-data:www-data storage bootstrap/cache && \
    chmod -R 775 storage bootstrap/cache

# Create storage symlink
RUN php artisan storage:link || true

# Run composer install as www-data to avoid permission issues
USER www-data
RUN composer install --no-interaction --optimize-autoloader --no-dev || composer install --no-interaction

# Switch back to root so supervisord can manage processes
USER root

CMD ["supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
