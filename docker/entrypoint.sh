#!/bin/sh
set -e

cd /var/www

if [ ! -d vendor ]; then
    echo "==> Installing composer dependencies..."
    composer install --no-interaction --prefer-dist
fi

if [ ! -f .env ]; then
    cp .env.example .env
fi

if grep -q '^APP_KEY=$' .env; then
    echo "==> Generating application key..."
    php artisan key:generate
fi

chown -R www-data:www-data storage bootstrap/cache
find storage bootstrap/cache -type d -exec chmod 775 {} +

echo "==> Starting Apache..."
exec apache2-foreground
