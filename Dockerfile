# syntax=docker/dockerfile:1

FROM serversideup/php:8.3-cli AS vendor
WORKDIR /var/www/html
ARG WITHOUT_ACF=
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN if [ -n "$WITHOUT_ACF" ]; then \
      composer config --unset repositories.acf \
      && composer remove wpengine/advanced-custom-fields-pro --no-install --no-interaction; \
    fi
RUN --mount=type=secret,id=composer_auth,env=COMPOSER_AUTH,uid=33 \
    composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress
COPY --chown=www-data:www-data . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative

FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund --ignore-scripts
COPY web/app/themes/libertes-associatives web/app/themes/libertes-associatives
RUN npm run build:css

FROM serversideup/php:8.3-fpm-nginx
USER root
RUN install-php-extensions mysqli gd exif intl
USER www-data
ENV NGINX_WEBROOT=/var/www/html/web \
    PHP_OPCACHE_ENABLE=1 \
    PHP_UPLOAD_MAX_FILE_SIZE=64M \
    PHP_POST_MAX_SIZE=64M
COPY --chown=www-data:www-data --from=vendor /var/www/html /var/www/html
COPY --chown=www-data:www-data --from=assets /app/web/app/themes/libertes-associatives/assets/css/theme.css /var/www/html/web/app/themes/libertes-associatives/assets/css/theme.css
VOLUME ["/var/www/html/web/app/uploads"]
