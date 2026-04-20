#!/usr/bin/env bash
set -e

cd /var/www/html

if [ ! -f .env ]; then
  cp .env.example .env
fi

if [ -z "$(grep '^APP_KEY=' .env | cut -d= -f2)" ]; then
  php artisan key:generate --force
fi

composer install --no-interaction --prefer-dist

if [ ! -e public/storage ]; then
  php artisan storage:link
fi

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
