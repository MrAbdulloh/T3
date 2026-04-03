FROM php:8.4-fpm

# Tizim paketlarini yangilash va kerakli kutubxonalarni o'rnatish
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libicu-dev \
    libjpeg-dev \
    libfreetype6-dev

# PHP kengaytmalarini o'rnatish
# Laravel 12 uchun bcmath, intl va pdo_mysql juda muhim
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl

# Composer'ning oxirgi versiyasini yuklab olish
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Ishchi katalogni belgilash
WORKDIR /var/www

# Laravel foydalanuvchisini yaratish (huquqlar bilan muammo bo'lmasligi uchun)
RUN useradd -G www-data -u 1000 -d /home/laravel laravel
RUN mkdir -p /home/laravel/.composer && \
    chown -R laravel:laravel /home/laravel

# Storage va Cache papkalari uchun huquqlarni to'g'irlash
RUN mkdir -p storage framework/sessions framework/views framework/cache bootstrap/cache \
    && chown -R laravel:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

USER laravel

EXPOSE 9000
CMD ["php-fpm"]
