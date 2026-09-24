#!/usr/bin/env sh
set -eu

if [ "$#" -ne 1 ]; then
    printf 'Uso: %s backups/archivo.dump\n' "$0" >&2
    exit 1
fi

docker compose exec -T database pg_restore --clean --if-exists --no-owner -U "${DB_USERNAME:-orcodom}" -d "${DB_DATABASE:-orcodom}" < "$1"
printf 'Restauración completada desde %s\n' "$1"