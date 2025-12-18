FROM php:8.4-fpm-alpine

# Install all system packages (ONE layer)
RUN apk add --no-cache \
    git \
    curl \
    vim \
    zip \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    libavif-dev \
    freetype-dev \
    oniguruma-dev \
    libxml2-dev \
    bash \
    zlib-dev \
    build-base \
    supervisor \
    ca-certificates \
    busybox-extras \
    ffmpeg \
    netcat-openbsd

# PHP extensions
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    --with-webp \
    --with-avif \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install pdo pdo_mysql mysqli mbstring exif pcntl bcmath zip

# PHP custom config
RUN echo "memory_limit = -1" > /usr/local/etc/php/conf.d/docker-php-custom.ini \
 && echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/docker-php-custom.ini \
 && echo "upload_max_filesize = 50M" >> /usr/local/etc/php/conf.d/docker-php-custom.ini \
 && echo "post_max_size = 100M" >> /usr/local/etc/php/conf.d/docker-php-custom.ini \
 && echo "max_input_vars = 5000" >> /usr/local/etc/php/conf.d/docker-php-custom.ini \
 && echo "max_input_time = 300" >> /usr/local/etc/php/conf.d/docker-php-custom.ini

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Supervisor
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/supervisor/*.conf /etc/supervisor/conf.d/

WORKDIR /var/www

EXPOSE 9000

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
