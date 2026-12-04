FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends git unzip libpng-dev libonig-dev libxml2-dev libzip-dev libcurl4-openssl-dev && docker-php-ext-install curl dom xml xmlwriter pdo_mysql mbstring exif pcntl bcmath gd && a2enmod rewrite && rm -rf /var/lib/apt/lists/*
RUN if ! getent group 1000 >/dev/null; then groupadd --gid 1000 render-secrets; fi && usermod --append --groups 1000 www-data
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 80
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && exec apache2-foreground"]
