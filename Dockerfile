FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libsqlite3-dev libzip-dev \
    && docker-php-ext-install pdo_sqlite zip \
    && php -r 'exit(extension_loaded("fileinfo") && extension_loaded("mbstring") ? 0 : 1);' \
    && rm -rf /var/lib/apt/lists/*

COPY docker/lumen.conf /etc/apache2/sites-available/000-default.conf
COPY docker/uploads.ini /usr/local/etc/php/conf.d/lumen-uploads.ini
COPY docker/start.sh /usr/local/bin/lumen-start
RUN sed -i 's/\r$//' /usr/local/bin/lumen-start && chmod +x /usr/local/bin/lumen-start
WORKDIR /var/www/html
COPY app/ app/
COPY public/ public/

CMD ["lumen-start"]
