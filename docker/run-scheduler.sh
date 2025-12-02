#!/bin/sh

echo "Laravel Scheduler Started"

while true; do
    echo "[$(date)] Running scheduler..."
    php /var/www/html/artisan schedule:run --verbose --no-interaction
    sleep 60
done
