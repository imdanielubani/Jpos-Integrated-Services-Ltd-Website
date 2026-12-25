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

# Use PHP 8.4 or newer. Hosts often keep an older default "php" and offer
# newer ones as php84, php85 and so on; JPOS_PHP in the environment wins.
PHP_BIN="${JPOS_PHP:-}"
if [ -z "$PHP_BIN" ]; then
    for candidate in php php86 php85 php84 /usr/bin/php86 /usr/bin/php85 /usr/bin/php84; do
        if command -v "$candidate" >/dev/null 2>&1 && "$candidate" -r 'exit(PHP_VERSION_ID >= 80400 ? 0 : 1);' >/dev/null 2>&1; then
            PHP_BIN="$(command -v "$candidate")"
            break
        fi
    done
fi
if [ -z "$PHP_BIN" ]; then
    echo "PHP 8.4 or newer was not found. Set JPOS_PHP to its path, for example: JPOS_PHP=/usr/bin/php84 bash scripts/deploy.sh" >&2
    exit 1
fi
echo "Using $("$PHP_BIN" -r 'echo PHP_VERSION;') at $PHP_BIN"

# Composer runs on that same PHP: the copy in the home folder first, then a
# system wide one.
if [ -f "$HOME/composer.phar" ]; then
    COMPOSER=("$PHP_BIN" "$HOME/composer.phar")
elif command -v composer >/dev/null 2>&1 && [ -f "$(command -v composer)" ]; then
    COMPOSER=("$PHP_BIN" "$(command -v composer)")
else
    echo "Composer was not found. Install it in your home folder (docs/deployment.md, section 2)." >&2
    exit 1
fi
artisan() { "$PHP_BIN" artisan "$@"; }

# Whatever happens below, bring the site back up.
trap '"$PHP_BIN" artisan up >/dev/null 2>&1 || true' EXIT

artisan down --retry=15
git pull --ff-only
"${COMPOSER[@]}" install --no-dev --optimize-autoloader --no-interaction
artisan migrate --force
artisan db:seed --force
artisan optimize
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
artisan queue:restart
artisan up
trap - EXIT

artisan jpos:check || true
echo "Deployed $(git log -1 --format='%h %s')"
