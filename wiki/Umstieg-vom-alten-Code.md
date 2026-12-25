# Umstieg vom alten Code

Tapfolio ersetzt die frühere Include-Datei für Ansprechpartner im Theme und die ACF-Feldgruppe „Ansprechpartner“.

## Was bleibt

- Post-Type `ansprechpartner` und Taxonomie `abteilung` mit allen Einträgen
- Alle Kontaktdaten: Tapfolio liest dieselben Meta-Keys wie die ACF-Feldgruppe (`kontakt_vorname`, `anschrift_plz`, `telefon_rufnummer`, `e-mail_e-mail` …)
- Portraits (Beitragsbilder)
- Die E-Mail in der Beschreibung einer Abteilung

## Schritte

1. **Alte Include-Datei aus dem Theme entfernen** (das `require`/`include` in der `functions.php`), sonst werden Post-Type und Taxonomie doppelt registriert.
2. Tapfolio installieren und aktivieren.
3. **ACF-Feldgruppe „Ansprechpartner“ deaktivieren** (ACF → Feldgruppen). Solange sie aktiv ist, zeigt Tapfolio einen Hinweis – sonst würden zwei Formulare dieselben Daten speichern. Die Daten bleiben beim Deaktivieren erhalten.
4. **Alte Shortcodes von den Seiten entfernen:** Seit Version 2.0.0 gibt es keinen Shortcode mehr. Stattdessen auf die Seite des Ansprechpartners verlinken.
5. **Einstellungen → URL / Suchmaschinen** prüfen.

## Was sich ändert

- Die Abteilung ist nicht mehr als eigene öffentliche Seite (`?abteilung=…`) aufrufbar.
