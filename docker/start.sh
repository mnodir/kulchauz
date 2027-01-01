#!/bin/sh
set -e

cd /var/www/html

# Ensure .env exists for artisan commands
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Production upload limits (hero video/rasm 80 MB gacha)
mkdir -p /usr/local/etc/php/conf.d
printf '%s\n' 'upload_max_filesize=80M' 'post_max_size=90M' 'memory_limit=256M' > /usr/local/etc/php/conf.d/kulcha-uploads.ini

# Production settings inside container
sed -i 's/^APP_NAME=.*/APP_NAME=Kulcha/' .env || true
sed -i 's/^APP_ENV=.*/APP_ENV=production/' .env || true
sed -i 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env || true
sed -i 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' .env || true
sed -i 's/^SESSION_LIFETIME=.*/SESSION_LIFETIME=43200/' .env || true
sed -i 's/^CACHE_STORE=.*/CACHE_STORE=file/' .env || true
if [ -n "$RAILWAY_PUBLIC_DOMAIN" ]; then
    sed -i "s|^APP_URL=.*|APP_URL=https://${RAILWAY_PUBLIC_DOMAIN}|" .env || true
fi

# Railway volume ulangan bo'lsa, baza, kalit, sessiyalar va yuklangan fayllar deploydan keyin ham saqlanadi.
VOLUME="${RAILWAY_VOLUME_MOUNT_PATH:-}"
SQLITE_PATH="database/database.sqlite"
if [ -n "$VOLUME" ] && [ -d "$VOLUME" ]; then
    mkdir -p "$VOLUME/database" "$VOLUME/app" "$VOLUME/sessions"
    SQLITE_PATH="$VOLUME/database/database.sqlite"
    export DB_DATABASE="$SQLITE_PATH"

    if [ -z "$APP_KEY" ]; then
        if [ ! -s "$VOLUME/app_key" ]; then
            php artisan key:generate --show > "$VOLUME/app_key"
            chmod 600 "$VOLUME/app_key"
        fi
        APP_KEY="$(cat "$VOLUME/app_key")"
        export APP_KEY
    fi

    if [ ! -L storage/app ]; then
        cp -rn storage/app/. "$VOLUME/app/" 2>/dev/null || true
        rm -rf storage/app
        ln -s "$VOLUME/app" storage/app
    fi
    if [ ! -L storage/framework/sessions ]; then
        rm -rf storage/framework/sessions
        ln -s "$VOLUME/sessions" storage/framework/sessions
    fi
fi

# Generate APP_KEY if not provided via Railway Variables
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Ensure SQLite database exists & enable WAL mode for high concurrency
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch "$SQLITE_PATH"
    sqlite3 "$SQLITE_PATH" "PRAGMA journal_mode=WAL; PRAGMA synchronous=NORMAL; PRAGMA busy_timeout=15000;" || true
fi

# Copy bundled product/category/QR media and default site settings if missing
mkdir -p storage/app/public
if [ -d database/seeders/media ]; then
    cp -rn database/seeders/media/* storage/app/public/ 2>/dev/null || cp -r database/seeders/media/* storage/app/public/
fi
if [ -f database/seeders/site_settings.json ] && [ ! -f storage/app/site_settings.json ]; then
    cp database/seeders/site_settings.json storage/app/site_settings.json
fi

# Railway Variables berilgan bo'lsa, deploydan keyin ham Telegram sozlamasi saqlanadi.
if [ -n "$TELEGRAM_BOT_TOKEN" ] && [ ! -f storage/app/telegram_settings.json ]; then
    php -r '$chat = getenv("TELEGRAM_CHAT_ID") ?: "7197398807"; file_put_contents("storage/app/telegram_settings.json", json_encode(["enabled" => true, "bot_token" => getenv("TELEGRAM_BOT_TOKEN"), "chat_id" => $chat, "bot_username" => getenv("TELEGRAM_BOT_USERNAME") ?: "kulchauz_bot"], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));'
fi

# Link public storage, run migrations & seed initial catalog/staff
php artisan storage:link || true
php artisan migrate --force || true
php artisan config:clear || true
php artisan db:seed --class=KulchaDemoSeeder --force || true

# Cache config & Blade views for maximum speed
php artisan config:cache || true
php artisan view:cache || true

# Ensure Apache (www-data) owns all writable directories and database
chown -R www-data:www-data storage bootstrap/cache database public/storage 2>/dev/null || true
chmod -R 775 storage bootstrap/cache database
if [ -n "$VOLUME" ] && [ -d "$VOLUME" ]; then
    chown -R www-data:www-data "$VOLUME/database" "$VOLUME/app" "$VOLUME/sessions" 2>/dev/null || true
    chmod -R 775 "$VOLUME/database" "$VOLUME/app" "$VOLUME/sessions" || true
fi

# Tekin hosting uxlab qolsa ham, uyg‘onganda bugungi zaxira olinadi.
php artisan kulcha:backup --if-stale || true
chown -R www-data:www-data storage/app/backups 2>/dev/null || true
( while true; do su -s /bin/sh www-data -c 'php artisan schedule:run --no-interaction' >/dev/null 2>&1 || true; sleep 60; done ) &

echo "Starting Kulcha Apache + PHP 8.4 OPcache server on port 8000..."
a2dismod mpm_event mpm_worker >/dev/null 2>&1 || true
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
a2enmod mpm_prefork >/dev/null 2>&1 || true
exec apache2-foreground
