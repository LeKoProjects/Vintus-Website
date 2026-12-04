#!/usr/bin/env bash
# Atualiza o site com a versão mais nova do GitHub (rodar dentro de /var/www/vintus-website).
#   bash deploy/deploy.sh
set -euo pipefail

cd "$(dirname "$0")/.."

git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction

grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
php artisan migrate --force

npm ci
npm run build

php artisan optimize

chown -R www-data:www-data storage bootstrap/cache database
echo "Deploy concluído."
