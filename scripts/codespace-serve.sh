#!/usr/bin/env bash
# Starts the app on port 8000 each time the Codespace starts (see .devcontainer/devcontainer.json).
cd "$(dirname "$0")/.."
if ! pgrep -f "artisan serve" > /dev/null; then
    XDEBUG_MODE=off setsid nohup php artisan serve --host=0.0.0.0 --port=8000 > storage/logs/serve.log 2>&1 < /dev/null &
fi
# Scheduled push notifications: runs push:dispatch-scheduled every minute
if ! pgrep -f "artisan schedule:work" > /dev/null; then
    XDEBUG_MODE=off setsid nohup php artisan schedule:work > storage/logs/scheduler.log 2>&1 < /dev/null &
fi
echo "Wwwebtech Firewall: ${APP_URL:-$(grep '^APP_URL=' .env | cut -d= -f2-)}"
echo "Admin password: $(cat storage/app/admin-password.txt 2>/dev/null || echo 'see .env setup')"
