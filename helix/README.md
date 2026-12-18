# Ruhepol für Helix Ultimate (Test)

Ein Versuch: das ruhige Ruhepol-Aussehen auf dem Template **Helix Ultimate 2.2.11** (JoomShaper),
ohne Helix zu verändern. Aufbau, Handy-Menü (Umschaltung bei 992 px) und Layout bleiben Helix-Standard.
Das eigentliche Ruhepol-Template in `template/` wird hiervon nicht berührt. Gefällt Helix nicht,
kann dieser Ordner einfach gelöscht werden.

## Inhalt

| Datei | Wozu |
| --- | --- |
| `ruhepol-helix-einstellungen.json` | Helix-Einstellungen zum Import: Ruhepol-Farben, Breite 1130 px, Kopfhöhe, Text-Logo, Copyright, Google-Schriften aus, Verweis auf die CSS-Datei |
| `paket/` | Joomla-Dateipaket: lokale Schriften (Antic, Athiti, Barlow, Caveat) und `ruhepol-helix.css`, installiert nach `media/ruhepol_helix/` |
| `build.sh` | baut `dist/file_ruhepol_helix_<version>.zip`, Schriften kommen aus `template/media/fonts` |
| `einstellungen-erzeugen.py` | erzeugt die JSON neu aus der `options.json` von Helix |

## Einrichten (DEV-Seite)

1. Sicherung der Seite anlegen.
2. **System > Erweiterungen installieren**: `file_ruhepol_helix_0.1.0.zip` hochladen.
3. **System > Site-Templates-Stile**: den Helix-Stil kopieren (Kopieren-Knopf). Mit der Kopie weiterarbeiten.
4. Kopie öffnen > **Erweitert > Import/Export > Import**: `ruhepol-helix-einstellungen.json` wählen.
   Achtung: Der Import ersetzt *alle* Einstellungen dieses Stils.
5. In der Kopie anpassen: Logo (Basis > Logo, Typ „Bild“ und Datei wählen), Copyright-Text, unter
   Menü das richtige Hauptmenü, falls es nicht `mainmenu` heißt.
6. Footer-Module den Positionen `bottom1` bis `bottom4` zuweisen.
7. Hero-Bild je Seite: am Menüpunkt Reiter „Seitentitel“ (Helix) einschalten, Bild, Titel und Untertitel setzen.
8. Kopie als Standard setzen und ansehen. Joomla-Cache leeren, falls etwas nicht erscheint.

## Bewusst Helix-Standard

- Handy-Menü und Burger-Symbol (auch am Desktop), Umschaltung bei 992 px
- Seitentitel-Bild mit Helix-eigenem `background-attachment: fixed` (steht auf iPhone/iPad nicht still)
- Kein Startaufbau, keine Ruhepol-Schalter

Ausgeschaltet gegenüber der Helix-Vorgabe: Suche und Anmelden im Kopf, Social-Icons und Kontakt-Leiste
oben, Teilen-Knöpfe am Beitrag, fester Kopf, „Nach oben“-Knopf. Alles lässt sich im Helix-Backend wieder einschalten.

## Bekannte Grenzen

- Der Verweis auf die CSS-Datei ist absolut (`/media/ruhepol_helix/...`). Läuft Joomla in einem
  Unterordner, muss er unter Benutzerdefinierter Code > „Vor &lt;/head&gt;“ angepasst werden.
- Getestet mit Joomla 6.2.2 und Helix Ultimate 2.2.11 auf einer frischen Testinstallation.
