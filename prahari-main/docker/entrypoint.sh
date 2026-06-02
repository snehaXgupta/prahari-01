#!/bin/sh

# Set the port from Render's PORT environment variable, defaulting to 80
PORT=${PORT:-80}
sed -i "s/listen 80/listen ${PORT}/g" /etc/nginx/sites-available/default

# Run Laravel optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations automatically on startup.
# Set RUN_MIGRATIONS=false to skip (e.g. if migrating manually).
if [ "$RUN_MIGRATIONS" != "false" ]; then
    # Retry a few times in case the database is not reachable yet at boot.
    i=1
    while [ "$i" -le 5 ]; do
        if php artisan migrate --force; then
            break
        fi
        echo "migrate attempt $i failed, retrying in 5s..."
        i=$((i + 1))
        sleep 5
    done
fi

# Start PHP-FPM in the background
php-fpm -D

# Start Nginx in the foreground
nginx -g "daemon off;"
