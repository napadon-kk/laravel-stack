FROM php:8.4-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    git \
    zip \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    icu-dev \
    linux-headers

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    gd \
    intl \
    pdo_mysql \
    zip \
    bcmath \
    opcache \
    pcntl \
    exif

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configure Nginx
COPY .docker/web/nginx.conf /etc/nginx/http.d/default.conf

# Configure PHP
COPY .docker/web/php.ini /usr/local/etc/php/conf.d/custom.ini

# Configure Supervisor
COPY .docker/web/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Setup working directory
WORKDIR /var/www/html

COPY laravel-source/draft .

# Create a non-root user if needed, but for simplicity we'll stick to root/www-data handling
# Adjust permissions
RUN chown -R www-data:www-data /var/www/html

# Expose ports
EXPOSE 80

# Start Supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
