ARG PHP_VERSION=8.3
ARG NGINX_VERSION=1.27.3

FROM php:${PHP_VERSION}-fpm-alpine AS sae_php

LABEL org.opencontainers.image.authors="Noa RE noa.re@etudiant.univ-reims.fr, \
Nathan GROSS nathan@gross@etudiant.univ-reims.fr, \
Antoine MATHIEU antoine.mathieu@etudiant.univ-reims.fr, \
Mathis JEUDI mathis.jeudi@etudiant.univ-reims.fr, \
Raphael VERY raphael.very@etudiant.univ-reims.fr"
LABEL org.opencontainers.image.title="Serveur PHP - SAE 4.01 Sacrée Tech"

RUN apk add --no-cache acl fcgi file gettext icu-dev zip libzip-dev \
    && docker-php-ext-configure zip \
    && docker-php-ext-install pdo pdo_mysql intl zip opcache

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN ln -s $PHP_INI_DIR/php.ini-development $PHP_INI_DIR/php.ini
COPY docker/php/conf.d/config.ini $PHP_INI_DIR/conf.d/config.ini

WORKDIR /var/www/html

COPY docker/php/docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]

FROM nginx:${NGINX_VERSION}-alpine AS sae_nginx

LABEL org.opencontainers.image.authors="Noa RE noa.re@etudiant.univ-reims.fr, \
Nathan GROSS nathan@gross@etudiant.univ-reims.fr, \
Antoine MATHIEU antoine.mathieu@etudiant.univ-reims.fr, \
Mathis JEUDI mathis.jeudi@etudiant.univ-reims.fr, \
Raphael VERY raphael.very@etudiant.univ-reims.fr"
LABEL org.opencontainers.image.title="Serveur PHP - SAE 4.01 Sacrée Tech"

COPY docker/nginx/conf.d/default.conf /etc/nginx/conf.d/default.conf

WORKDIR /var/www/html/public
