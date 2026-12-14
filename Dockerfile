FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libcurl4-openssl-dev libonig-dev \
    && docker-php-ext-install -j"$(nproc)" curl mbstring \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html
COPY docker-entrypoint.sh /usr/local/bin/binti-entrypoint
RUN chmod +x /usr/local/bin/binti-entrypoint \
    && chown -R www-data:www-data /var/www/html

ENV PORT=3000
EXPOSE 3000

ENTRYPOINT ["/usr/local/bin/binti-entrypoint"]
