FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    libpq-dev \
    libonig-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring

WORKDIR /var/www/html

COPY custom.ini /usr/local/etc/php/conf.d/custom.ini

COPY . .

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]