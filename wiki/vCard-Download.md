# vCard-Download

Besucher speichern einen Ansprechpartner mit einem Tipp im Adressbuch – auf dem **iPhone**, unter **Android**, in **Outlook** und auf dem **Mac**.

## Wo der Download erscheint

- In der Ansprechpartner-Karte des Shortcodes bzw. WPBakery-Elements als Link **„Kontakt speichern“** (Desktop) und als Symbol (Smartphone). Abschaltbar pro Karte mit `show_vcard="false"`.
- In der Admin-Liste der Ansprechpartner als Zeilenaktion **vCard herunterladen**.
- Beim Bearbeiten eines Ansprechpartners unter den Kontaktdaten.

Die Adresse lautet `https://example.com/?tapfolio_vcard=123` (123 = ID). Sie funktioniert auch, wenn die öffentlichen Seiten ausgeschaltet sind. Nur **veröffentlichte** Ansprechpartner liefern eine vCard, alle anderen IDs ergeben 404. vCard-Links werden nie indexiert (`X-Robots-Tag: noindex`).

## Inhalt

| vCard | Quelle |
|---|---|
| Name | Vorname, Name |
| Firma / Abteilung | Firma und Abteilung |
| Position | Position |
| Anschrift (geschäftlich) | Straße, PLZ, Ort, Bundesland, Land aus den Einstellungen |
| Telefon (geschäftlich), Mobil, Fax | Telefonfelder |
| E-Mail | E-Mail – bei Karten mit Abteilung die E-Mail der Abteilung |
| Webseite | Webseite |
| Foto | Portrait, quadratisch auf 400 × 400 px zugeschnitten |

Format: vCard 3.0 (UTF-8). Diese Version importieren iOS und Android am zuverlässigsten.

## Einstellungen

**Ansprechpartner → Einstellungen → vCard**

| Einstellung | Standard |
|---|---|
| Download anbieten | an |
| Portrait als Kontaktfoto einbetten | an |
| Land | leer (wird weggelassen) |
| Linktext | „Kontakt speichern“ |

## So sieht es auf dem Smartphone aus

- **iPhone (Safari):** Nach dem Tippen zeigt iOS die Kontaktkarte mit **„Neuen Kontakt erstellen“** bzw. **„Zu vorhandenem Kontakt hinzufügen“**.
- **Android (Chrome):** Die `.vcf`-Datei wird geladen; ein Tippen auf die Download-Meldung öffnet die Kontakte-App zum Speichern.

## Für Entwickler

```php
// Link zur vCard, z. B. im Single-Template des Themes.
echo esc_url( Tapfolio_VCard::url( get_the_ID() ) );

// Eigene Zeile ergänzen.
add_filter( 'tapfolio_vcard_lines', function ( $lines, $contact ) {
	array_splice( $lines, -1, 0, 'NOTE:Termine nach Vereinbarung' );
	return $lines;
}, 10, 2 );
```
