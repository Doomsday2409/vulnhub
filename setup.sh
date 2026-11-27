#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

mkdir -p data public/uploads secrets

# Solo www-data necesita escribir, y solo donde el reto lo requiere
sudo chown -R www-data:www-data data public/uploads
sudo chmod -R 775 data public/uploads

echo "Listo: sin servidores PHP. Apache sirve public/ en 8080, nginx en 80."
