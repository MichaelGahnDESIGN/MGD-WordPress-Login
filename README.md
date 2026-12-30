# MGD WordPress Login

Ein richtig schöner Login für WordPress. Du wählst ein Template, passt Farben, Logo und Hintergrund an und siehst das Ergebnis sofort live. Ohne Schriften-Download und ohne fremde Tracker.

> Stand: Version 2.6.4. Getestet mit WordPress 6.x und PHP 8.5.

## Neu in 2.6.0

- Neuer Bereich **Feinschliff**: Schriftfarben für jede Stelle, Felder normal und aktiv (Hintergrund, Rahmen mit Stärke, Art und Farbe), Rahmen der Karte, Häkchen, Button und Meldungen. Alles leer = wie im Layout.
- Farbe, Deckkraft und Unschärfe der Login-Karte greifen jetzt auch dann, wenn dein Theme oder ein anderes Plugin die Login-Seite mitgestaltet.

So geht's: **MGD Tools > Login** öffnen, zu **5 Feinschliff** scrollen, eine Gruppe aufklappen (zum Beispiel „Eingabefelder (aktiv)“), Farbe wählen, rechts in der Vorschau ansehen, **Änderungen speichern**.

## Neu in 2.5.9

- Neuer Baukasten 1.29.1. Wenn jemand Dateien von **MGD Login Pro** verändert, bekommst du nur einen Hinweis in der Plugin-Liste und eine E-Mail. Pro bleibt an.
- Die Theme-Karte in **MGD Tools** zeigt dein aktives Theme wieder richtig an.

## Neu in 2.5.8

- Wenn du **MGD Login Pro** hast, wird es beim „Konto verbinden“ jetzt mit bestätigt. Erst dann bekommt es seine Updates.
- Die Lizenz-Seite unter **MGD Tools** ist übersichtlicher und zeigt Login Pro richtig an.

## Neu in 2.5.7

- Wenn du **MGD Login Pro** hast, bekommt es jetzt seine Updates direkt von theme.michael-gahn.de. Dafür brauchst du nur dein verbundenes Konto, kein extra Schlüssel.
- Die MGD-Seiten sind im Hell- und Dunkelmodus besser lesbar.

## Neu in 2.5.6

- Neue Seite **MGD Tools > Konfiguration**: Aussehen deines Logins als Datei sichern und wieder einspielen.
- Vor dem Einspielen siehst du, was sich ändert, und nimmst jede Änderung einzeln an. Mit einem Snapshot (gesicherter alter Stand) kommst du zurück.
- Nicht in der Datei: Titel, Untertitel, Fußzeile, eigenes CSS, Bilder und die Regler für Deckkraft, Rundung, Unschärfe, Kartenbreite und Abdunkeln.

## Was kann das Plugin?

- 8 kostenlose Layouts, jedes sieht anders aus und hat eigene Effekte
- Effekte frei wählbar: Partikel, Lichtkegel, Effekt auf der Karte, Position der Karte
- Eigene Farben, eigenes Logo, eigenes Hintergrundbild
- Live-Vorschau im Backend (Desktop, Tablet, Handy)
- Eigene Texte (Überschrift, Text darunter, Fußzeile)
- Animationen ein- und ausschaltbar, Tempo einstellbar
- Wer in seinem Gerät „Bewegung reduzieren“ aktiviert hat, sieht keine Animation
- Kontrast-Warnung, wenn Text schwer lesbar wäre
- Später: kostenpflichtige Pro-Templates von [theme.michael-gahn.de](https://theme.michael-gahn.de)

## Die 8 Layouts

| Layout | So sieht es aus | Effekte ab Werk |
|---|---|---|
| Nordlicht | dunkel, tanzende Polarlicht-Bänder über Bergen | Sterne, Glanz auf der Karte |
| Milchglas | hell, glänzende 3D-Kugeln hinter Glas | Seifenblasen, Karte neigt sich zur Maus |
| Neon Grid | Synthwave-Sonne über laufendem Raster | kreisender Leuchtrand um die Karte |
| Minimal Clean | ruhig, Punktraster, Karte links, großer Titel rechts | Lichtkegel folgt der Maus |
| Split Screen | links Markenfläche mit fließendem Verlauf, rechts Formular | Glühwürmchen |
| Partikel-Netz | dunkel, Punktenetz reagiert auf die Maus | Netz, Lichtkegel, Karte in 3D |
| Sunset | Abendhimmel, Sonne über Hügeln | Glühwürmchen, Glanz auf der Karte |
| Kosmos | Weltall mit Planet, Formular im Glas-Panel rechts | Sternenflug |

## Effekte selbst wählen

Unter **MGD Login → 6 Animation und Effekte**:

1. **Partikel:** Keine, Sterne, Schnee, Glühwürmchen, Seifenblasen, Punktenetz, Sternenflug oder Konfetti.
2. **Menge der Partikel:** 10 bis 200 Prozent. Weniger ist ruhiger und schont ältere Geräte.
3. **Lichtkegel folgt der Maus:** an oder aus.
4. **Effekt auf der Karte:** keiner, 3D-Neigung zur Maus, kreisender Leuchtrand oder Glanz-Streifen.
5. **Position der Karte:** Mitte, links oder rechts (nur auf großen Bildschirmen).

„Wie das Layout“ heißt: so, wie das Layout es vorsieht.

## Installation (Schritt für Schritt)

1. ZIP-Datei `mgd-wordpress-login-1.8.1.zip` aus den [Releases](https://github.com/MichaelGahnDESIGN/MGD-WordPress-Login/releases) laden.
2. In WordPress: **Plugins → Installieren → Plugin hochladen**.
3. ZIP auswählen, **Installieren**, dann **Aktivieren**.
4. Links im Menü erscheint **MGD Login**. Dort geht es los.

## So benutzt du es

1. **Template wählen**: Klick auf eine Karte. Rechts siehst du sofort die Vorschau.
2. **Farben**: Leer lassen heißt „Farbe des Templates“. Nur ändern, was du willst.
3. **Logo und Hintergrund**: Bild aus der Mediathek wählen. Ohne Logo steht der Name deiner Website da. Beim Hintergrundbild wählst Du, wie es gezeigt wird (Ausschnitt, ganz zeigen, strecken, wiederholen, Originalgröße) und welcher Teil sichtbar bleibt (Mitte, Rand oder Ecke).
4. **Karte und Schrift**: Rundung, Deckkraft, Glas-Unschärfe, Breite.
5. **Texte**: Zum Beispiel „Willkommen zurück“.
6. **Speichern** nicht vergessen. Erst dann sehen es alle auf der echten Login-Seite.

Mit **Login-Seite öffnen** (oben) prüfst du das Ergebnis auf `wp-login.php`.

Wenn etwas komisch aussieht: Button **Farben und Maße auf Template-Standard** drücken und speichern.

## Wo wirkt das Design?

Auf allen Standard-Seiten von WordPress: Anmelden, Passwort vergessen, Passwort zurücksetzen, Registrieren. Es ändert nur das Aussehen. Die Anmeldung selbst bleibt die von WordPress.

## Updates

So bekommst du neue Versionen:

1. WordPress fragt alle paar Stunden bei theme.michael-gahn.de nach, ob es eine neue Version gibt.
2. Gibt es eine, steht sie wie gewohnt unter **Dashboard → Aktualisierungen** und bei **Plugins**.
3. Du klickst selbst auf **Jetzt aktualisieren**. Automatisch passiert nichts.
4. Vor dem Einspielen prüft das Plugin die Datei mit einer Prüfsumme (einem digitalen Fingerabdruck). Passt sie nicht, wird **nichts** installiert.

Gut zu wissen:

- Die ZIP-Datei kommt von GitHub, der Fingerabdruck von theme.michael-gahn.de. Beides muss zusammenpassen.
- Ist theme.michael-gahn.de mal nicht erreichbar, siehst du einfach kein Update. Deine Seite und der Login laufen normal weiter.
- Den Update-Stand siehst du auch unter **MGD Login → Info und Updates**.
- Ein ZIP selbst hochladen (Plugins → Installieren → Plugin hochladen) geht weiterhin.
- Ein Download-Link zu einer älteren Version auf GitHub wird bei aktivem Plugin abgelehnt. Ältere Versionen spielst du über **Plugin hochladen** ein.
- Unter „MGD Tools“ kannst Du das Plugin mit einem Klick aktivieren oder deaktivieren. Dort siehst Du auch die Lizenz (Free oder Pro, gültig oder nicht).
- Ab Version 1.7.0 laufen Updates über den gemeinsamen MGD-Baukasten. Beim Löschen des Plugins meldet es sich bei theme.michael-gahn.de ab.

## Datenschutz

- Keine externen Schriften, keine CDN-Skripte, keine fremden Tracker
- Alles läuft lokal von deinem Server
- Nur für Updates fragt WordPress bei theme.michael-gahn.de und GitHub an. Dabei sehen die Server die Adresse (IP) deines Servers.
- Automatische Updates sind ab Werk aus. Nur wenn du sie einschaltest, meldet sich das Plugin höchstens einmal am Tag bei theme.michael-gahn.de (Plugin, Version, Shopsystem, Domain, zufällige ID).
- So schaltest du das ab: **MGD Login → Info und Updates** öffnen, bei **Automatische Updates** den Haken entfernen und **Speichern** klicken. Der Eintrag auf theme.michael-gahn.de wird dann gelöscht. Das Plugin funktioniert genauso weiter.
- Beim Löschen des Plugins bleiben Einstellungen erhalten, außer du hakst „Einstellungen beim Löschen entfernen“ an

## Eigene Templates oder Pro-Templates (für Entwickler)

Siehe [docs/PRO-TEMPLATES.md](docs/PRO-TEMPLATES.md). Kurz: Ein Zusatz-Plugin trägt Templates per Filter `mgd_login_templates` ein und schaltet sie per `mgd_login_pro_unlocked` frei.

## Entwickeln

```bash
php tests/settings.php           # schneller Test ohne WordPress
php tests/kit.php                # Test Baukasten und Update-Datei
php tests/install.php            # Test Automatische Updates (Free-Lizenz)
python3 scripts/build-package.py # ZIP bauen nach artifacts/
```

<!-- MGD-RELATED:START -->
## Skill-Empfehlungen

## Verwandte MGD Projekte

<details><summary>Alle MGD-Skills und Werkzeuge anzeigen</summary>

| Projekt | Befehl | Wofür |
|---|---|---|
| [MGD_Todo_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Todo_SKILL) | `/todo` | Aufgabenliste in einer HTML-Datei, dazu /board, /wissen, /fragenkatalog, /prozesse |
| [MGD_DEV_SKILL](https://github.com/MichaelGahnDESIGN/MGD_DEV_SKILL) | `/dev` | Release, Sync, Backup, Cleanup, Tests und Wissensdokumentation |
| [MGD_Autopilot_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Autopilot_SKILL) | `/autopilot` | Projektziele sicher unbeaufsichtigt abarbeiten |
| [MGD_Backup_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Backup_SKILL) | `/backup` | Backups lokal, NAS und Cloud mit Prüfsummen |
| [MGD_AI-Thread](https://github.com/MichaelGahnDESIGN/MGD_AI-Thread) | `/thread` | Ehrliche Übergabe, bevor das Kontextfenster voll ist |
| [MGD_ProjectClean_SKILL](https://github.com/MichaelGahnDESIGN/MGD_ProjectClean_SKILL) | `/projectclean` | Abschluss und Aufräumen: Version, Tests, Commit, Doku, Backup |
| [MGD_Living-Documentation](https://github.com/MichaelGahnDESIGN/MGD_Living-Documentation) | `/doku` | Lebendige Dokumentation: keine Entscheidung geht verloren |
| [MGD_BugReport_SKILL](https://github.com/MichaelGahnDESIGN/MGD_BugReport_SKILL) | `/bugreport` | Handbuch für Bug-Reports, Feedback und QA in Apps |
| [MGD_AI-PlayTest_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-PlayTest_SKILL) | `/playtest` | Test aus Nutzerperspektive für KI-gebaute Funktionen |
| [MGD_AI-Testaccount_SKILL](https://github.com/MichaelGahnDESIGN/MGD_AI-Testaccount_SKILL) | `/testaccount` | Testkonten per Plus-Adresse mit klaren Sicherheitsregeln |
| [MGD_Software-Updater_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Software-Updater_SKILL) | `/software-updater` | Update-Systeme planen und umsetzen |
| [MGD_Divi5-Dev_SKILL](https://github.com/MichaelGahnDESIGN/MGD_Divi5-Dev_SKILL) | `/divi` | WordPress und Divi 5: Animationen, Plugins, Child-Themes |
| [MGD_JTL-OPC_SKILL](https://github.com/MichaelGahnDESIGN/MGD_JTL-OPC_SKILL) | `/jtl-opc` | JTL-Shop-5-Seiten im OnPage Composer automatisch befüllen |
| [MGD-SEO](https://github.com/MichaelGahnDESIGN/MGD-SEO) | `/seo` | SEO-Skill mit lokalem Prüfkern |
| [MGD-Motion-Graphics-Video-Skill](https://github.com/MichaelGahnDESIGN/MGD-Motion-Graphics-Video-Skill) | `/mgd-video` | Reels, YouTube, Werbefilme und Animationen |
| [MGD-Foundry-VTT_Skill](https://github.com/MichaelGahnDESIGN/MGD-Foundry-VTT_Skill) | `/vttl-notizbuch` | Foundry VTT und D&D-Notizbücher |
| [MGD_AI-Basic-Projektordner_TOOL](https://github.com/MichaelGahnDESIGN/MGD_AI-Basic-Projektordner_TOOL) | `Vorlage` | Projektordner für ChatGPT Codex, Cowork und Claude Code |
| [MGD_Docker_Projektbuilder](https://github.com/MichaelGahnDESIGN/MGD_Docker_Projektbuilder) | `Generator` | Docker-Plattform-Gerüste aus sechs Fragen |
| [MGD_Claude-Codex_MCP](https://github.com/MichaelGahnDESIGN/MGD_Claude-Codex_MCP) | `MCP` | Lokales MCP für Aufgaben, Chat und Übergaben zwischen KI-Agenten |

</details>

Mit `/skill-update` (im Todo-Skill) holst du alle lokal installierten MGD-Skills auf den neuesten Stand.
<!-- MGD-RELATED:END -->

Alle MGD-Plugins für WordPress, Shopware, JTL und Shopify findest du im Katalog: [theme.michael-gahn.de/plugins](https://theme.michael-gahn.de/plugins).

<!-- MGD-USAGE-SUPPORT:START -->
> [!CAUTION]
> **Nutzung auf eigene Gefahr**
>
> Die Nutzung dieses Projekts erfolgt auf eigene Verantwortung. Prüfe Funktionen, Anleitungen und Ergebnisse für deinen konkreten Einsatzzweck und sichere betroffene Daten vor Änderungen. Tests und Beispiele können nicht alle Systemumgebungen und Anwendungsfälle abdecken.

> [!TIP]
> **Support durch Michael Gahn DESIGN**
>
> Unterstützung bei Einrichtung, individuellen Anpassungen und Fehleranalyse erhältst du bei [Michael Gahn DESIGN](https://michael-gahn.de/kontakt/) oder per E-Mail an [Anfrage@Michael-Gahn.de](mailto:Anfrage@Michael-Gahn.de). Der Support kann kostenpflichtig sein; Umfang und Kosten werden vorab abgestimmt.
<!-- MGD-USAGE-SUPPORT:END -->

<!-- MGD-LEGAL -->
---

## Lizenz

Dieses Plugin steht unter der [GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html). Den vollständigen Text enthält die Datei [LICENSE](LICENSE).

## Impressum

**Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de

Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz:  
Ust-ID: DE288143343

Wir sind zur Teilnahme an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle weder verpflichtet noch bereit.

**Redaktionell verantwortlich:**

Michael Gahn DESIGN  
Michael Gahn  
Dr.-Theodor-Brugsch Str. 12  
08529 Plauen  
Sachsen  
Deutschland

Tel.: +49 (0) 151 59156639  
E-Mail: Anfrage@Michael-Gahn.de
<!-- /MGD-LEGAL -->


## Lizenzvertrag und Dienste

Lizenz: GPL-2.0-or-later, siehe `LICENSE`. Hinweise zu Marke, Namensnennung und dem offiziellen Update-Service: `MGD-HINWEISE.md`. Updates und Support gibt es optional über ein Konto auf https://theme.michael-gahn.de (Bedingungen: /nutzungsbedingungen). Ohne Konto läuft das Produkt weiter.

_Keine Rechtsberatung._
