# Changelog

## 2.1.0 – 29.12.2026

- Neu: [KI-Zugriff](KI-Zugriff). Ansprechpartner und Abteilungen lassen sich über die WordPress Abilities API (ab WordPress 6.9) lesen und pflegen, z. B. mit einem MCP-Plugin.

## 2.0.0 – 25.12.2026

- Entfernt: Shortcode `[tapfolio]`, WPBakery-Element, Kartenvorlage, Einstellungs-Tab *Shortcode* und die Shortcode-Spalten.
- Entfernt: Anzeige- und Button-Einstellungen der Abteilungen. Gespeicherte Werte bleiben in der Datenbank.
- Ansprechpartner, ihre Seiten, Abteilungen und vCards sind unverändert.

## 1.2.1 – 25.12.2026

- Behoben: Bei abgeschalteter Übersichtsseite zeigte die Liste „Alle Ansprechpartner“ Blogbeiträge.

## 1.2.0 – 25.12.2026

- Behoben: Bei abgeschalteter Übersichtsseite war die Liste aller Ansprechpartner über `/?post_type=ansprechpartner` noch abrufbar, jetzt 404. Sie erscheinen dann auch nicht mehr in der Website-Suche.
- Neu: Übersetzung für „Deutsch (Sie)“.

## 1.1.0 – 21.12.2026

- Neu: vCard-Download („Kontakt speichern“) in der Ansprechpartner-Karte, in der Admin-Liste und beim Bearbeiten; Einstellungs-Tab *vCard* (an/aus, Portrait, Land, Linktext); Shortcode-Attribut `show_vcard`.

## 1.0.0 – 21.12.2026

- Erste Version als eigenständiges Plugin (Neufassung der früheren Theme-Datei).
- Kontaktfelder ohne ACF; die vorhandenen ACF-Daten werden weiter gelesen.
- Einstellungen: URL-Slug, öffentliche Seiten, Übersichtsseite, Indexierung durch Suchmaschinen, Update-Kanal.
- Abteilungen: E-Mail, Anzeige (E-Mail/Telefon oder Button), Button-Text, -Klasse und -Link – ersetzt fest hinterlegte Abteilungs-IDs.
- Shortcode heißt jetzt `[tapfolio]`, gibt seine Ausgabe korrekt zurück und escaped alle Werte.
- Behoben: Taxonomie-Argumente wurden ignoriert, Abteilungen zeigten Daten des falschen Ansprechpartners, beide Auswahlzweige liefen immer.
