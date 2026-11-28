#!/usr/bin/env bash
# Builds techpro-cpanel.zip, ready to upload to cPanel (File Manager > Upload > Extract into public_html).
# Excludes secrets, local database, logs, editor files and macOS junk.
set -euo pipefail
cd "$(dirname "$0")/.."
OUT="techpro-cpanel.zip"
rm -f "$OUT"
zip -r "$OUT" . \
  -x ".env" ".git/*" "storage/*.sqlite*" "storage/*.log" "storage/.secret" "storage/initial-admin.txt" \
  -x "node_modules/*" ".vscode/*" ".idea/*" "*.DS_Store" "__MACOSX/*" "$OUT" \
  -x "vercel.json" ".vercelignore" "api/*" ".prettierrc" ".prettierignore" ".editorconfig"
# keep the (empty) storage folder and its .htaccess in the archive
zip -q "$OUT" storage/.htaccess
echo "Created $OUT  ($(du -h "$OUT" | cut -f1))"
