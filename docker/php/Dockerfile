FROM php:8.2-fpm-alpine

# The portal needs MySQL access and nothing else. mbstring and sessions ship with the base image.
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql opcache

COPY php.ini /usr/local/etc/php/conf.d/portal.ini

WORKDIR /var/www/html
USER www-data

EXPOSE 9000
CMD ["php-fpm", "-F"]
