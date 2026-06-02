#!/bin/sh

# Set the port from Render's PORT environment variable, defaulting to 80
PORT=${PORT:-80}
sed -i "s/listen 80/listen ${PORT}/g" /etc/nginx/sites-available/default

# Run Laravel optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optional: Run migration in staging/production automatically
if [ "$RUN_MIGRATIONS" = "true" ]; then
    php artisan migrate --force
fi

# Start PHP-FPM in the background
php-fpm -D

# Start Nginx in the foreground
nginx -g "daemon off;"
