#!/bin/sh
# Prepara la aplicación: cachea config y corre migraciones + seeders.
set -e

echo "[entrypoint] Preparando Laravel..."

php artisan migrate --force

php artisan db:seed --force

php artisan config:cache

echo "[entrypoint] Listo. Arrancando php-fpm."

exec "$@"
