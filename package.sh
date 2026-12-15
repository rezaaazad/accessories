#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
mkdir -p dist
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
for slug in sermin sermin-faraz sermin-iran sermin-feed; do
  if command -v php >/dev/null; then
    find "$slug" -name '*.php' -print0 | xargs -0 -n1 php -l >/dev/null
  fi
  if command -v node >/dev/null; then
    find "$slug" -name '*.js' -print0 | xargs -0 -n1 node --check
  fi
  zip -Xqr "$tmp/$slug.zip" "$slug" -x '*/.*' '*~'
  unzip -tq "$tmp/$slug.zip"
  mv "$tmp/$slug.zip" dist/
done
version=$(awk '/^Version: / {print $2;exit}' sermin/style.css)
cp "dist/sermin.zip" "dist/sermin-$version.zip"
