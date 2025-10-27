#!/bin/sh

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

# Generate application key if not set
if [ -z "$APP_KEY" ]; then
    echo "Generating application key..."
    php artisan key:generate --force
else
    echo "Using provided APP_KEY..."
fi

# Clear and cache configuration
php artisan config:clear
php artisan config:cache

# Clear and cache routes
php artisan route:clear
php artisan route:cache

# Clear and cache views
php artisan view:clear
php artisan view:cache

# Run database migrations (optional, uncomment if needed)
# php artisan migrate --force

# Create storage symlink
php artisan storage:link

# Set proper permissions
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache
chmod -R 755 /var/www/html/storage
chmod -R 755 /var/www/html/bootstrap/cache

# Create cron log file and set permissions
touch /var/log/cron.log
chown www-data:www-data /var/log/cron.log
chmod 644 /var/log/cron.log

# Start supervisor
exec "$@"
