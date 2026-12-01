#!/bin/sh
set -eu

if [ -n "${DB_HOST:-}" ]; then
    attempt=1
    until php -r '$socket = @fsockopen(getenv("DB_HOST"), (int) (getenv("DB_PORT") ?: 5432), $errno, $error, 2); if (! $socket) { exit(1); } fclose($socket);'; do
        if [ "$attempt" -ge 60 ]; then
            echo "Database did not become available after 120 seconds." >&2
            exit 1
        fi

        echo "Waiting for database ($attempt/60)..."
        attempt=$((attempt + 1))
        sleep 2
    done
fi

if [ "${APP_ENV:-local}" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
else
    php artisan optimize:clear
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

exec "$@"
