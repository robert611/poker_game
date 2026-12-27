FROM php:8.5.13-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    libxml2-dev \
    libpq-dev \
    && docker-php-ext-install \
        intl \
        zip \
        pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

RUN pecl install xdebug && docker-php-ext-enable xdebug

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini
COPY docker/php.ini /usr/local/etc/php/conf.d/99-custom.ini

WORKDIR /app
