#!/bin/sh
set -eu

# A chave deve permanecer igual entre deploys para manter as sessões válidas.
if [ -z "${APP_KEY:-}" ]; then
    : "${APP_SECRET:?Configure APP_SECRET no Render}"
    export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", getenv("APP_SECRET"), true));')"
fi
export APP_URL="${RENDER_EXTERNAL_URL:-${APP_URL:-http://localhost:10000}}"
php artisan migrate --force --no-interaction
php artisan app:criar-usuario --inicial --no-interaction
unset ADMIN_EMAIL ADMIN_PASSWORD APP_SECRET
exec apache2-foreground
