FROM php:8.3-apache

# Install ekstensi PDO PostgreSQL & OPcache
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql opcache \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite headers

# Arahkan DocumentRoot Apache ke /var/www/html/public agar core/, sql/, .env terisolasi
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Konfigurasi PHP produksi (tanpa tampilkan error internal)
RUN { \
    echo 'display_errors=Off'; \
    echo 'log_errors=On'; \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=64'; \
    echo 'opcache.max_accelerated_files=4000'; \
    echo 'opcache.validate_timestamps=1'; \
} > /usr/local/etc/php/conf.d/maheer-prod.ini

WORKDIR /var/www/html
COPY core/ ./core/
COPY public/ ./public/
COPY scripts/ ./scripts/

RUN mkdir -p /var/www/html/storage/logs \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R 750 /var/www/html/storage

EXPOSE 80
