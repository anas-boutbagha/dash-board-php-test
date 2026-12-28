# Install mysqli extension
FROM php:8.3-fpm-alpine
RUN docker-php-ext-install mysqli

FROM php:8.3-fpm
RUN docker-php-ext-install pdo_mysql mysqli

# Application working directory
WORKDIR /var/www/html

COPY ./src .

EXPOSE 9000
