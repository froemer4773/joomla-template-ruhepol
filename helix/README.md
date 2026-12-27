# Ruhepol für Helix Ultimate

Ein Versuch: das ruhige Ruhepol-Aussehen auf dem Template **Helix Ultimate 2.2.11** (JoomShaper),
ohne Helix zu verändern. Aufbau, Handy-Menü (Umschaltung bei 992 px) und Layout bleiben Helix-Standard.
Das eigentliche Ruhepol-Template in `template/` wird hiervon nicht berührt. Gefällt Helix nicht,
kann dieser Ordner einfach gelöscht werden.

## Inhalt

| Datei | Wozu |
| --- | --- |
| `ruhepol-helix-einstellungen.json` | Helix-Einstellungen zum Import: Ruhepol-Farben, Breite 1130 px, Kopfhöhe, Text-Logo, Copyright, Google-Schriften aus |
| `paket/` | Joomla-Dateipaket: lokale Schriften (Antic, Athiti, Barlow, Caveat) nach `media/ruhepol_helix/fonts/`, `ruhepol-helix.css` nach `templates/shaper_helixultimate/css/custom/` |
| `paket/script.php` | kopiert beim Installieren die Module aus den Ruhepol-Positionen in die Helix-Positionen (nur wenn diese noch leer sind; Originale bleiben) und legt ein Footer-Logo-Modul an |
| `ANLEITUNG-PROD.md` | Schritt-für-Schritt-Umstellung der Live-Seite inkl. Rückweg |
| `build.sh` | baut `dist/file_ruhepol_helix_<version>.zip`, Schriften kommen aus `template/media/fonts` |
| `einstellungen-erzeugen.py` | erzeugt die JSON neu aus der `options.json` von Helix |

## Einrichten (DEV-Seite)

1. Sicherung der Seite anlegen.
2. **System > Erweiterungen installieren**: `file_ruhepol_helix_0.4.7.zip` (liegt in `../packages/`) hochladen.
3. **System > Site-Templates-Stile**: den Helix-Stil kopieren (Kopieren-Knopf). Mit der Kopie weiterarbeiten.
4. Kopie öffnen > **Erweitert > Import/Export > Import**: `ruhepol-helix-einstellungen.json` wählen.
   Achtung: Der Import ersetzt *alle* Einstellungen dieses Stils.
5. In der Kopie anpassen: Logo (Basis > Logo, Typ „Bild“ und Datei wählen), Copyright-Text, unter
   Menü das richtige Hauptmenü, falls es nicht `mainmenu` heißt.
6. Footer-Module den Positionen `bottom1` bis `bottom4` zuweisen. Footer-Logo: neues Modul
   „Eigener Inhalt“, Titel verbergen, Logo im Editor mit Breite 150 einfügen, Position `bottom4`,
   Menüzuweisung „Auf allen Seiten“.
7. Hero-Bild je Seite: am Menüpunkt Reiter „Seitentitel“ (Helix) einschalten, Bild, Titel und Untertitel setzen.
8. Kopie als Standard setzen und ansehen. Joomla-Cache leeren, falls etwas nicht erscheint.

## Updates über Joomla

Ab Version 0.4.2 meldet sich das Paket bei Joomla mit einem Update-Server. Wer eine ältere Version hat,
installiert 0.4.2 einmal von Hand (**System > Erweiterungen installieren**, ZIP über die alte Version).
Danach erscheinen neue Versionen unter **System > Aktualisieren > Erweiterungen**.

Neue Version veröffentlichen:

1. `<version>` in `paket/ruhepol_helix.xml` erhöhen (und im Kopfkommentar von `paket/helix-css/ruhepol-helix.css`)
2. Im Hauptordner `./release.sh helix` ausführen (baut das ZIP nach `packages/`, schreibt `updates/ruhepol_helix.xml`)
3. Committen und nach `main` bringen. Joomla findet das Update beim nächsten Prüfen.

## Version 0.4.7

- Termine-Liste (Course Manager): Bei ausgebuchten Kursen ist die Anzeige „0/6 frei“ rot statt grün. Kurse, bei denen
  nur der Anmeldeschluss vorbei ist, bleiben grün. Farbe bei Bedarf im Eigenen CSS über `--rp-full` ändern

## Version 0.4.6

- Das Ankündigungsband (`rp-band`) erscheint nur noch auf der Startseite (Ansicht „Haupteinträge“). Vorher stand es
  auch über Beiträgen ohne eigenen Menüpunkt, weil Joomla diese dem Menüpunkt „Home“ zuordnet. Auf anderen Seiten
  bleibt es auch dann verborgen, wenn das Modul ihnen zugewiesen ist

## Version 0.4.5

Listen im Inhalt passen zum Design, ohne Skript und ohne Klasse im Editor. Menüs und Footer bleiben gleich.

- **Listen im Beitrag:** eingerückt, Aufzählung mit Altrosa-Punkten, Nummerierung in Waldgrün
- **Modul „Beiträge“ im Inhaltsbereich** (z. B. Workshops): jeder Beitrag eine helle Zeile mit Pfeil, so breit wie der Text
- Farben bei Bedarf im Eigenen CSS über `--rp-list-mark`, `--rp-row-bg`, `--rp-row-bg-hover`

## Version 0.4.4

Call-to-Action für die Startseite, zwei Wege (einer genügt). Ohne Modul oder Klasse ändert sich nichts.

- **Ankündigungsband:** Inhalt > Module > Neu > „Eigenes Modul“. Titel verbergen, Position `content-top`,
  Menüzuweisung nur „Home“, unter Erweitert > „CSS-Klasse Modul“ `rp-band` eintragen. Im Editor erste Zeile
  die Ankündigung, im nächsten Absatz ein normaler Link: er wird von selbst zum Knopf
- **Knopf im Beitrag:** Link in einem eigenen Absatz, einmalig in der Quelltext-Ansicht des Editors
  `class="rp-cta"` ergänzen. Text und Ziel lassen sich danach normal ändern
- Farben bei Bedarf im Eigenen CSS über `--rp-cta-bg`, `--rp-cta-text`, `--rp-cta-btn`, `--rp-cta-btn-text`

## Version 0.4.3

- Titel und Untertitel stehen mittig zwischen Header und Inhaltskarte (vorher am PC rund 17 px zu hoch). Die Höhe des Titelbereichs bleibt gleich

## Version 0.4.2

- Update-Server eingetragen, am Aussehen ändert sich nichts

## Version 0.4.1

- Startseite: Das Einleitungsbild eines Beitrags (**Bilder und Links > Einleitungsbild**) steht ab 768 px
  rechts neben dem Text, der dann linksbündig läuft; am Handy mittig über dem Text
- Update von 0.4.0: ZIP darüber installieren, danach im Eigenen CSS den Block von
  `/* 15. Einleitungsbild …` bis `/* Ende 15 */` löschen (falls eingefügt), Joomla-Cache leeren

## Version 0.4.0

- Bild als fester Seitenhintergrund (`/images/images/hero.jpg`), auch auf iPhone/iPad
- Header und Inhaltskarte hellgrau-milchig (55 %), Footer dunkel-milchig, Rest durchsichtig
- Header 100 px (Handy 85 px), Titelbereich 250 px, Footer-Spalten kompakt (ca. 150 px)
- Inhalt in einer Karte (80 % breit, Handy 94 %), Schrift Barlow groß in Espresso
- Startseite: Einleitung über der Joomla-Weiterlesen-Linie zentriert, Weiterlesen als Pill-Knopf
- Jedes Zitat (Editor-Format „Blockquote“) wird zum Leitsatz in Caveat, dunkles Altrosa
- Update auf der Live-Seite: `UPDATE-LIVE-0.4.0.md`

## Version 0.3.1

- Bilder im Footer (Logo in `bottom4`) stehen auch am Handy mittig

## Version 0.3.0

- Modul-Kopie aus den Ruhepol-Positionen (siehe `ANLEITUNG-PROD.md`, Tabelle in Schritt 3)
- Ein Ruhepol-Menümodul auf der Position `menu` wird unter Helix ausgeblendet (sonst doppeltes Menü)

## Eigene Anpassungen

Das Paket-CSS liegt in `css/custom/`. Helix lädt diesen Ordner automatisch nach seinem eigenen CSS
und vor dem Feld **Benutzerdefinierter Code > Eigenes CSS**. Eine Regel dort gewinnt, wenn sie denselben
Selektor wie im Paket nutzt, zum Beispiel `.sp-page-title { padding: 100px 0; }` für einen höheren Hero.

## Update von 0.1.0 auf 0.2.0

1. Das aktuelle Paket `file_ruhepol_helix_<version>.zip` installieren (über die alte Version).
2. Im Helix-Stil unter **Benutzerdefinierter Code** das Feld **„Vor &lt;/head&gt;“ leeren** (dort stand der
   Verweis aus 0.1.0, der das CSS sonst ein zweites Mal und zu spät lädt). Nicht neu importieren,
   sonst gehen eigene Einstellungen wie Logo verloren.
3. Eine eigene Hero-Zeile im Eigenen CSS kann weg, 0.2.0 bringt 60 px Abstand mit.
4. Cache leeren.

## Bewusst Helix-Standard

- Handy-Menü und Burger-Symbol (auch am Desktop), Umschaltung bei 992 px
- Kein Startaufbau, keine Ruhepol-Schalter

Ausgeschaltet gegenüber der Helix-Vorgabe: Suche und Anmelden im Kopf, Social-Icons und Kontakt-Leiste
oben, Teilen-Knöpfe am Beitrag, fester Kopf, „Nach oben“-Knopf. Alles lässt sich im Helix-Backend wieder einschalten.

## Bekannte Grenzen

- Der Hero (Seitentitel-Bild) ist 60 px oben und unten hoch, das Bild scrollt mit. Ohne Bild zeigt er
  einen ruhigen Farbverlauf wie Ruhepol.
- Ob ein Helix-Update den Ordner `css/custom/` stehen lässt, ist ungetestet. Notfalls das Paket neu installieren.
- Getestet mit Joomla 6.2.2 und Helix Ultimate 2.2.11 auf einer frischen Testinstallation.

## Lizenz und Herkunft

Helix Ultimate ist **nicht** enthalten und wird separat von JoomShaper installiert. CSS und Paket:
GPLv2 oder später (`../LICENSE`). Die Einstellungsdatei ist aus der `options.json` von Helix Ultimate
(JoomShaper, GPLv2 oder später) abgeleitet. Schriften: SIL Open Font License 1.1, Lizenztexte in
`template/media/fonts/OFL-*.txt`. Details und Quellen: `HINWEISE.txt` (liegt auch im ZIP).
