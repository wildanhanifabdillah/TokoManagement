#!/usr/bin/env sh
set -e

# Optional: allow disabling migrations via env
RUN_MIGRATIONS="${RUN_MIGRATIONS:-true}"

if [ "$RUN_MIGRATIONS" = "true" ]; then
  echo "[entrypoint] Running database migrations..."
  tries=20
  until php artisan migrate --seed --force --no-interaction >/dev/null 2>&1; do
    tries=$((tries-1))
    if [ $tries -le 0 ]; then
      echo "[entrypoint] Migration failed after multiple attempts; showing last output:"
      # show one verbose try for diagnostics
      php artisan migrate --force --no-interaction || true
      break
    fi
    echo "[entrypoint] Waiting for database... ($tries retries left)"
    sleep 3
  done
fi

if [ "${APP_ENV}" = "production" ]; then
  php artisan config:cache || true
  php artisan route:cache || true
fi

exec "$@"

