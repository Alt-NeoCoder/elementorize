#!/bin/sh
# Clean-install import test: fresh WordPress (SQLite) at wp-local/clean, everything installed from the release ZIPs.
# Usage: sh elementor/tools/clean-install-test.sh   (from revamp/)
set -e
P="$(pwd -W 2>/dev/null || pwd)"; L="$P/wp-local"; D="$P/elementor/dist/work"
rm -rf "$L/clean" "$L/clean-tmp"
python -c "import zipfile; zipfile.ZipFile(r'$L/downloads/wordpress.zip').extractall(r'$L/clean-tmp')"
mv "$L/clean-tmp/wordpress" "$L/clean"; rmdir "$L/clean-tmp"
python -c "import zipfile; zipfile.ZipFile(r'$L/downloads/sqlite.zip').extractall(r'$L/clean/wp-content/plugins')"
sed 's#/wp-local/dev/wp-content#/wp-local/clean/wp-content#' "$L/dev/wp-content/db.php" > "$L/clean/wp-content/db.php"
mkdir -p "$L/clean/wp-content/database"
python - "$L" <<'PY'
import re, secrets, string, sys
L = sys.argv[1]
a = string.ascii_letters + string.digits + '!@#%^&*()-_[]{}<>~+=,.;:/?|'
s = open(L + '/dev/wp-config.php', encoding='utf-8').read()
s = re.sub(r"(define\( '(?:[A-Z_]*(?:KEY|SALT))',\s*)'[^']*'", lambda m: m.group(1) + "'" + ''.join(secrets.choice(a) for _ in range(64)) + "'", s)
open(L + '/clean/wp-config.php', 'w', encoding='utf-8').write(s)
PY
PW=$(grep -A2 "Clean-install test site" "$L/CREDENTIALS-local.md" | sed -n 's/- password: //p' | tail -1)
wpc() { "$L/wp.sh" clean "$@"; }
wpc core install --url=http://localhost:8882 --title="Acme clean test" --admin_user=cftest --admin_password="$PW" --admin_email=admin@example.test --skip-email
wpc plugin activate sqlite-database-integration
wpc rewrite structure '/%postname%/'
wpc theme install "$L/downloads/hello.zip" --activate
wpc plugin install "$L/downloads/elementor.zip" "$L/downloads/pro-elements-4.4.2.zip" "$D/acme-elements-v1.0.8.zip" --activate
wpc acme import-media "$D/acme-kit-media.zip"
wpc elementor kit import "$D/acme-elementor-kit-v1.0.0.zip" --user=cftest
echo "--- pages"; wpc post list --post_type=page --fields=ID,post_name,post_parent --format=csv
echo "--- menu locations"; wpc eval 'echo json_encode(get_nav_menu_locations());'
echo "--- front page"; wpc option get page_on_front
echo "--- privacy page"; wpc option get wp_page_for_privacy_policy
