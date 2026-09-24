#!/usr/bin/env sh
set -eu

mkdir -p backups
timestamp="$(date +%Y%m%d-%H%M%S)"
docker compose exec -T database pg_dump -U "${DB_USERNAME:-orcodom}" -d "${DB_DATABASE:-orcodom}" -Fc > "backups/orcodom-${timestamp}.dump"
find backups -type f -name 'orcodom-*.dump' -mtime +7 -delete
printf 'Respaldo creado: backups/orcodom-%s.dump\n' "$timestamp"