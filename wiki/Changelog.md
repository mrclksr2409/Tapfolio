# Changelog

## 1.1.0 – 21.12.2026

- Neu: vCard-Download („Kontakt speichern“) in der Ansprechpartner-Karte, in der Admin-Liste und beim Bearbeiten; Einstellungs-Tab *vCard* (an/aus, Portrait, Land, Linktext); Shortcode-Attribut `show_vcard`.

## 1.0.0 – 21.12.2026

- Erste Version als eigenständiges Plugin (Neufassung der früheren Theme-Datei).
- Kontaktfelder ohne ACF; die vorhandenen ACF-Daten werden weiter gelesen.
- Einstellungen: URL-Slug, öffentliche Seiten, Übersichtsseite, Indexierung durch Suchmaschinen, Update-Kanal.
- Abteilungen: E-Mail, Anzeige (E-Mail/Telefon oder Button), Button-Text, -Klasse und -Link – ersetzt fest hinterlegte Abteilungs-IDs.
- Shortcode heißt jetzt `[tapfolio]`, gibt seine Ausgabe korrekt zurück und escaped alle Werte.
- Behoben: Taxonomie-Argumente wurden ignoriert, Abteilungen zeigten Daten des falschen Ansprechpartners, beide Auswahlzweige liefen immer.
