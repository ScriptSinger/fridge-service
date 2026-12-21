#!/bin/sh
set -eu

docker compose up -d --build --remove-orphans

artisan() {
    docker compose exec -T php php artisan "$@" --no-interaction
}

if [ ! -L public/storage ]; then
    artisan storage:link
fi

# Rebuild Laravel's files without flushing the Redis application cache.
artisan config:cache
artisan route:cache
artisan view:cache
artisan event:cache
artisan migrate --force

# Compose can reuse the PHP container with stale OPcache entries.
docker compose exec -T php sh -ec 'test "$(cat /proc/1/comm)" = php-fpm && kill -USR2 1'
echo "Sent SIGUSR2 to PHP-FPM"
docker compose restart queue

attempts=10
until docker compose exec -T nginx wget -q -T 3 -O /dev/null http://127.0.0.1/up; do
    attempts=$((attempts - 1))
    if [ "$attempts" -eq 0 ]; then
        echo "Laravel /up failed after PHP-FPM reload" >&2
        exit 1
    fi
    sleep 2
done
echo "Laravel /up passed through nginx and PHP-FPM"
