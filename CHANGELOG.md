# Änderungen

## [2.6.4] - 2026-12-30

- Baukasten 1.37.0: Updates kommen jetzt direkt von theme.michael-gahn.de. Automatische Updates sind aus, bis du sie mit deinem Konto einschaltest. Von Hand aktualisieren geht immer ohne Konto.

## [2.6.3] - 2026-12-25

- Neu: Baukasten 1.34.0: Updates tragen jetzt ein digitales Wasserzeichen, damit Originaldateien erkennbar bleiben. Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.6.2] - 2026-12-24

- Neu: Baukasten 1.33.0: Die freiwillige Integritätsmeldung sendet nur noch einen Gesamt-Wert der Programmdateien (keine Dateinamen). Neu: Hinweise zu Lizenz und Diensten (MGD-HINWEISE.md). Dein Plugin läuft wie bisher ohne Konto weiter.

## [2.6.1] - 2026-12-16

- Neu: Einmal am Tag wird geprüft, ob die Dateien des Plugins noch dem Original entsprechen. Weicht etwas ab, bekommst du einen Hinweis im Admin und eine E-Mail. Es wird nichts abgeschaltet. Baukasten 1.32.0.

## [2.6.0] - 2026-12-16

- Neu: Bereich „Feinschliff“ für alle Layouts, auch Pro. Schriftfarben getrennt (Titel, Text, Beschriftungen, Feldtext, Platzhalter, Links, Fußzeile), Eingabefelder normal und aktiv (Hintergrund, Rahmen mit Stärke, Art und Farbe), Rahmen und Schatten der Karte, Häkchen, Button normal und bei Maus darüber, Meldungen. Einklappbare Gruppen, leer = wie im Layout, je Gruppe zurücksetzen.
- Behoben: Farbe, Deckkraft und Unschärfe der Login-Karte hatten keine Wirkung, wenn ein Theme oder ein anderes Plugin das Anmeldeformular mitgestaltet (Karte blieb weiß, Schrift darauf unsichtbar).
- Behoben: Deckkraft und Unschärfe wirkten bei „Split Screen“ und „Kosmos“ am Desktop nicht.
- Behoben: Lange Website-Namen brachen mitten im Wort um, jetzt mit Trennstrich.
- Behoben: Die Kontrast-Warnung in den Einstellungen war im Dunkelmodus nicht lesbar.
- Wichtig nur für Fortgeschrittene: Selbst eingestellte Karten-Werte, die Textfarbe und Feinschliff-Werte gelten mit `!important`. Wer sie per eigenem CSS überschreiben will, schreibt dort auch `!important`.

## [2.5.9] - 2026-12-15

- Neu: Baukasten 1.29.1. Veränderte Dateien eines Pro-Plugins lösen nur einen Hinweis aus (Plugin-Liste + E-Mail an den Admin), Pro bleibt an. Damit kann MGD Login Pro 0.4.4 den Tagescheck nutzen.
- Behoben: Die Theme-Karte in MGD Tools zeigte nach 15 Minuten „Für deine Website“ statt „Aktives Theme“.
- Behoben: Umschalter Hell/Dunkel sieht auch neben Plugins mit älterem Baukasten richtig aus.

## [2.5.8] - 2026-12-14

- Behoben: „Konto verbinden“ bestätigt jetzt auch MGD Login Pro. Vorher bekam es danach keine Updates.
- Behoben: Die Lizenz-Seite zeigte bei Login „Keine Pro-Version“, obwohl es Login Pro gibt.
- Neu: Die Lizenz-Seite ist übersichtlicher. Neuer Baukasten 1.26.8.

## [2.5.7] - 2026-12-14

- Neu: MGD Login Pro bekommt seine Updates jetzt direkt von theme.michael-gahn.de (privater Download mit dem Schlüssel deiner Installation).
- Behoben: MGD-Seiten waren im Hell- und Dunkelmodus teils schwer lesbar.
- Neuer Baukasten 1.26.6.

## [2.5.6] - 2026-12-13

- Neu: Unter MGD Tools gibt es jetzt die Seite "Konfiguration". Du kannst das Aussehen deines Logins (Layout, Farben, Schrift, Effekte) als Datei sichern und wieder einspielen. Vor dem Einspielen siehst du, was sich ändert, und kannst jede Änderung einzeln annehmen. Der alte Stand wird als Snapshot gesichert (die letzten 10).
- Nicht in der Datei: Titel, Untertitel, Fußzeile, eigenes CSS, Bilder, "Daten beim Löschen entfernen" und die Regler für Deckkraft, Rundung, Unschärfe, Kartenbreite und Abdunkeln. Lizenzschlüssel und Zugangsdaten sind nie drin.
- Neuer Baukasten 1.26.1.

## [2.5.5] - 2026-12-13

- Neuer Baukasten 1.25.0: Wenn der Lizenzserver mal nicht erreichbar ist, bleibt Pro jetzt 7 Tage lang an (vorher 2 Tage). Danach läuft das Plugin mit den Free-Funktionen weiter.
- Klarere Hinweise im Lizenzmenü, zum Beispiel bei zu vielen Domains.

## [2.5.4] - 2026-12-13

- Neues Design für MGD Tools: Das Menü hat jetzt Gruppen, die Lizenz-Seite ist übersichtlicher (Baukasten 1.24.0).
- "Pro buchen" erscheint nur noch, wenn du kein Pro hast. Mit Pro steht dort "Konto verwalten".
- Neuer Kasten "MGD Tools" unter Dashboard > Aktualisierungen: nach MGD-Updates suchen und die Seite mit einem Klick im Lizenzsystem eintragen.

## [2.5.3] - 2026-12-04

- Neuer Baukasten 1.22.5.
- Hinweis „Kein Bild“ besser lesbar, kein seitliches Schieben auf sehr schmalen Handys.

## [2.5.2] - 2026-12-03

- Einheitlicher Seitenkopf mit Umschalter Automatisch/Hell/Dunkel.
- Farben in Schwarz, Weiß und Rot, neues Icon.
- Neuer Baukasten 1.22.3.

## [2.5.1] - 2026-12-03

- Eigene Primärfarbe aus MGD Tools jetzt auch auf Knöpfen, Schildern und Links, im Dunkel-Modus automatisch gut lesbar.
- Ruhigeres MGD-Design: Kopfzeile dezent Anthrazit zu rötlich, keine farbigen Streifen links, keine Punkt-Ketten, Katalog ohne Karte in Karte (Baukasten 1.21.9).

## [2.5.0] - 2026-12-03

- Einheitliches MGD-Design mit Hell/Dunkel und Umschalter, Konto-Karte ganz oben (Baukasten 1.21.6).

## [2.4.1] - 2026-12-03

- Konto verbinden klappt auch mit Sicherheits-Plugins, die die REST-Schnittstelle sperren (Baukasten 1.20.2).

## [2.4.0] - 2026-12-01

- MGD Tools: Konto-Karte, Website mit dem Konto auf theme.michael-gahn.de verbinden und trennen (Baukasten 1.19.0).

## [2.3.0] - 2026-11-28

- MGD Tools: Lizenz-Status-Karte mit Schlüssel kopieren, Aktualisieren-Knopf, ein gemeinsamer Hinweis (Baukasten 1.18.0).

## [2.2.0] - 2026-11-27

- MGD Tools immer farbig hervorgehoben, neue Einstellung Primärfarbe für alle MGD-Plugins (Baukasten 1.17.0).

## [2.1.4] - 2026-11-26

- MGD Tools: inaktive MGD-Plugins in der Übersicht, alle Karten in Weitere Plugins (Baukasten 1.16.1).

## [2.1.3] - 2026-11-26

- MGD Tools: Plugins an- und abschalten, Lizenz je Plugin.
- Neuer Baukasten 1.16.0.

## [2.1.1] - 2026-11-25

- Gemeinsame Verwaltung unter MGD Tools, einheitliche Darstellung, Icons.
- Umbau auf **MGD Tools**: Die Einstellungen stehen jetzt unter dem gemeinsamen Menüpunkt „MGD Tools“. Das eigene Menü „MGD Login“ und die eigene Seite „Info und Updates“ sind weg. Die Seiten-Adresse `mgd-login-settings` bleibt gleich
- Neuer Baukasten 1.15.0 (Übersicht und Updates, Weitere Plugins, Lizenz zentral, Farbwähler)
- Plugin heißt jetzt „MGD Login“. Neuer Plugin-Kopf, Icons 128 und 256
- Farbfelder nutzen den MGD Farbwähler. „Leer = Standard vom Layout“ funktioniert wie bisher
- Deine Einstellungen bleiben erhalten

## 1.8.1

- Neu: Das Hintergrundbild lässt sich einstellen. „Hintergrundbild zeigen als“: Ausschnitt (wie bisher), ganz zeigen, strecken, wiederholen oder Originalgröße
- Neu: „Ausrichtung des Bildes“ (Mitte, oben, unten, links, rechts und die vier Ecken). Das gilt für alle 8 Layouts
- Bisherige Seiten sehen gleich aus, denn der Standard ist weiter „Ausschnitt“ und „Mitte“. Deine Einstellungen bleiben erhalten

## 1.8.0

- Aufräum-Version: Der alte Update-Code, die alte Anmeldung der Installation und alte Hilfsdateien sind gelöscht. Das alles macht seit 1.7.0 der gemeinsame MGD-Baukasten
- Baukasten auf den neuesten Stand gebracht. Der Knopf „Installieren“ bei „Weitere Plugins“ wird jetzt vom Baukasten selbst angemeldet
- Neuer Test `php tests/kit.php` ersetzt den alten Update-Test
- Keine Änderung an der Login-Seite. Deine Einstellungen bleiben erhalten

## 1.7.1

- Neue Ansicht **Weitere Plugins** auf der Seite **MGD Login → Info und Updates**: große Karten mit Bildern, Kategorien, Suche, Filter und ein Fenster mit Details
- Mit dem Knopf „Installieren“ kannst Du ein anderes MGD-Plugin direkt installieren. Es wird dabei nicht eingeschaltet
- Die alte Seite „Weitere Plugins“ ist jetzt ganz entfernt (Dateien gelöscht)
- Keine Änderung an der Login-Seite. Deine Einstellungen bleiben erhalten

## 1.7.0

- Umstellung auf den gemeinsamen MGD-Baukasten: Updates von theme.michael-gahn.de mit Prüfsumme, Anmeldung der Installation, Liste „Weitere Plugins“
- Neue Seite **MGD Login → Info und Updates** mit Version, Update-Stand, weiteren Plugins und dem Schalter „Installation melden“
- Der Schalter „Installation melden“ ist von der Einstellungsseite auf die Seite „Info und Updates“ umgezogen
- Beim Löschen des Plugins meldet es sich bei theme.michael-gahn.de ab
- Alte Update-Prüfung und alte Seite „Weitere Plugins“ sind abgeschaltet. Alte Zwischenspeicher werden einmal aufgeräumt
- Keine Änderung am Aussehen der Login-Seite. Deine Einstellungen bleiben erhalten

## 1.6.0

- 8 Layouts, alle überarbeitet und deutlich unterschiedlicher: Nordlicht (neu gestaltet), Milchglas, Neon Grid, Minimal Clean, Split Screen, Partikel-Netz, Sunset und neu **Kosmos**
- Neue Effekte, frei wählbar: Partikel (Sterne, Schnee, Glühwürmchen, Seifenblasen, Punktenetz, Sternenflug, Konfetti), Menge der Partikel, Lichtkegel folgt der Maus, Karten-Effekt (3D-Neigung, kreisender Leuchtrand, Glanz-Streifen), Position der Karte (Mitte, links, rechts)
- Minimal Clean und Kosmos zeigen auf großen Bildschirmen einen großen Titel neben der Karte
- Alle Effekte laufen lokal, ohne fremde Dateien. Bei „Bewegung reduzieren“ oder ausgeschalteter Animation steht alles still

## 1.5.0

- Neu: Das Plugin meldet sich höchstens einmal am Tag bei theme.michael-gahn.de. Gesendet werden nur Plugin-Name, Version, Shopsystem, Domain und eine zufällige Installations-ID
- Der Schalter ist ab Werk an und jederzeit abschaltbar unter **MGD Login → Installation melden**. Beim Abschalten wird der Eintrag auf theme.michael-gahn.de gelöscht
- Das Plugin funktioniert immer voll weiter, auch ohne die Plattform oder mit ausgeschaltetem Schalter
- Neue Datei `readme.txt` mit Kurzbeschreibung
- Neue Tests (`php tests/install.php`)

## 1.4.0

- Versionsnummer an die anderen MGD Themes und Plugins angeglichen (fertige Version, keine Vorabversion)
- Keine Änderung an Funktionen oder Aussehen

## 0.1.5 (Vorabversion)

- Abstand oben: Auf kleineren Bildschirmen ist die Seite beim Öffnen nach unten gesprungen (WordPress setzt den Cursor ins Namensfeld). Jetzt bleibt die Seite oben und das Logo ist sichtbar. Der Cursor steht trotzdem im Feld

## 0.1.4 (Vorabversion)

- Logo: „Logo-Höhe“ wirkt jetzt auch bei breiten Logos. Das Logo darf dafür breiter als die Karte sein (höchstens 480 Pixel, auf dem Handy so breit wie der Bildschirm)
- Logo: SVG-Logos (Vektorgrafiken) werden richtig eingepasst
- Logo-Auswahl im Backend: Graues Karo-Muster statt weißem, damit auch weiße Logos sichtbar sind
- Neu: dezente Logo-Animation (leichtes Schweben und ab und zu ein Glanz). Aus, wenn Animationen aus sind oder im Gerät „Bewegung reduzieren“ an ist
- Abstand oben: Die Login-Box rutscht nicht mehr über den oberen Rand
- Hinweis im Backend, wenn ein anderes Login-Design-Plugin aktiv ist (zum Beispiel Login Designer)

## 0.1.3 (Vorabversion)

- Repariert: Die Dateien in der ZIP-Datei haben jetzt die richtigen Leserechte. Vorher konnte der Webserver nach dem Entpacken von Hand (zum Beispiel per SSH) die Design-Dateien nicht ausliefern
- Installation über „Plugin hochladen“ in WordPress war nicht betroffen
- Keine Änderung an Funktionen oder Aussehen

## 0.1.2 (Vorabversion)

- Neuer Update-Weg wie bei den anderen MGD Plugins: Die neue Version und ihr Fingerabdruck (SHA-256) kommen von theme.michael-gahn.de, die ZIP-Datei aus dem GitHub-Release
- Vor dem Einspielen wird die ZIP-Datei geprüft. Passt der Fingerabdruck nicht, wird nichts installiert
- Downloads nur über HTTPS und nur von GitHub-Adressen
- Keine automatischen Updates, du klickst selbst
- Ist theme.michael-gahn.de nicht erreichbar, wird einfach kein Update angezeigt
- Die alte Update-Prüfung direkt über GitHub ist für dieses Plugin abgeschaltet
- Neue Tests für den Update-Weg (`php tests/updater.php`)

## 0.1.1 (Vorabversion)

- Aufgeräumt: zwei übrig gebliebene Hilfsdateien vom Netzlaufwerk aus dem Projekt entfernt
- Keine Änderung an Funktionen oder Aussehen

## 0.1.0 (Vorabversion)

- Erste Version
- 7 kostenlose Templates: Aurora, Milchglas, Neon Grid, Minimal Clean, Split Screen, Partikel-Netz, Sunset
- Einstellungsseite mit Template-Galerie und Live-Vorschau
- Farben, Logo, Hintergrundbild, Schrift, Texte, Animationen, eigenes CSS
- Kontrast-Warnung und Rücksicht auf „Bewegung reduzieren“
- Schalter für spätere Pro-Templates (`mgd_login_templates`, `mgd_login_pro_unlocked`)
- MGD Update-Prüfung und Plugin-Kollektion wie bei den anderen MGD Plugins
