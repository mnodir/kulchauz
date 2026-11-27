#!/bin/sh
set -e

cd /var/www/html

# Ensure .env exists for artisan commands if env vars are only injected at runtime
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate APP_KEY if not provided via Railway Variables
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Ensure SQLite database exists when using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
fi

# Link public storage & run migrations
php artisan storage:link || true
php artisan migrate --force || true
php artisan config:clear || true
php artisan view:clear || true

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
