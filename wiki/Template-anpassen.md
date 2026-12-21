# Template anpassen

Das Markup der Karte steht in `templates/ansprechpartner.php` und nutzt die Spalten- und Elementklassen des Bridge-Themes und von WPBakery.

Zum Anpassen die Datei ins Theme kopieren:

```text
wp-content/themes/dein-theme/tapfolio/ansprechpartner.php
```

Im Template steht das Array `$tapfolio` zur Verfügung:

| Schlüssel | Inhalt |
|---|---|
| `contact` | Kontaktdaten: `vorname`, `name`, `full_name`, `firma`, `position`, `strasse`, `plz`, `ort`, `bundesland`, `telefon`, `mobil`, `fax`, `email`, `webseite`, `image_id` |
| `department` | `WP_Term` der Abteilung oder `null` |
| `action` | `mode` (`contact`/`button`), `text`, `class`, `url` |
| `email_href`, `phone_href`, `mobil_href` | fertige `mailto:`/`tel:`-Links |
| `vcard_url`, `vcard_text` | Download-Link der vCard (leer, wenn deaktiviert) und Linktext |
| `show` | `name`, `position`, `firma`, `separator`, `adresse`, `mobil`, `fax` (bool) |
| `colors` | `name`, `separator`, `adresse` (Hex oder leer) |
| `class` | zusätzliche CSS-Klassen |

Alle Ausgaben im eigenen Template escapen (`esc_html()`, `esc_attr()`, `esc_url()`).
