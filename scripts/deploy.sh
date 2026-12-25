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

# Composer may be installed system wide or in the home folder.
if command -v composer >/dev/null 2>&1 && composer -V >/dev/null 2>&1; then
    COMPOSER=(composer)
elif [ -f "$HOME/composer.phar" ]; then
    COMPOSER=(php "$HOME/composer.phar")
else
    echo "Composer was not found. Install it in your home folder (docs/deployment.md, section 2)." >&2
    exit 1
fi

# Whatever happens below, bring the site back up.
trap 'php artisan up >/dev/null 2>&1 || true' EXIT

php artisan down --retry=15
git pull --ff-only
"${COMPOSER[@]}" install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
# Some hosts make new files private; the web server must be able to read the
# pictures, video and design files in public, and write to storage.
chmod -R u=rwX,go=rX public
chmod -R 775 storage bootstrap/cache
chmod -R u=rwX,go=rX storage/app/public

# Hosts that will not serve linked files get a real copy in their web folder.
WEB_ROOT="$(grep -E '^JPOS_WEB_ROOT=' .env | tail -n 1 | cut -d= -f2- | tr -d '"' || true)"
if [ -n "$WEB_ROOT" ]; then
    bash scripts/sync-public.sh "$WEB_ROOT"
fi
php artisan queue:restart
php artisan up
trap - EXIT

php artisan jpos:check || true
echo "Deployed $(git log -1 --format='%h %s')"
