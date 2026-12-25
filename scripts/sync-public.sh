#!/usr/bin/env bash
# Copies the website's public files into a real web folder, for hosts such as
# HostBeak that will not serve files reached through a link.
#
#   bash scripts/sync-public.sh /home/.../public_html
#
# Leaves the uploads folder (storage) alone, writes an index.php that loads
# the application from this folder, and makes everything readable by the web
# server. Run again after every update; scripts/deploy.sh does this when
# JPOS_WEB_ROOT is set in .env.
set -euo pipefail

APP="$(cd "$(dirname "$0")/.." && pwd)"
WEB="${1:-}"

if [ -z "$WEB" ]; then
    echo "Give the web folder, for example: bash scripts/sync-public.sh \$HOME/public_html" >&2
    exit 1
fi
if [ -L "$WEB" ]; then
    echo "$WEB is a link. This host needs a real folder there: remove the link and run this again." >&2
    exit 1
fi
if [ ! -f "$APP/public/build/manifest.json" ]; then
    echo "public/build is missing. Upload it from your computer first." >&2
    exit 1
fi

mkdir -p "$WEB" "$WEB/storage"
WEB="$(cd "$WEB" && pwd)"
if [ "$WEB" = "$APP/public" ]; then
    echo "The web folder is the application's own public folder; nothing to copy." >&2
    exit 1
fi

# Replace each public item with a fresh copy. Uploads (storage), the local
# development marker (hot) and index.php are left out.
shopt -s dotglob nullglob
for item in "$APP"/public/*; do
    name="$(basename "$item")"
    case "$name" in
        index.php|storage|hot) continue ;;
    esac
    rm -rf "${WEB:?}/$name"
    cp -R "$item" "$WEB/$name"
done

# Remove files that no longer exist in the application, keeping uploads,
# index.php and anything that starts with a dot.
for item in "$WEB"/*; do
    name="$(basename "$item")"
    case "$name" in
        index.php|storage|.*) continue ;;
    esac
    [ -e "$APP/public/$name" ] || rm -rf "${WEB:?}/$name"
done
shopt -u dotglob nullglob

cat > "$WEB/index.php" <<PHP
<?php

// Written by scripts/sync-public.sh. The application itself lives in
// $APP, outside the web folder.

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

\$base = '$APP';

if (file_exists(\$maintenance = \$base.'/storage/framework/maintenance.php')) {
    require \$maintenance;
}

require \$base.'/vendor/autoload.php';

/** @var Application \$app */
\$app = require_once \$base.'/bootstrap/app.php';

\$app->handleRequest(Request::capture());
PHP

chmod -R u=rwX,go=rX "$WEB"
echo "Copied the public files to $WEB."
