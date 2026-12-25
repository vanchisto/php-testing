ARG PHP_VERSION=8.4
ARG COMPOSER_VERSION=2.11
ARG PHP_EXT_INSTALLER_VERSION=2.13

FROM mlocati/php-extension-installer:$PHP_EXT_INSTALLER_VERSION AS php-extension-installer
FROM composer:$COMPOSER_VERSION AS composer
FROM php:$PHP_VERSION-cli

COPY --from=php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer /usr/bin/composer /usr/local/bin/

RUN apt-get update && apt-get install -y git

RUN install-php-extensions xdebug zip

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

RUN echo 'xdebug.mode = coverage' >> "$PHP_INI_DIR/conf.d/docker-php.ini"

WORKDIR /usr/src/myapp

COPY composer.json composer.lock ./
ENV COMPOSER_ROOT_VERSION=dev-develop
RUN composer install --optimize-autoloader --no-interaction --no-scripts

COPY . .

CMD ["composer", "test"]
