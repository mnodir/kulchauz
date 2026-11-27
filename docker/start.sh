#!/bin/sh
set -e

cd /var/www/html

# Ensure .env exists for artisan commands
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Switch to fast file-based sessions/cache and production defaults in container
sed -i 's/^APP_NAME=.*/APP_NAME=Kulcha/' .env || true
sed -i 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' .env || true
sed -i 's/^CACHE_STORE=.*/CACHE_STORE=file/' .env || true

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

# Always listen on port 8000 to match Railway's configured target port
export PHP_CLI_SERVER_WORKERS=4
echo "Starting Kulcha Laravel server on 0.0.0.0:8000..."
exec php artisan serve --host=0.0.0.0 --port=8000
