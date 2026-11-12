#!/bin/sh
set -eu

cd /var/www/html

mkdir -p \
    bootstrap/cache \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    sqlite_path="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    case "$sqlite_path" in
        /*) ;;
        *) sqlite_path="/var/www/html/$sqlite_path" ;;
    esac

    mkdir -p "$(dirname "$sqlite_path")"
    touch "$sqlite_path"
    chown www-data:www-data "$sqlite_path"
fi

chown -R www-data:www-data bootstrap/cache database storage

php artisan migrate --force
php artisan db:seed --force

exec "$@"
