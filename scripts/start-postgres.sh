#!/usr/bin/env bash

set -euo pipefail

if ! docker info >/dev/null 2>&1; then
    printf '\nDocker is not running. Starting Docker Desktop...\n'

    if [[ "$(uname -s)" != Darwin ]] || ! command -v open >/dev/null 2>&1; then
        printf 'Start Docker manually, then run this task again.\n' >&2
        exit 1
    fi

    if ! open -a Docker 2>/dev/null; then
        printf 'Could not start Docker Desktop. Start it manually and retry.\n' >&2
        exit 1
    fi

    docker_ready=false
    for attempt in {1..60}; do
        if docker info >/dev/null 2>&1; then
            docker_ready=true
            break
        fi

        sleep 2
    done

    if [[ "$docker_ready" != true ]]; then
        printf 'Docker Desktop did not become ready in time.\n' >&2
        exit 1
    fi
fi

docker compose --profile tools up -d --wait db pgadmin

endpoint="$(docker compose port db 5432)"
host="${endpoint%:*}"
port="${endpoint##*:}"
database="$(docker compose exec -T db printenv POSTGRES_DB)"
username="$(docker compose exec -T db printenv POSTGRES_USER)"
database_password="$(docker compose exec -T db printenv POSTGRES_PASSWORD)"
pgadmin_endpoint="$(docker compose port pgadmin 80)"
pgadmin_url="http://${pgadmin_endpoint}"

pgadmin_ready=false
for attempt in {1..30}; do
    if curl --silent --fail --max-time 2 "${pgadmin_url}/misc/ping" >/dev/null; then
        pgadmin_ready=true
        break
    fi

    sleep 2
done

if [[ "$pgadmin_ready" != true ]]; then
    printf 'pgAdmin did not become ready at %s\n' "$pgadmin_url" >&2
    exit 1
fi

pgadmin_email="$(docker compose exec -T pgadmin printenv PGADMIN_DEFAULT_EMAIL)"
pgadmin_password="$(docker compose exec -T pgadmin printenv PGADMIN_DEFAULT_PASSWORD)"

printf '\n\033[1;36m+-------------------------------------------------------------+\033[0m\n'
printf '\033[1;36m| \033[1;32m          NMS POSTGRESQL & PGADMIN READY                    \033[1;36m|\033[0m\n'
printf '\033[1;36m+-------------------------------------------------------------+\033[0m\n'
printf '\033[1;33mDATABASE CONNECTION (DBeaver / TablePlus / psql):\033[0m\n'
printf '  Host: %s\n' "$host"
printf '  Port: %s\n' "$port"
printf '  Database: %s\n' "$database"
printf '  Username: %s\n' "$username"
printf '  Password: %s\n' "$database_password"
printf '  URI: postgresql://%s@%s:%s/%s\n' "$username" "$host" "$port" "$database"
printf '  Docker network endpoint: db:5432\n'
printf '\033[1;36m+-------------------------------------------------------------+\033[0m\n'
printf '\033[1;35mPGADMIN WEB UI (browser):\033[0m\n'
printf '  URL: %s\n' "$pgadmin_url"
printf '  Login email: %s\n' "$pgadmin_email"
printf '  Password: %s\n' "$pgadmin_password"
printf '  Default server: NMS PostgreSQL\n'
printf '\033[1;36m+-------------------------------------------------------------+\033[0m\n'
printf '\n\033[1;33mPasswords are visible in this terminal; do not share its output.\033[0m\n\n'

if command -v open >/dev/null 2>&1; then
    open "$pgadmin_url" || printf 'Could not open a browser; visit %s manually.\n' "$pgadmin_url"
else
    printf 'Open %s in a browser to access pgAdmin.\n' "$pgadmin_url"
fi
