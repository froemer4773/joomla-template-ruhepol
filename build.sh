#!/bin/sh
# Baut das installierbare Template-ZIP aus dem Ordner template/
set -e
cd "$(dirname "$0")"
VERSION=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' template/templateDetails.xml | head -1)
mkdir -p dist
rm -f "dist/tpl_ruhepol_${VERSION}.zip"
(cd template && zip -qr -X "../dist/tpl_ruhepol_${VERSION}.zip" . -x '.*')
echo "dist/tpl_ruhepol_${VERSION}.zip"
