# Teamvergleich (Team comparison)

[![GitHub release](https://img.shields.io/github/release/henshingly/lmo-teamvergleich?include_prereleases=&sort=semver&color=blue)](https://github.com/henshingly/lmo-teamvergleich/releases/)
[![download-badge](https://img.shields.io/github/downloads/henshingly/lmo-teamvergleich/total.svg?style=flat-square "Download status")](https://github.com/henshingly/lmo-teamvergleich/releases/latest "Download status")
[![Donate](https://img.shields.io/badge/-Buy%20me%20a%20coffee-brown.svg)](https://paypal.me/LMOforum)

## Deutsch

Das Addon **Teamvergleich** zeigt bei jeder Partie ein kleines Symbol. Ein Klick öffnet ein Overlay (alternativ Popup-Fenster oder neuer Tab) mit den bisherigen Begegnungen der beiden Mannschaften (auch aus dem Ligenarchiv), der Tabellenposition, den nächsten Spielen und einer Gesamtbilanz. Die Ausgabe gibt es als HTML-Seite oder als PDF (auch dort mit den bisherigen Begegnungen je Liga).

Ursprünglich von HT (2004), jetzt für PHP 8.2 bis 8.4 und den aktuellen [LMO](https://github.com/henshingly/lmo_php8) überarbeitet.

### Systemvoraussetzung

- [LMO](https://github.com/henshingly/lmo_php8) **ab Version 4.2.0** (enthält die Anbindung für das Addon, siehe Changelog unter "Teamvergleich-Addon"; ältere Versionen nicht)
- PHP 8.2 oder neuer
- PHP-Erweiterungen wie beim LMO (`mbstring`, `session`, `json`); für das PDF zusätzlich `iconv`, optional `gd`, `zlib`, `bcmath` (siehe PDF-Addon)

### Installation

1. Kopiere den Inhalt des Ordners `lmo/` in das Hauptverzeichnis Deines LMO. Das Addon ersetzt **keine** Kerndateien mehr.
2. Öffne im Adminbereich den Menüpunkt **Team Vergleich**. Die Übersicht zeigt alle Ligen und ob sie eingerichtet sind. Mit *Einrichten* bzw. *Bearbeiten* stellst Du Template, Modus (HTML oder PDF), Symbole und optional das Ligenarchiv ein, *Löschen* entfernt die Einstellungen. Ligen in Unterordnern (z. B. nach dem Saisonende verschobene Ligen) werden mit aufgelistet, als Archivordner kannst Du einen oder mehrere Ordner auf allen Ebenen wählen (Mehrfachauswahl mit Strg-Klick). In der `.stats` steht dann nur noch `archiv="1bundesliga,2bundesliga"` und `sortdirection=`; beim Aufruf werden die Ordner nach `*.l98` durchsucht, neue Saisons werden also automatisch berücksichtigt. Die Ligen werden nach dem Datum ihrer Spiele sortiert (nicht nach dem Dateinamen), neueste oder älteste zuerst. Ältere `.stats` mit einzeln aufgelisteten Ligen (`liga2=…`) funktionieren weiter. Der Ordner `dfb/` (Schlüsselligen für das DFB-Format) wird ausgelassen. Wird eine eingerichtete Liga später in einen Unterordner verschoben, findet der Teamvergleich die Einstellungen weiterhin über den Dateinamen.
3. Aktiviere den Teamvergleich bei der Liga unter *Bearbeiten → Grundeinstellungen → Anzeigen/Darstellung → Verlinkungen → Team Vergleich*. Neue Ligen haben ihn bereits aktiv.

Bereits vorhandene `.stats`-Dateien und Templates aus Version 1.x funktionieren weiter. Eigene Templates sollten als vollständige HTML-Seiten aufgebaut sein; zusätzlich steht der Platzhalter `<!--Lang-->` für den Sprachcode zur Verfügung.

### Die Dateien

| Datei | Ordner | Zweck |
|---|---|---|
| `stats.php` | `addon/stats/` | Aufruf des Fensters (`stats.php?a=<Team A>&b=<Team B>&c=<Liga>`) |
| `stats_view.php`, `stats_viewp.php` | `addon/stats/` | Ausgabe als HTML und als PDF |
| `functions.php` | `addon/stats/` | Gemeinsame Funktionen und Datenermittlung |
| `createstats.php` | `addon/stats/` | Adminseite zum Erstellen der `.stats`-Datei |
| `lmo-*.inc.php` | `addon/stats/` | Einbindung in Spielplan, Ergebnisse, KO-Runde und Tippspiel |
| `classes/pdf/` | `addon/classlib/` | PDF-Bibliothek [R&OS pdf-php](https://github.com/rospdf/pdf-php) 0.12.67, auf das Nötige gekürzt (`Cpdf.php`, `Cezpdf.php`, `include/TTF*.php`, Schriften `Helvetica.afm`, `Helvetica-Bold.afm`). Zusammen mit dem [PDF-Addon](https://github.com/henshingly/lmo-pdf-addon) oder dem Vereinsplan gilt deren vollständiger Ordner, die Dateien sind kompatibel |
| `*.tpl.php` | `template/stats/` | Templates `modern` (Standard), `standard`, `bigsymbol`, `komplett`, `yellow` |
| `cfg.txt` | `config/stats/` | Anzeige (`anzeige=overlay|window|tab`), Breite und Höhe; im Admin unter *Allgemeine Einstellungen* |
| `<Liga>.stats` | `config/stats/` | Einstellungen je Liga (wird im Admin erstellt) |

### Einstellungen je Liga

Modus (HTML/PDF), Template, Platzhalter für nicht gespielte Partien (`tordummy`), Spieltage zurück/vor für die Anzeige der nächsten Spiele, Links zu PDF, Notizen und Spielberichten sowie die Symbole.

### Sprachen

Die Sprachdateien liegen in `lmo/lang/stats/`. Deutsch und Englisch sind vollständig und geprüft. **Diese Sprachdateien wurden von einer KI übersetzt und können Fehler enthalten:** Bosanski, Cestina, Hrvatski, Magyar, Romanian und Slovenskega. In Espanol, Francais, Italiano, Nederlands, Norsk und Portugues gilt das für die später ergänzten Texte (Einrichtungsseite, Besonderheiten). Korrekturen sind willkommen.

### Änderungen gegenüber Version 1.6

- PHP 8.2 bis 8.4: keine Fehler durch leere Zahlenwerte, nicht gesetzte Variablen und nicht deklarierte Eigenschaften; PSR-12, LF-Zeilenenden
- Keine Kerndateien mehr im Paket: Die Anbindung ist im LMO selbst enthalten und nur aktiv, wenn das Addon vorhanden ist
- Sicherheit: Teamnamen, Notizen und Spielbericht-Adressen werden maskiert, die Ligaangabe wird geprüft, die `.stats`-Datei wird nur für vorhandene Ligen geschrieben
- Der PDF-Link in der HTML-Ansicht funktioniert wieder (`stats.php?...&pdf=1`)
- Neue, responsive Templates mit hellem und dunklem Farbschema; neues Standard-Template `modern` (Kartenlayout, Bilanzbalken, Sieger hervorgehoben)
- Der Vergleich öffnet standardmäßig als Overlay auf der Seite (ohne Popup-Blocker, auch mobil); alternativ Popup-Fenster oder neuer Tab, einstellbar im Admin unter *Allgemeine Einstellungen*. Ohne JavaScript funktioniert der Link als normaler Link
- PDF mit UTF-8 (Umlaute), die PDF-Bibliothek wird vom Addon selbst geladen, ohne die `classlib/ini.php` zu ersetzen; sie ist auf das Nötige gekürzt und mit der des PDF-Addons kompatibel (bei gemeinsamer Nutzung gilt deren vollständiger Ordner)
- Block **Besonderheiten** (HTML-Templates `modern`, `standard`, `komplett`, `yellow` und PDF): letztes Spiel, aktuelle Serie, längste Siegesserie je Mannschaft, höchster Heim- und Auswärtssieg je Mannschaft und das Spiel mit den meisten Toren, jeweils mit Datum und Liga. Serien zählen nur Spiele mit Datum, nicht gespielte Partien werden ignoriert

## English

The **Team comparison** addon adds a small symbol to every game. A click opens an overlay (alternatively a popup window or a new tab) with the previous meetings of both teams (including the league archive), their table positions, upcoming games and an overall balance. The output is available as HTML page or as PDF (the PDF lists the previous meetings per league, too).

The output has a **special facts** block (HTML templates `modern`, `standard`, `komplett`, `yellow` and the PDF): last game, current series, longest winning series per team, highest home and away win per team and the game with the most goals, each with date and league. Series only count games with a date, unplayed games are ignored.

Originally by HT (2004), now updated for PHP 8.2 to 8.4 and the current [LMO](https://github.com/henshingly/lmo_php8).

### Requirements

- [LMO](https://github.com/henshingly/lmo_php8) **version 4.2.0 or newer** (contains the addon hooks, see the changelog entry "Team comparison addon"; older versions do not)
- PHP 8.2 or newer
- PHP extensions as for the LMO (`mbstring`, `session`, `json`); for the PDF additionally `iconv`, optional `gd`, `zlib`, `bcmath` (see the PDF add-on)

### Installation

1. Copy the contents of the `lmo/` folder into the root directory of your LMO. The addon no longer replaces any core files.
2. In the admin area open the menu entry **Team Vergleich**, choose the league, the template and the mode (HTML or PDF) and create the `.stats` file.
   Leagues in sub folders are listed too, and one or more archive folders can be chosen on every level (Ctrl-click for several). The `.stats` file then only holds `archiv="1bundesliga,2bundesliga"` and `sortdirection=`; the folders are scanned for `*.l98` files on every call, so new seasons are picked up automatically. The leagues are sorted by the date of their games (not by file name), newest or oldest first. Older `.stats` files listing the leagues one by one (`liga2=…`) keep working (the folder `dfb/` with the key leagues of the DFB format is skipped). If a configured league file is moved into a sub folder later (e.g. at the end of the season), the comparison still finds its settings by the file name.
3. Enable the team comparison for the league under *Edit → Basic settings → Display → Links → Team Vergleich*. New leagues have it enabled by default.

Existing `.stats` files and templates of version 1.x keep working. Custom templates should be complete HTML pages; the placeholder `<!--Lang-->` provides the language code.

### Languages

The language files are in `lmo/lang/stats/`. German and English are complete and reviewed. **These language files were translated by an AI and may contain errors:** Bosanski, Cestina, Hrvatski, Magyar, Romanian and Slovenskega. In Espanol, Francais, Italiano, Nederlands, Norsk and Portugues this applies to the texts added later (setup page, special facts). Corrections are welcome.

### Credits

Original addon by HT and Horten, PDF code by Torsten Hofmann, PDF library [R&OS pdf-php](https://github.com/rospdf/pdf-php), update by Henshingly. License: the addon is licensed under GPL-2.0-or-later (see `LICENSE`), the PDF library under MIT (`addon/classlib/classes/pdf/LICENSE`).
