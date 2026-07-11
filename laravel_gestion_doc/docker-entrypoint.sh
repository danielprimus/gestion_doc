#!/bin/sh
# Prepara la aplicación: cachea config y corre migraciones + seeders.
set -e

echo "[entrypoint] Preparando Laravel..."


if [ ! -f .env ]; then
    echo "[entrypoint] Sin .env: generandolo desde .env.example"
    cp .env.example .env
    php artisan key:generate --no-interaction --force
fi

php artisan migrate --force

php artisan db:seed --force

php artisan config:cache

echo "[entrypoint] Listo. Arrancando php-fpm."

exec "$@"
