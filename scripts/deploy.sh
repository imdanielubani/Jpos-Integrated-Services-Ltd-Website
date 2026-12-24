#!/usr/bin/env bash
# Updates the live site from GitHub. Run on the server over SSH:
#   cd ~/jpos && bash scripts/deploy.sh
# Upload the new public/build folder from your computer first (see docs/deployment.md).
set -euo pipefail

cd "$(dirname "$0")/.."

if [ ! -f .env ]; then
    echo "No .env here. Set up the server first (docs/deployment.md, section 5)." >&2
    exit 1
fi
if [ ! -f public/build/manifest.json ]; then
    echo "public/build is missing. Upload it from your computer before deploying." >&2
    exit 1
fi

# Whatever happens below, bring the site back up.
trap 'php artisan up >/dev/null 2>&1 || true' EXIT

php artisan down --retry=15
git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
php artisan queue:restart
php artisan up
trap - EXIT

php artisan jpos:check || true
echo "Deployed $(git log -1 --format='%h %s')"
