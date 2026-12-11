#!/bin/bash
# Runs ON the server (cPanel account) after the upload. Safe to run again.
# Usage: bash deploy-live/remote-setup.sh [https://your-domain]
URL="${1:-}"
APP="$HOME/firewall-app"
cd "$APP" || { echo "FAIL: $APP is missing"; exit 1; }
say() { printf '\n== %s\n' "$*"; }

say "PHP"
PHP=""
for c in /opt/cpanel/ea-php83/root/usr/bin/php /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php82/root/usr/bin/php /usr/local/bin/php /usr/bin/php php; do
  if [ -x "$c" ] || command -v "$c" >/dev/null 2>&1; then
    id=$("$c" -r 'echo PHP_VERSION_ID;' 2>/dev/null)
    case "$id" in ''|*[!0-9]*) continue ;; esac
    if [ "$id" -ge 80200 ]; then PHP="$c"; break; fi
  fi
done
if [ -z "$PHP" ]; then
  echo "FAIL: no command-line PHP 8.2 or newer on this server (found: $(php -v 2>/dev/null | head -1))."
  echo "Enable PHP 8.2+ in cPanel > MultiPHP Manager, then run this again."
  exit 2
fi
echo "Using $PHP  ($("$PHP" -r 'echo PHP_VERSION;'))"
MODS=$("$PHP" -m)
MISSING=""
for e in openssl mbstring pdo_sqlite curl fileinfo; do
  echo "$MODS" | grep -qix "$e" || { echo "FAIL: PHP extension missing: $e (cPanel > Select PHP Version > Extensions)"; MISSING=1; }
done
echo "$MODS" | grep -qix gmp || echo "note: optional PHP gmp extension is off (push still works)"
[ -n "$MISSING" ] && exit 3

say "Folders and permissions"
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database public/uploads/push
[ -f database/database.sqlite ] || : > database/database.sqlite
find . -type d -exec chmod 755 {} + 2>/dev/null
find . -type f -exec chmod 644 {} + 2>/dev/null

setenv() { { grep -v "^$1=" .env 2>/dev/null; printf '%s=%s\n' "$1" "$2"; } > .env.tmp && mv .env.tmp .env; }
getenv() { sed -n "s/^$1=//p" .env | head -1; }
[ -f .env ] || cp .env.example .env

say "Settings, push keys, admin password (only what is missing is created)"
setenv APP_ENV production
setenv APP_DEBUG false
setenv LOG_LEVEL warning
setenv APP_NAME '"Home Network Firewall"'
setenv WEBPUSH_EXTENSION_OFFER manual

if [ -z "$(getenv APP_KEY)" ]; then
  "$PHP" artisan key:generate --force >/dev/null 2>&1 || { echo "FAIL: could not make APP_KEY"; exit 4; }
  echo "created app key"
fi

if [ -z "$(getenv VAPID_PRIVATE_KEY)" ] || [ -z "$(getenv VAPID_PUBLIC_KEY)" ]; then
  OUT=$("$PHP" artisan push:vapid 2>&1)
  PUB=$(printf '%s\n' "$OUT" | sed -n 's/^VAPID_PUBLIC_KEY=//p')
  PRIV=$(printf '%s\n' "$OUT" | sed -n 's/^VAPID_PRIVATE_KEY=//p')
  if [ -z "$PUB" ] || [ -z "$PRIV" ]; then echo "FAIL: could not create push keys"; printf '%s\n' "$OUT" | head -5; exit 4; fi
  setenv VAPID_PUBLIC_KEY "$PUB"
  setenv VAPID_PRIVATE_KEY "$PRIV"
  echo "created push keys"
fi

if [ -z "$(getenv ADMIN_PASSWORD_HASH)" ]; then
  OUT=$("$PHP" artisan push:admin-password --random 2>&1)
  PASS=$(printf '%s\n' "$OUT" | sed -n 's/^Admin password: //p')
  HASH=$(printf '%s\n' "$OUT" | sed -n 's/^ADMIN_PASSWORD_HASH=//p')
  if [ -z "$PASS" ] || [ -z "$HASH" ]; then echo "FAIL: could not create the admin password"; exit 4; fi
  setenv ADMIN_PASSWORD_HASH "$HASH"
  ( umask 077; printf '%s\n' "$PASS" > storage/app/admin-password.txt )
  echo "created admin password (saved in storage/app/admin-password.txt)"
fi

AP=$(getenv ADMIN_PATH)
if [ -z "$AP" ] || [ "$AP" = "admin" ]; then
  setenv ADMIN_PATH "admin-$(od -An -N4 -tx1 /dev/urandom | tr -d ' \n')"
  echo "set a private admin address"
fi

if [ -n "$URL" ]; then
  setenv APP_URL "$URL"
  case "$URL" in https://*) setenv SESSION_SECURE_COOKIE true ;; esac
  echo "APP_URL set to $URL"
fi
chmod 600 .env

say "Database and caches"
"$PHP" artisan optimize:clear >/dev/null 2>&1
if ! MIG=$("$PHP" artisan migrate --force 2>&1); then echo "FAIL: database setup"; printf '%s\n' "$MIG" | tail -15; exit 5; fi
printf '%s\n' "$MIG" | tail -4
if "$PHP" artisan route:list >/dev/null 2>&1; then echo "App starts: OK"; else echo "WARNING: the app did not start:"; "$PHP" artisan route:list 2>&1 | head -8; fi

say "Scheduler (needed for scheduled notifications)"
LINE="* * * * * $PHP $APP/artisan schedule:run >> /dev/null 2>&1"
if crontab -l 2>/dev/null | grep -qF "$APP/artisan schedule:run"; then
  echo "cron job already there"
elif { crontab -l 2>/dev/null; echo "$LINE"; } | crontab - 2>/dev/null; then
  echo "cron job added (every minute)"
else
  echo "WARNING: could not add the cron job. In cPanel > Cron Jobs add:  $LINE"
fi

say "Domains on this account"
if command -v uapi >/dev/null 2>&1; then
  uapi DomainInfo domains_data 2>/dev/null | grep -E '^\s+(domain|documentroot|type):' | head -30
fi
echo "public_html holds:"; ls -1A "$HOME/public_html" 2>/dev/null | head -12

say "Done"
echo "App folder     : $APP"
echo "Document root  : set your domain's document root to  $APP/public"
echo "Admin address  : /$(grep '^ADMIN_PATH=' .env | cut -d= -f2)/login"
echo "Admin password : in $APP/storage/app/admin-password.txt (cPanel > File Manager)"
