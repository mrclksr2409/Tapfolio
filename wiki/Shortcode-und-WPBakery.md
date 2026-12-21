# Shortcode und WPBakery

```text
[tapfolio ansprechpartner_id="123"]
[tapfolio abteilung="12"]
[tapfolio abteilung="vertrieb" color_vorname_name="#ffffff" show_position="true"]
```

| Attribut | Standard | Beschreibung |
|---|---|---|
| `ansprechpartner_id` | | ID des Ansprechpartners |
| `abteilung` | | ID oder Slug einer Abteilung – zufälliger Ansprechpartner, hat Vorrang |
| `show_vorname_name` | `true` | Name anzeigen |
| `color_vorname_name` | | Hex-Farbe des Namens |
| `show_position` | `false` | Position anzeigen |
| `show_firma` | `false` | Firma anzeigen |
| `show_separator` | `true` | Trennlinie anzeigen |
| `color_separator` | | Hex-Farbe der Trennlinie |
| `show_adresse` | `true` | Adresse anzeigen |
| `color_adresse` | | Hex-Farbe der Adresse |
| `show_mobil` | `false` | Mobilnummer anzeigen |
| `show_fax` | `false` | Faxnummer anzeigen |
| `show_vcard` | `true` | Link „Kontakt speichern“ (vCard), wenn in den Einstellungen aktiviert |
| `class` | | Zusätzliche CSS-Klassen |

Der Betreff der E-Mail-Links ist der Titel der Seite, auf der die Karte steht.

Unveröffentlichte oder unbekannte Ansprechpartner erzeugen keine Ausgabe.

## WPBakery

Element **Ansprechpartner** in der Kategorie **Tapfolio**. Ansprechpartner und Abteilung werden per Auswahlliste gewählt; alle Darstellungsoptionen liegen im Tab **Design**.
