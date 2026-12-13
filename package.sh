#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
mkdir -p dist
if command -v php >/dev/null; then
  find sermin -name '*.php' -print0 | xargs -0 -n1 php -l > /dev/null
fi
if command -v node >/dev/null; then node --check sermin/assets/shop.js; fi
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
zip -Xqr "$tmp/sermin.zip" sermin -x '*/.*' '*~'
unzip -tq "$tmp/sermin.zip"
mv "$tmp/sermin.zip" dist/sermin.zip
