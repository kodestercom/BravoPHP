FROM composer:2 AS composer-deps
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist

FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql pdo_sqlite
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY . /var/www/html
COPY --from=composer-deps /app/vendor /var/www/html/vendor
RUN a2enmod rewrite headers \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R u+rwX,g+rwX /var/www/html/storage

WORKDIR /var/www/html
EXPOSE 80
