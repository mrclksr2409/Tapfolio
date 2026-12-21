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
4. **Shortcodes auf den Seiten ersetzen:** Der Shortcode heißt jetzt `[tapfolio …]`. Die Attribute sind gleich geblieben, nur der Name am Anfang ändert sich. Mit einem Suchen-und-Ersetzen-Plugin (z. B. *Better Search Replace*) in der Tabelle `wp_posts` lässt sich das in einem Schritt erledigen – vorher ein Backup anlegen.
5. **Abteilungen mit Button** einrichten: Früher waren zwei Abteilungs-IDs fest im Code hinterlegt („Jetzt bewerben“, „Kontaktieren Sie uns“). Jetzt unter **Ansprechpartner → Abteilungen → Bearbeiten**: *Anzeige* = *Button*, Button-Text und CSS-Klasse (die bisherigen Klassen des Themes, z. B. `bewerungsformular` bzw. `vertriebsformular`) eintragen.
6. **Einstellungen → URL / Suchmaschinen** prüfen.

## Was sich ändert

- Die Abteilung ist nicht mehr als eigene öffentliche Seite (`?abteilung=…`) aufrufbar.
- Die Ausgabe des Shortcodes steht jetzt an der richtigen Stelle im Inhalt (vorher wurde sie teilweise oberhalb des Inhalts ausgegeben).
