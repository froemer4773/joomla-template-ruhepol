# Umstellung der Live-Seite von Ruhepol auf Helix Ultimate

Diese Anleitung bringt das Ruhepol-Aussehen mit Helix Ultimate auf die Live-Seite (PROD).
Ruhepol bleibt dabei installiert und unverändert. Bis Schritt 9 sehen Besucher nichts davon.

**Du brauchst:**
- Helix Ultimate 2.2.11 (dieselbe Version wie auf DEV), Download bei JoomShaper
- `file_ruhepol_helix_0.3.1.zip`
- `ruhepol-helix-einstellungen.json`
- Logo, Favicon und Hero-Bilder (liegen schon in der Medienverwaltung, wenn Ruhepol sie nutzt)

Plane etwa 45 Minuten ein, am besten zu einer ruhigen Zeit.

## 1. Sicherung

1. Vollständige Sicherung von Dateien und Datenbank machen (Akeeba Backup oder beim Hoster).
2. Prüfen, dass die Sicherung fertig ist und heruntergeladen werden kann.

## 2. Helix Ultimate installieren

1. **System > Erweiterungen installieren**: das Helix-Paket von JoomShaper hochladen.
2. Danach unter **System > Plugins** prüfen, dass „System - Helix Ultimate Framework“ aktiviert ist.
3. Unter **System > Site-Templates-Stile** gibt es jetzt einen Stil „shaper_helixultimate - Default“.
   Er ist **nicht** Standard, der Stern bleibt bei Ruhepol.

## 3. Ruhepol-für-Helix-Paket installieren

1. **System > Erweiterungen installieren**: `file_ruhepol_helix_0.3.1.zip` hochladen.
2. Die Meldung lesen. Erwartet wird zum Beispiel:
   „7 Module in die Helix-Positionen kopiert und ein Footer-Logo-Modul angelegt. Die Originale für Ruhepol bleiben unverändert.“

Das Paket legt die Schriften und das CSS ab und **kopiert** die Ruhepol-Module in die Helix-Positionen:

| Ruhepol-Position | Helix-Position |
| --- | --- |
| footer-1 bis footer-4 | bottom1 bis bottom4 |
| footer-legal (Impressum, Datenschutz) | footer2 |
| sidebar-right | right |
| main-top / main-bottom | content-top / content-bottom |
| breadcrumbs | breadcrumb |

Die Kopien erkennst du in **Inhalt > Site-Module** an der Notiz „Kopie für Helix (Ruhepol-Migration)“.
Ist bei Ruhepol ein Footer-Logo eingestellt, wird dafür ein Modul „Footer-Logo“ in bottom4 angelegt.
Das Hauptmenü wird nicht kopiert, Helix baut sein Menü selbst (Schritt 5).

## 4. Einstellungen importieren

1. **System > Site-Templates-Stile > shaper_helixultimate - Default** öffnen.
2. Den Titel ändern, z. B. „Helix – Ruhepol“.
3. **Advanced > Import/Export > Import**: `ruhepol-helix-einstellungen.json` wählen. Der Import ersetzt alle Einstellungen dieses (noch unbenutzten) Stils.

## 5. Logo, Favicon, Menü, Copyright

Im selben Stil:

1. **Basic > Logo**: Typ „Image“, Logo-Datei wählen (dieselbe wie bei Ruhepol). Höhe bleibt 96 / 76.
2. **Basic > Favicon**: Favicon-Datei wählen.
3. **Basic > Footer > Copyright**: Text anpassen, z. B. `© {year} Mindful by Patricia Römer` (`{year}` wird zum aktuellen Jahr).
4. **Menu**: als Menü das Hauptmenü wählen (bei Ruhepol meist „Main Menu“ / `mainmenu`).
5. **Speichern**. **Nicht** auf „Standard“ setzen.

## 6. Hero-Bilder und Seitentitel

Bei Ruhepol kam der Hero aus dem Template. Bei Helix stellst du ihn pro Menüpunkt ein.

Für jeden Menüpunkt, der einen Hero haben soll (z. B. Home):

1. **Menüs > Hauptmenü > Menüpunkt** öffnen, Reiter **„Page Title“ / Seitentitel** (von Helix).
2. „Enable Page Title“ auf Ja.
3. **Alternative Title**: der Hero-Titel (bisher Ruhepol „Hero-Titel“, z. B. „Mindful by Patricia Römer“).
4. **Page Subtitle**: der Leitsatz (z. B. „Mit Leichtigkeit und Freude gehe ich durch den Tag“).
5. **Background Image**: das Hero-Bild. Ohne Bild zeigt der Hero einen ruhigen Farbverlauf.
6. Beim Home-Menüpunkt im Reiter **Seitenanzeige** „Seitenüberschrift anzeigen“ auf **Nein** (sonst steht „Home“ über dem Beitrag).
7. Speichern.

Diese Einstellungen stören Ruhepol nicht, Ruhepol liest sie nicht.

## 7. Prüfen, bevor Besucher es sehen

1. Einen versteckten Test-Menüpunkt anlegen (z. B. in einem Menü ohne Modul), der auf die Startseite oder einen Beitrag zeigt.
2. In **Helix – Ruhepol** im Reiter **Menüzuweisung** nur diesen Test-Menüpunkt anhaken und speichern.
3. Den Test-Menüpunkt im Browser aufrufen. Prüfen: Kopf, Menü, Hero, Text, Buttons, Termine-Liste, Formular, Footer mit Logo und Impressum. Auch am Handy.
4. Danach die Menüzuweisung wieder entfernen.

## 8. Cache

**System > Cache leeren** (alles). Danach den Browser mit Strg+F5 neu laden.

## 9. Umschalten

1. **System > Site-Templates-Stile**: beim Stil **Helix – Ruhepol** auf den Stern klicken.
2. Cache leeren, Seite neu laden, Startseite, eine Unterseite, Termine und Kontakt ansehen.
3. Am Handy das Menü (Burger oben rechts) öffnen.

## Zurück zu Ruhepol (bei Problemen)

1. **System > Site-Templates-Stile**: beim Stil **Ruhepol** auf den Stern klicken.
2. Cache leeren.

Das reicht, weil alle Ruhepol-Module, -Einstellungen und Menüpunkte unverändert geblieben sind.
Die Helix-Kopien der Module bleiben liegen und stören Ruhepol nicht. Wer endgültig aufräumen will:
Module mit der Notiz „Kopie für Helix (Ruhepol-Migration)“ löschen und „Ruhepol für Helix“ sowie
Helix Ultimate unter **System > Erweiterungen verwalten** deinstallieren.

Wenn gar nichts mehr geht: Sicherung aus Schritt 1 zurückspielen.

## Hinweise

- **Eigenes CSS**: Anpassungen unter Custom Code > Custom CSS im Helix-Stil gewinnen gegen das Paket,
  wenn sie denselben Selektor nutzen. Das Feld „Before </head>“ bleibt leer.
- **Neue Module** für den Footer kommen in bottom1 bis bottom4, Impressum/Datenschutz in footer2.
- Beiträge selbst werden nicht verändert.
