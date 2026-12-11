#!/bin/sh
# Neues Release vorbereiten:
# 1. <version> in template/templateDetails.xml erhöhen
# 2. ./release.sh ausführen: baut das ZIP und schreibt updates/ruhepol.xml
# 3. Committen und pushen: das ZIP liegt danach in packages/ und Joomla lädt es von dort
set -e
cd "$(dirname "$0")"
ZIP=$(./build.sh)
VERSION=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' template/templateDetails.xml | head -1)
mkdir -p packages
cp "$ZIP" packages/
SHA=$(sha512sum "$ZIP" | cut -d' ' -f1)
REPO=froemer4773/joomla-template-ruhepol
mkdir -p updates
cat > updates/ruhepol.xml <<XML
<?xml version="1.0" encoding="UTF-8"?>
<updates>
	<update>
		<name>Ruhepol</name>
		<description>Ruhiges Joomla-Template für Yoga- und Physiostudios</description>
		<element>ruhepol</element>
		<type>template</type>
		<client>site</client>
		<version>${VERSION}</version>
		<infourl title="Ruhepol ${VERSION}">https://github.com/${REPO}</infourl>
		<downloads>
			<downloadurl type="full" format="zip">https://raw.githubusercontent.com/${REPO}/main/packages/tpl_ruhepol_${VERSION}.zip</downloadurl>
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
echo "updates/ruhepol.xml -> Version $VERSION"
