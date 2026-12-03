#!/bin/sh
set -e
PORT="${PORT:-10000}"
sed -i "s/Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
cd /var/www/html
# Non-destructive: only applies pending migrations
php artisan migrate --force || echo "migrate failed; continuing"
exec apache2-foreground
