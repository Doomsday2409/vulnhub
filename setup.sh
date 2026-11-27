#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

APP_PORT="${APP_PORT:-8000}"
INT_PORT="${INT_PORT:-9090}"

mkdir -p data public/uploads
chmod -R 777 data public/uploads

# Limpia instancias previas para no duplicar procesos
pkill -f "php -S 127.0.0.1:${INT_PORT}" 2>/dev/null || true
pkill -f "php -S 127.0.0.1:${APP_PORT}" 2>/dev/null || true
sleep 0.5

# Servicio interno: SOLO loopback, imprescindible para el reto SSRF
nohup php -S 127.0.0.1:"${INT_PORT}" -t internal internal/server.php \
  > data/internal.log 2>&1 &
echo "interno: 127.0.0.1:${INT_PORT}"

echo "app: 127.0.0.1:${APP_PORT} (no expuesta; publica vía apache -> nginx)"
PHP_CLI_SERVER_WORKERS=4 exec php -S 127.0.0.1:"${APP_PORT}" -t public public/index.php
