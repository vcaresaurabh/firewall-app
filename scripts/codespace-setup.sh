#!/usr/bin/env bash
# One-time setup when the GitHub Codespace is created (see .devcontainer/devcontainer.json).
# Installs PHP/JS packages, creates .env with an app key, push (VAPID) keys and an admin password,
# migrates the SQLite database and builds the CSS.
set -euo pipefail
cd "$(dirname "$0")/.."

set_env() { # set_env KEY VALUE  (replaces or appends a line in .env)
    local key="$1" value="$2"
    if grep -q "^${key}=" .env; then
        grep -v "^${key}=" .env > .env.tmp && mv .env.tmp .env
    fi
    printf '%s=%s\n' "$key" "$value" >> .env
}
env_value() { grep "^$1=" .env | head -1 | cut -d= -f2- || true; }

echo "== PHP extensions for web push"
if ! php -m | grep -qi '^gmp$'; then
    (sudo apt-get update -qq && sudo apt-get install -y -qq libgmp-dev && sudo docker-php-ext-install gmp bcmath) || echo "(gmp not installed; sending still works, just slower)"
fi

echo "== Composer packages"
composer install --no-interaction --prefer-dist
if [ ! -d vendor/minishlink/web-push ]; then
    composer require minishlink/web-push --no-interaction
fi

echo "== .env"
[ -f .env ] || cp .env.example .env
[ -n "$(env_value APP_KEY)" ] || php artisan key:generate --force

if [ -n "${CODESPACE_NAME:-}" ]; then
    set_env APP_URL "https://${CODESPACE_NAME}-8000.${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN:-app.github.dev}"
    # Codespaces serves the app through its HTTPS proxy
    set_env TRUSTED_PROXIES "*"
fi

if [ -z "$(env_value VAPID_PUBLIC_KEY)" ] || [ -z "$(env_value VAPID_PRIVATE_KEY)" ]; then
    while IFS='=' read -r k v; do set_env "$k" "$v"; done < <(php artisan push:vapid | grep -E '^VAPID_(PUBLIC|PRIVATE)_KEY=')
fi

if [ -z "$(env_value ADMIN_PASSWORD_HASH)" ]; then
    out="$(php artisan push:admin-password --random)"
    pass="$(printf '%s\n' "$out" | sed -n 's/^Admin password: //p')"
    hash_line="$(printf '%s\n' "$out" | grep '^ADMIN_PASSWORD_HASH=')"
    set_env ADMIN_PASSWORD_HASH "${hash_line#ADMIN_PASSWORD_HASH=}"
    printf '%s\n' "$pass" > storage/app/admin-password.txt   # git-ignored
fi

echo "== Database"
mkdir -p database && touch database/database.sqlite
php artisan migrate --force
php artisan config:clear

echo "== Frontend build"
npm install --no-audit --no-fund
npm run build

echo
echo "Setup finished."
echo "Admin password: $(cat storage/app/admin-password.txt 2>/dev/null || echo '(set earlier)')"
echo "Site:  $(env_value APP_URL)"
echo "Admin: $(env_value APP_URL)/admin/push"
