FROM php:8.2-fpm

RUN apt-get update && \
    apt-get install -y zip unzip git curl libpng-dev libonig-dev libxml2-dev libzip-dev libmariadb-dev && \
    docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip && \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Clean up unnecessary files to reduce the image size
RUN apt-get clean && rm -rf /var/lib/apt/lists/*
