#!/bin/sh
set -eu

storage_path="${LARAVEL_STORAGE_PATH:-/tmp/storage}"
views_path="${VIEW_COMPILED_PATH:-$storage_path/framework/views}"

mkdir -p \
    "$storage_path/framework/cache/data" \
    "$storage_path/framework/cache/locks" \
    "$storage_path/framework/sessions" \
    "$storage_path/logs" \
    "$views_path"

chown -R www-data:www-data "$storage_path" "$views_path"

exec "$@"
