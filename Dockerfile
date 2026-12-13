FROM php:8.4-apache

# Instal dependensi sistem
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libsqlite3-dev \
    libicu-dev \
    libonig-dev \
    && docker-php-ext-install \
    pdo_sqlite \
    mbstring \
    bcmath \
    zip \
    intl \
    opcache \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Atur document root Apache ke folder public Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Izinkan Apache mengakses symbolic link Laravel
RUN printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    Options FollowSymLinks' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/laravel-public.conf \
    && a2enconf laravel-public

# Instal Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin seluruh proyek
COPY . .

# Buat symbolic link storage khusus lingkungan Docker
RUN rm -f public/storage \
    && ln -s /var/www/html/storage/app/public public/storage

# Instal dependensi Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Atur izin folder Laravel
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]