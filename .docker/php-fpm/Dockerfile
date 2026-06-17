FROM php:8.5-fpm-alpine AS php-fpm

WORKDIR /app

RUN apk add php85-pgsql

RUN php -r "readfile('http://getcomposer.org/installer');" | php -- --install-dir=/usr/bin/ --filename=composer
RUN alias composer='php /usr/bin/composer'

COPY composer.json .

RUN composer install
RUN composer dump-autoload

COPY ./.docker/php-fpm/php-ini-overrides.ini /usr/local/etc/php/conf.d/99-overrides.ini

EXPOSE 9000

CMD ["php-fpm"]
