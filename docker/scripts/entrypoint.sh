#!/bin/sh

# Set umask so directories created by Laravel have 775 permission (not 755)
umask 0002

# Wait for database to be ready (optional, since we're using external DB)
# echo "Waiting for database..."
# while ! nc -z $DB_HOST $DB_PORT; do
#   sleep 1
# done
# echo "Database is ready!"

# Generate application key if not exists
if [ ! -f .env ]; then
    echo "Creating .env file from .env.example..."
    cp .env.example .env
fi

# Update .env file with environment variables from docker-compose
# This ensures Laravel uses the correct configuration from environment
echo "Updating .env with environment variables..."
if [ ! -z "$DB_HOST" ]; then
    sed -i "s/^DB_HOST=.*/DB_HOST=${DB_HOST}/" .env
fi
if [ ! -z "$DB_PORT" ]; then
    sed -i "s/^DB_PORT=.*/DB_PORT=${DB_PORT}/" .env
fi
if [ ! -z "$DB_DATABASE" ]; then
    sed -i "s/^DB_DATABASE=.*/DB_DATABASE=${DB_DATABASE}/" .env
fi
if [ ! -z "$DB_USERNAME" ]; then
    sed -i "s/^DB_USERNAME=.*/DB_USERNAME=${DB_USERNAME}/" .env
fi
if [ ! -z "$DB_PASSWORD" ]; then
    sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=${DB_PASSWORD}/" .env
fi
if [ ! -z "$APP_NAME" ]; then
    sed -i "s/^APP_NAME=.*/APP_NAME=\"${APP_NAME}\"/" .env
fi
if [ ! -z "$APP_ENV" ]; then
    sed -i "s/^APP_ENV=.*/APP_ENV=${APP_ENV}/" .env
fi
if [ ! -z "$APP_DEBUG" ]; then
    sed -i "s/^APP_DEBUG=.*/APP_DEBUG=${APP_DEBUG}/" .env
fi
if [ ! -z "$APP_URL" ]; then
    sed -i "s|^APP_URL=.*|APP_URL=${APP_URL}|" .env
fi

# Generate application key if not set
if [ -z "$APP_KEY" ]; then
    echo "Generating application key..."
    php artisan key:generate --force
else
    echo "Using provided APP_KEY..."
fi

# Note: Cache commands (config:cache, route:cache, view:cache) are handled by backend SSH installer
# This avoids redundant operations during container startup and speeds up restart time

# Run database migrations (optional, uncomment if needed)
# php artisan migrate --force

# Create storage symlink (force recreate if not a valid symlink)
if [ ! -L /var/www/html/public/storage ] || [ ! -e /var/www/html/public/storage ]; then
    echo "Creating storage symlink..."
    rm -rf /var/www/html/public/storage
    php artisan storage:link
else
    echo "Storage symlink already exists and is valid."
fi

# Set proper permissions with SGID for www-data group write access
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache
chmod -R 2775 /var/www/html/storage
chmod -R 2775 /var/www/html/bootstrap/cache

# Set permissions for public/storages directory (for uploaded files)
# Using 2775 for directories (SGID) and 664 for files (no execute)
mkdir -p /var/www/html/public/storages
chown -R www-data:www-data /var/www/html/public/storages
find /var/www/html/public/storages -type d -exec chmod 2775 {} \; 2>/dev/null || true
find /var/www/html/public/storages -type f -exec chmod 664 {} \; 2>/dev/null || true

# Fix public/assets/images permissions for logo upload
mkdir -p /var/www/html/public/assets/images
chown -R www-data:www-data /var/www/html/public/assets/images
chmod -R 755 /var/www/html/public/assets/images

# CRITICAL: Fix any existing subdirectories that may have wrong permissions
# This ensures subdirectories created by PHP-FPM also have correct permissions
find /var/www/html/storage -type d -exec chmod 2775 {} \; 2>/dev/null || true
find /var/www/html/storage -type d -exec chown www-data:www-data {} \; 2>/dev/null || true

# Create cron log file and set permissions
touch /var/log/cron.log
chown www-data:www-data /var/log/cron.log
chmod 644 /var/log/cron.log

# Start supervisor
exec "$@"
