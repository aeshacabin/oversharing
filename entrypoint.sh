#!/bin/sh
set -e

# Ensure writable Laravel directories exist
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

chmod -R 775 storage bootstrap/cache

# If using SQLite, ensure the database directory and file exist
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_FILE")"
    if [ ! -f "$DB_FILE" ]; then
        touch "$DB_FILE"
    fi
fi

# Create storage symlink if not present
php artisan storage:link --force || true

# Run database migrations and cache config/routes/views
php artisan migrate --force
php artisan optimize

# Start FrankenPHP on Railway's assigned PORT
exec frankenphp php-server --listen ":${PORT:-8080}" --root /app/public
