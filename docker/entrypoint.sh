#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.docker.example .env
fi

if [ -z "${APP_KEY:-}" ] && ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force --no-interaction
fi

echo "Waiting for MySQL at ${DB_HOST:-db}:${DB_PORT:-3306}..."
until mysqladmin ping -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-puskopabri}" -p"${DB_PASSWORD:-puskopabri_secret}" --silent --skip-ssl 2>/dev/null \
   || mysqladmin ping -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-puskopabri}" -p"${DB_PASSWORD:-puskopabri_secret}" --silent 2>/dev/null; do
    sleep 2
done
echo "MySQL is ready!"

php artisan storage:link --force || true
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
