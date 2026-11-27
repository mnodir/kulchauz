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

# Copy bundled product/category/QR media and default site settings if missing
mkdir -p storage/app/public
if [ -d database/seeders/media ]; then
    cp -rn database/seeders/media/* storage/app/public/ 2>/dev/null || cp -r database/seeders/media/* storage/app/public/
fi
if [ -f database/seeders/site_settings.json ] && [ ! -f storage/app/site_settings.json ]; then
    cp database/seeders/site_settings.json storage/app/site_settings.json
fi

# Link public storage, run migrations & seed initial catalog/staff
php artisan storage:link || true
php artisan migrate --force || true
php artisan db:seed --class=KulchaDemoSeeder --force || true
php artisan config:clear || true
php artisan view:clear || true

# Always listen on port 8000 to match Railway's configured target port
echo "Starting Kulcha Laravel server on 0.0.0.0:8000..."
exec php artisan serve --host=0.0.0.0 --port=8000
