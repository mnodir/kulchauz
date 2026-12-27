FROM php:8.4-apache

# Install system dependencies, Node.js (for Vite build), and PHP extensions + OPcache
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    sqlite3 \
    libsqlite3-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    nodejs \
    npm \
    ffmpeg \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) pdo_sqlite pdo_mysql zip gd bcmath opcache \
    && a2enmod rewrite headers expires \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Tune PHP OPcache and upload limits for fast production performance
RUN { \
    echo "opcache.enable=1"; \
    echo "opcache.memory_consumption=128"; \
    echo "opcache.interned_strings_buffer=16"; \
    echo "opcache.max_accelerated_files=10000"; \
    echo "opcache.validate_timestamps=0"; \
    echo "upload_max_filesize=80M"; \
    echo "post_max_size=90M"; \
    echo "memory_limit=256M"; \
} > /usr/local/etc/php/conf.d/kulcha-prod.ini

# Configure Apache to listen on port 8000 and serve Laravel /public
RUN sed -i 's/Listen 80/Listen 8000/' /etc/apache2/ports.conf \
    && sed -i 's/:80/:8000/' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf \
    && printf '\n<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' >> /etc/apache2/sites-available/000-default.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files
COPY . .

# Install PHP dependencies (production)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Build frontend assets (Vite / Tailwind)
RUN npm ci && npm run build && rm -rf node_modules

# Optimize MP4 videos for instant web streaming WITHOUT reducing quality (lossless stream copy + faststart)
RUN for f in public/assets/video/*.mp4; do \
      [ -f "$f" ] && ffmpeg -y -i "$f" -c copy -movflags +faststart "${f}.tmp.mp4" && mv "${f}.tmp.mp4" "$f"; \
    done || true

# Ensure writable directories & executable start script
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache database \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database \
    && chmod +x docker/start.sh

ENV PORT=8000
EXPOSE 8000

CMD ["sh", "docker/start.sh"]
