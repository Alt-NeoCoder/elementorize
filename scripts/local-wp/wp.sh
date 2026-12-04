#!/bin/sh
# WP-CLI with the portable PHP. Usage: ./wp.sh <site-dir> <wp args...>
H="$(cd "$(dirname "$0")" && pwd)"; S="$1"; shift
exec "$H/php/php.exe" -c "$H/php/php.ini" "$H/tools/wp-cli.phar" --path="$H/$S" "$@"
