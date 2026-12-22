#!/bin/sh
# Neues Release vorbereiten.
#
#   ./release.sh         Template Ruhepol   (Version aus template/templateDetails.xml)
#   ./release.sh helix   Ruhepol für Helix  (Version aus helix/paket/ruhepol_helix.xml)
#
# 1. <version> in der genannten Datei erhöhen
# 2. Skript ausführen: baut das ZIP nach packages/ und schreibt die Update-XML in updates/
# 3. Committen und pushen: Joomla lädt Update-XML und ZIP von dort (Branch main)
set -e
cd "$(dirname "$0")"
REPO=froemer4773/joomla-template-ruhepol

case "${1:-ruhepol}" in
	ruhepol)
		ZIP=$(./build.sh)
		MANIFEST=template/templateDetails.xml
		UPDATE_XML=updates/ruhepol.xml
		NAME="Ruhepol"
		DESCRIPTION="Ruhiges Joomla-Template für Yoga- und Physiostudios"
		ELEMENT=ruhepol
		TYPE=template
		;;
	helix)
		ZIP=$(./helix/build.sh)
		MANIFEST=helix/paket/ruhepol_helix.xml
		UPDATE_XML=updates/ruhepol_helix.xml
		NAME="Ruhepol für Helix Ultimate"
		DESCRIPTION="Ruhepol-Design für Helix Ultimate: Schriften und CSS"
		# Bei Dateipaketen ist das Element der Name der Manifest-Datei ohne .xml
		ELEMENT=ruhepol_helix
		TYPE=file
		;;
	*)
		echo "Aufruf: ./release.sh [ruhepol|helix]" >&2
		exit 1
		;;
esac

VERSION=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' "$MANIFEST" | head -1)
mkdir -p packages updates
cp "$ZIP" packages/
SHA=$(sha512sum "$ZIP" | cut -d' ' -f1)
cat > "$UPDATE_XML" <<XML
<?xml version="1.0" encoding="UTF-8"?>
<updates>
	<update>
		<name>${NAME}</name>
		<description>${DESCRIPTION}</description>
		<element>${ELEMENT}</element>
		<type>${TYPE}</type>
		<client>site</client>
		<version>${VERSION}</version>
		<infourl title="${NAME} ${VERSION}">https://github.com/${REPO}</infourl>
		<downloads>
			<downloadurl type="full" format="zip">https://raw.githubusercontent.com/${REPO}/main/packages/$(basename "$ZIP")</downloadurl>
		</downloads>
		<sha512>${SHA}</sha512>
		<tags>
			<tag>stable</tag>
		</tags>
		<maintainer>Frank</maintainer>
		<maintainerurl>https://github.com/${REPO}</maintainerurl>
		<targetplatform name="joomla" version="(5|6)\.[0-9]+" />
		<php_minimum>8.1</php_minimum>
	</update>
</updates>
XML
echo "$ZIP"
echo "$UPDATE_XML -> Version $VERSION"
