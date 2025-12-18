FROM php:8.3-fpm

ARG TZ=Asia/Ho_Chi_Minh
ENV TZ=${TZ}

RUN apt-get update && apt-get install -y \
    git curl zip unzip \
    libpng-dev libonig-dev libxml2-dev libzip-dev \
    mariadb-client \
 && docker-php-ext-install \
    pdo_mysql mbstring zip bcmath gd \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# PHP config
COPY docker/8.3/php.ini /usr/local/etc/php/conf.d/custom.ini

# PHP-FPM config 
COPY docker/8.3/www.conf /usr/local/etc/php-fpm.d/www.conf

EXPOSE 9000

CMD ["php-fpm"]
