#!/usr/bin/env bash
set -euo pipefail

cd "$(git -C "$(dirname "$0")" rev-parse --show-toplevel)"
if [[ $(git branch --show-current) != main || -n $(git status --porcelain) ]]; then
    echo "Deploy from a clean main branch." >&2
    exit 1
fi

revision=$(git rev-parse HEAD)
pushed=$(GIT_TERMINAL_PROMPT=0 git ls-remote --exit-code origin refs/heads/main)
if [[ $revision != "${pushed%%$'\t'*}" ]]; then
    echo "Local HEAD does not match origin/main. Push the intended release first." >&2
    exit 1
fi

ssh_host=(ssh -o BatchMode=yes -o StrictHostKeyChecking=yes -o ConnectTimeout=10 root@68.183.19.212)
upload=$("${ssh_host[@]}" 'umask 077; mktemp /opt/orcodom/releases/.upload.XXXXXXXX')
if [[ ! $upload =~ ^/opt/orcodom/releases/\.upload\.[a-zA-Z0-9]+$ ]]; then
    echo "Unexpected upload path returned by the host." >&2
    exit 1
fi
cleanup_upload() {
    "${ssh_host[@]}" "rm -f -- '$upload'"
}
trap cleanup_upload EXIT

git archive --format=tar "$revision" application |
    "${ssh_host[@]}" "cat > '$upload'"

"${ssh_host[@]}" "bash -s -- '$revision' '$upload'" <<'REMOTE'
set -euo pipefail
umask 077

base=/opt/orcodom
revision=$1
upload=$2
target="$base/releases/$revision/application"
env_file="$base/.env.production"
exec 9>"$base/deploy.lock"
if ! flock -n 9; then
    echo "Another ORCODOM deploy is running." >&2
    exit 1
fi

if ! previous=$(readlink -e "$base/current") ||
    [[ $previous != "$base/releases/"*/application || ! -r $env_file ]]; then
    echo "No initialized ORCODOM release or production environment found." >&2
    exit 1
fi

compose_at() {
    local directory=$1
    shift
    # Keep Compose from consuming the rest of the script sent over SSH.
    ORCODOM_RELEASE=$(basename "$(dirname "$directory")") \
        docker compose --env-file "$env_file" -f "$directory/compose.production.yaml" "$@" </dev/null
}

check_http_200() {
    local label=$1 status
    shift
    if ! status=$(curl --silent --show-error --max-time 15 --output /dev/null \
        --write-out '%{http_code}' "$@" https://coop.marcosmercedes.com/up) || [[ $status != 200 ]]; then
        echo "$label health check failed (HTTP ${status:-unknown})." >&2
        return 1
    fi
}

check_health() {
    check_http_200 Origin --noproxy '*' --resolve coop.marcosmercedes.com:443:127.0.0.1 &&
    check_http_200 Public
}

if [[ $previous == "$target" ]]; then
    check_health
    echo "Already deployed and healthy: $revision"
    exit 0
fi

mkdir -p "$base/releases/$revision"
(umask 022; tar --no-same-owner -xf "$upload" -C "$base/releases/$revision")
compose_at "$target" config --quiet
compose_at "$target" build app web

mkdir -p "$base/backups"
backup=$(mktemp -d "$base/backups/pre-deploy.XXXXXXXX")
compose_at "$previous" exec -T database pg_dump -U orcodom -d orcodom -Fc > "$backup/database.dump"
compose_at "$previous" exec -T app tar -C storage/app/private -czf - . > "$backup/private-documents.tar.gz"
echo "Pre-deploy backup: $backup"

compose_at "$target" up -d --wait --wait-timeout 90 database
if ! compose_at "$target" run --rm --no-deps app php artisan migrate --force; then
    echo "Migration failed before application cutover. Review the database before retrying." >&2
    exit 1
fi
if ! compose_at "$target" up -d --no-build --wait --wait-timeout 90 || ! check_health; then
    echo "Cutover failed. Restoring the previous images without reversing migrations." >&2
    if compose_at "$previous" up -d --no-build --wait --wait-timeout 90 && check_health; then
        echo "Previous release is healthy: $previous" >&2
    else
        echo "Previous release did not recover. Backup: $backup" >&2
    fi
    exit 1
fi

ln -sfn "releases/$revision/application" "$base/current"
compose_at "$target" ps
echo "Deployed $revision; origin and public HTTPS checks passed."
REMOTE

active_release=$("${ssh_host[@]}" 'readlink -e /opt/orcodom/current')
if [[ $active_release != "/opt/orcodom/releases/$revision/application" ]]; then
    echo "Deployment did not activate $revision. Current release path: $active_release" >&2
    exit 1
fi
