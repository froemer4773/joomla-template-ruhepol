# Live-Seite auf Helix-Paket 0.4.0 bringen (Bild als Seitenhintergrund)

Bringt das auf DEV erarbeitete Aussehen auf die Live-Seite: Foto fest hinter der ganzen Seite,
milchiger Header, Inhalt in einer milchigen Karte, milchiger Footer, „Über mich“ mit
Weiterlesen-Knopf und Leitsatz. Das Template-Seitige steckt im Paket. Inhalt und
Backend-Einstellungen machst du von Hand, das steht unten.

Voraussetzung: Die Live-Seite läuft schon mit Helix und dem Paket 0.3.x (siehe `ANLEITUNG-PROD.md`).
Plane etwa 20 Minuten ein.

## 1. Sicherung

Vollständige Sicherung (Dateien und Datenbank) machen und prüfen, dass sie fertig ist.

## 2. Hintergrundbild prüfen

Das Paket nimmt das Bild `/images/images/hero.jpg`.

1. **Inhalt > Medien**: Ordner `images` öffnen und prüfen, ob `hero.jpg` dort liegt.
2. Fehlt es, das Yoga-Bild (Schneidersitz) von DEV dort hochladen, gleicher Name.
   Ein anderes Bild geht auch, siehe „Anderes Bild“ unten.

## 3. Paket installieren

1. **System > Erweiterungen installieren**: `file_ruhepol_helix_0.4.0.zip` hochladen (über 0.3.x).
2. Die Module werden dabei nicht noch einmal kopiert, die Helix-Positionen sind ja schon belegt.

## 4. Eigenes CSS im Helix-Stil aufräumen

**System > Site-Templates-Stile > Helix-Stil > Benutzerdefinierter Code > Eigenes CSS**:

- Steht dort ein Block, der mit „TEST (nur DEV)“ beginnt, ihn **löschen**. Alles daraus steckt jetzt im Paket.
- Die Zeile `#sp-title .sp-page-title { padding: 60px 0; background-attachment: scroll; }` kann bleiben, sie stört nicht.
- **Benutzerdefinierter Code > Eigenes JS**: muss leer sein (das alte Testskript für „Über mich“ wird nicht mehr gebraucht).
- Speichern.

Auf **Basic > Logo** die Logo-Höhe auf 80 px (PC) und 64 px (Tablet, Handy) stellen, das passt zum 100-px-Header.

## 5. Beitrag „Über mich“ (Startseite)

**Inhalt > Beiträge**, den Hauptbeitrag der Startseite öffnen (auf DEV: „ÜberMich“).

1. Den Leitsatz als eigenen Absatz direkt unter den ersten Absatz setzen, zum Beispiel
   „Ich strahle nicht für andere, sondern weil die Welt es braucht.“
   Absatz markieren und im Format-Menü **„Zitat“ (Blockquote)** wählen.
2. Cursor hinter den Leitsatz setzen und unten im Editor **„Weiterlesen“** klicken.
   Es erscheint eine rote Linie. Alles darüber ist der Einstieg auf der Startseite,
   alles darunter steht erst auf der ganzen Seite.
3. Speichern.

Tipp: Jedes Zitat in jedem Beitrag sieht so aus. Ein sehr langer Leitsatz bricht um;
dann im Editor eine kleinere Schriftgröße für das Zitat wählen, die hat Vorrang.

## 6. Menüeintrag „Home“

**Menüs > Hauptmenü > Home** öffnen, Reiter **Blog-Layout** bzw. **Optionen**:

- **„Weiterlesen“**: Anzeigen
- **„Weiterlesen mit Titel“**: Verbergen
- Speichern.

## 7. Optional: Rückweg von der ganzen Seite

Auf der ganzen „Über mich“-Seite gibt es außer dem Menü und der Zurück-Taste keinen Rückweg.
Wer das möchte: **Inhalt > Site-Module**, das Modul **Navigationspfad** (Breadcrumbs) der
Helix-Position `breadcrumb` zuweisen, nur auf Beitragsseiten. Auf DEV ist das noch nicht eingerichtet.

## 8. Cache leeren und ansehen

1. **System > Cache leeren** (Joomla-Cache), danach im Browser neu laden (Strg + F5).
2. Prüfen: Startseite am PC und Handy, „Weiterlesen“ öffnen, eine Unterseite (z. B. Termine),
   Footer ganz unten.

## Anderes Bild

Im Eigenen CSS des Stils eine Zeile ergänzen:

```css
:root { --rp-page-bg: url("/images/mein-bild.jpg"); }
```

## Rückweg

- Nur das Aussehen zurück: Paket 0.3.1 wieder installieren (über 0.4.0), Cache leeren.
- Beitrag: Unter **Inhalt > Beiträge > Über mich > Versionen** die Fassung vor der Änderung wiederherstellen.
- Notfalls die Sicherung aus Schritt 1 einspielen.
