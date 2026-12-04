#!/usr/bin/env bash
# Primeira instalação do vintus.com.br num Ubuntu 22.04/24.04 (rodar como root).
# Antes: o DNS A de vintus.com.br e www.vintus.com.br deve apontar para este servidor.
#   bash setup-server.sh
set -euo pipefail

DOMAIN="vintus.com.br"
EMAIL="contato@vintus.com.br"
REPO="https://github.com/LeKoProjects/Vintus-Website.git"
APP_DIR="/var/www/vintus-website"
PHP="8.4"

apt-get update
apt-get install -y software-properties-common curl git unzip nginx certbot python3-certbot-nginx

# PHP 8.4 + extensões do Laravel
add-apt-repository -y ppa:ondrej/php
apt-get update
apt-get install -y php${PHP}-fpm php${PHP}-cli php${PHP}-mbstring php${PHP}-xml php${PHP}-curl \
    php${PHP}-zip php${PHP}-sqlite3 php${PHP}-intl php${PHP}-bcmath

# Composer
if ! command -v composer >/dev/null; then
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

# Node 22 (só para o build dos assets)
if ! command -v node >/dev/null; then
    curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
    apt-get install -y nodejs
fi

# Código
if [ ! -d "$APP_DIR/.git" ]; then
    git clone "$REPO" "$APP_DIR"
fi
cd "$APP_DIR"

if [ ! -f .env ]; then
    cp .env.example .env
    sed -i "s|^APP_NAME=.*|APP_NAME=Vintus|; s|^APP_ENV=.*|APP_ENV=production|; s|^APP_DEBUG=.*|APP_DEBUG=false|; s|^APP_URL=.*|APP_URL=https://${DOMAIN}|; s|^APP_LOCALE=.*|APP_LOCALE=pt_BR|" .env
    touch database/database.sqlite
fi

bash deploy/deploy.sh

# Nginx
cat > /etc/nginx/sites-available/${DOMAIN} <<NGINX
server {
    listen 80;
    server_name ${DOMAIN} www.${DOMAIN};
    root ${APP_DIR}/public;
    index index.php;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php\$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php${PHP}-fpm.sock;
    }

    location ~* \.(webp|png|jpg|svg|css|js|woff2?)\$ {
        expires 30d;
        access_log off;
    }

    location ~ /\.(?!well-known) { deny all; }
}
NGINX
ln -sf /etc/nginx/sites-available/${DOMAIN} /etc/nginx/sites-enabled/${DOMAIN}
rm -f /etc/nginx/sites-enabled/default
nginx -t && systemctl reload nginx

# HTTPS (Let's Encrypt)
certbot --nginx -d "$DOMAIN" -d "www.$DOMAIN" -m "$EMAIL" --agree-tos --redirect -n

echo "Pronto: https://${DOMAIN}"
