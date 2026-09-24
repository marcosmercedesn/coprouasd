#!/usr/bin/env sh
set -eu

php artisan config:clear
php artisan migrate --force

if [ "${SEED_DATABASE:-false}" = "true" ]; then
    php artisan orcodom:seed-if-empty
fi

exec "$@"