#!/bin/sh
# Baut das Dateipaket „Ruhepol für Helix“ (Test). Schriften kommen aus template/media/fonts,
# damit sie nur einmal im Repo liegen. Ergebnis: helix/dist/file_ruhepol_helix_<version>.zip
set -e
cd "$(dirname "$0")"
VERSION=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' paket/ruhepol_helix.xml | head -1)
TMP=$(mktemp -d)
cp paket/ruhepol_helix.xml paket/script.php HINWEISE.txt "$TMP/"
cp ../LICENSE "$TMP/LICENSE.txt"
mkdir -p "$TMP/media/fonts" "$TMP/helix-css"
cp paket/helix-css/*.css "$TMP/helix-css/"
cp ../template/media/fonts/*.woff2 ../template/media/fonts/OFL-*.txt "$TMP/media/fonts/"
mkdir -p dist
rm -f "dist/file_ruhepol_helix_${VERSION}.zip"
(cd "$TMP" && zip -qr -X "$OLDPWD/dist/file_ruhepol_helix_${VERSION}.zip" .)
rm -rf "$TMP"
echo "helix/dist/file_ruhepol_helix_${VERSION}.zip"
