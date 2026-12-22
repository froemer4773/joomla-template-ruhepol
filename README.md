# Ruhepol – Joomla-6-Template für Yoga- und Physiostudios

Version 1.3.0 · Schriften lokal eingebunden (keine Verbindung zu Google)

## Installieren
1. Backend: **System → Installieren → Erweiterungen**, Datei `tpl_ruhepol_1.3.0.zip` aus dem Ordner [`packages/`](packages/) hochladen.
2. Ruhepol wird bei der Installation automatisch Standard-Template. Sonst: **System → Site-Template-Stile**, bei „Ruhepol - Standard“ auf den Stern klicken.

## Startaufbau bei frischer Installation (ab 1.1.0)
Wird Ruhepol auf einem Joomla ohne Beiträge installiert, richtet es automatisch ein:
- Ruhepol als Standard-Template, mit Platzhalter-Titel und -Leitsatz im Hero
- Beispielseiten: Willkommen (Startseite), Angebote, Termine, Über uns, Kontakt, Impressum, Datenschutz
- Hauptmenü oben rechts, Menüs „Rechtliches“ und „Soziale Medien“
- Footer-Module: Direktlinks, Kontaktiere uns, Soziale Medien, Impressum/Datenschutz
- Hauptmenü und Login-Formular der Seitenleiste von Joomla werden nur deaktiviert, nicht gelöscht

Auf einer Seite mit vorhandenen Beiträgen wird nur das Template gesetzt, sonst nichts angelegt. Bei einem Update passiert gar nichts am Inhalt.

## Einstellungen (Site-Template-Stile → Ruhepol)
**Logo**
- *Logo*: eigenes Logo wählen (SVG, PNG, JPG). Ohne Auswahl: Schriftzug, sonst mitgeliefertes Lotus-Logo.
- *Logo-Höhe*: Standard 96 px (auf dem Handy höchstens 76 px).
- *Schriftzug statt Logo*: Text in Handschrift, wenn kein Logo gewählt ist.
- *Logo im Footer*: wie im Kopf, eigenes Bild oder keins.

**Hero**: anzeigen (alle Seiten, nur Startseite, nie), Bild, Titel (Zeilenumbrüche erlaubt), Leitsatz, Höhe, Abdunkelung, Bild beim Scrollen stehen lassen (Inhalt gleitet darüber, Standard: an).

**Farben**: Hintergrund, Text, Hauptfarbe (Titel, Links, Buttons), Akzentfarbe (aktiver Menüpunkt, Leitsatz, Hover), Footer.

**Erweitert**: Kopf beim Scrollen fixieren, Seitentitel ausblenden (nie, nur Startseite, überall), Schatten an Bildern, Copyright-Zeile (`{year}` = aktuelles Jahr).

## Modulpositionen
| Position | Wofür |
|---|---|
| menu | Hauptmenü (Modul „Menü“, Layout Standard) rechts im Kopf |
| hero | ersetzt Titel und Leitsatz im Hero, z. B. eigenes Modul |
| top-a / bottom-a | volle Breite über bzw. unter dem Inhalt |
| breadcrumbs, main-top, main-bottom | rund um den Inhalt |
| sidebar-right | Seitenleiste rechts (nur wenn belegt) |
| footer-1 bis footer-3 | Footer-Spalten, z. B. Direktlinks, Kontakt, Soziale Medien |
| footer-4 | vierte Spalte, sonst Logo |
| footer-legal | Impressum, Datenschutz (Menü-Modul) |
| error-403 / error-404 | eigene Inhalte für Fehlerseiten |

Footer-Spalten passen sich automatisch an die Zahl der belegten Positionen an.

## Hilfsklassen für Beiträge
- `rp-cols`: zwei Spalten, Text links und Bild rechts wie auf der Vorlage (im Editor um zwei `<div>` legen).
- `btn btn-primary` an einem Link: grüner Button.
- `no-shadow` an einem Bild: ohne Schatten.
- `rp-center`, `rp-narrow`: zentriert bzw. schmale Spalte.

## Eigene Anpassungen
CSS in `media/templates/site/ruhepol/css/user.css`, JavaScript in `.../js/user.js` anlegen. Diese Dateien werden automatisch geladen und bei Updates nicht überschrieben.

## Lizenzen
Template: GPL 2 oder später. Schriften Antic, Athiti, Barlow, Caveat: SIL Open Font License 1.1 (Dateien in `media/.../fonts`).

## Stand der Prüfung
PHP-Syntax, XML, Sprachdateien und Darstellung (Desktop und Handy) sind geprüft, mit nachgebauter Joomla-Ausgabe. Die Template-Darstellung läuft bereits auf einer Joomla-6-Seite. Der Startaufbau ist auf einer frischen Joomla-6-Installation getestet.

## Aus dem Quellcode bauen
```sh
./build.sh   # erzeugt dist/tpl_ruhepol_<version>.zip
```
Vorschau: `template/media/images/template_preview.png`

## Updates über Joomla
Ab Version 1.1.3 meldet sich das Template bei Joomla mit einem Update-Server. Neue Versionen erscheinen unter **System → Aktualisieren → Erweiterungen** und lassen sich dort mit einem Klick installieren. Wer eine ältere Version hat, installiert 1.1.2 einmal von Hand.

Neue Version veröffentlichen:
1. `<version>` in `template/templateDetails.xml` erhöhen
2. `./release.sh` ausführen (baut das ZIP nach `packages/` und aktualisiert `updates/ruhepol.xml`)
3. Committen und pushen. Fertig: Joomla-Seiten sehen das Update beim nächsten Prüfen.

Das Paket „Ruhepol für Helix“ hat eine eigene Update-Quelle (`updates/ruhepol_helix.xml`) und wird mit `./release.sh helix` veröffentlicht, siehe [`helix/README.md`](helix/README.md).
