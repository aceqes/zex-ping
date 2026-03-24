#!/bin/sh
set -e

composer install --no-interaction --prefer-dist --optimize-autoloader

chown -R www-data:www-data storage bootstrap/cache

echo "Waiting for MySQL..."
until php -r "new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: 3306), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" 2>/dev/null; do
    sleep 1
done
echo "MySQL is ready."

php artisan migrate --force

exec supervisord -c /etc/supervisord.conf
