FROM php:8.1-cli

RUN apt-get update && apt-get install -y \
    git unzip curl libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer config --global policy.advisories.block false \
    && composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8080

CMD sh -c "php artisan config:clear && php artisan migrate --force && (php artisan tinker --execute='exit(\App\Models\User::count() > 0 ? 0 : 1);' || php artisan db:seed --force) && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"
