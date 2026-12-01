#!/usr/bin/env bash
set -euo pipefail
: "${DB_URL:?Set an empty database connection URL}"
: "${ADMIN_PASSWORD:?Set a strong admin password}"
HERE="$(cd "$(dirname "$0")" && pwd)"
TARGET="${1:?Supply a new installation directory}"
[ ! -e "$TARGET" ] || { echo 'Target already exists'; exit 1; }
composer create-project 'drupal/recommended-project:^11' "$TARGET" --no-interaction
cd "$TARGET"
composer require drush/drush --no-interaction
mkdir -p web/modules/custom
cp -R "$HERE/modules/knowedge_civic" web/modules/custom/
vendor/bin/drush site:install standard --db-url="$DB_URL" --account-name=admin --account-pass="$ADMIN_PASSWORD" --site-name='Civic Atlas' -y
vendor/bin/drush php:eval "require '$HERE/seed.php';"
vendor/bin/drush cache:rebuild
