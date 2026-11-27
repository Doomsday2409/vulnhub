#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

mkdir -p data public/uploads
chmod -R 777 data public/uploads

# Servicio interno en loopback (reto SSRF)
nohup php -S 127.0.0.1:9090 -t internal internal/server.php > data/internal.log 2>&1 &
echo "Servicio interno: 127.0.0.1:9090 (pid $!)"

echo "App en http://0.0.0.0:8080"
exec php -S 0.0.0.0:8080 -t public public/index.php