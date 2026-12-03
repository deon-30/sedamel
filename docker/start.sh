#!/bin/sh
set -e
# Railway may inject PORT; the service domain may also target 10000.
# Listen on both so either routing works.
PORT="${PORT:-10000}"
echo "Apache will listen on ${PORT} and 10000"
{
  echo "Listen ${PORT}"
  [ "${PORT}" != "10000" ] && echo "Listen 10000"
} > /etc/apache2/ports.conf
VH="*:${PORT}"
[ "${PORT}" != "10000" ] && VH="*:${PORT} *:10000"
sed -i -E "s/<VirtualHost [^>]*>/<VirtualHost ${VH}>/" /etc/apache2/sites-available/000-default.conf
cd /var/www/html
php artisan migrate --force || echo "migrate failed; continuing"
exec apache2-foreground
