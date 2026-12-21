# Hooks und Filter

| Hook | Typ | Parameter | Beschreibung |
|---|---|---|---|
| `tapfolio_indexable` | Filter | `bool $indexable` | Ob Ansprechpartner-Seiten indexiert werden dürfen |
| `tapfolio_post_type_args` | Filter | `array $args` | Argumente von `register_post_type()` |
| `tapfolio_taxonomy_args` | Filter | `array $args` | Argumente von `register_taxonomy()` |
| `tapfolio_contact` | Filter | `array $contact, int $post_id` | Kontaktdaten eines Ansprechpartners |
| `tapfolio_template_data` | Filter | `array $view, array $atts` | Daten für das Template |
| `tapfolio_template` | Filter | `string $template, array $view` | Pfad der Template-Datei |
| `tapfolio_vcard_enabled` | Filter | `bool $enabled` | Ob vCard-Downloads angeboten werden |
| `tapfolio_vcard_lines` | Filter | `array $lines, array $contact, ?WP_Term $department` | Zeilen der vCard (vor dem Umbruch) |

Außerdem greift der Standard-Filter `shortcode_atts_tapfolio` für die Shortcode-Attribute.

## Beispiel

```php
// Ansprechpartner-Seiten nur auf der Live-Domain indexieren.
add_filter( 'tapfolio_indexable', function ( $indexable ) {
	return $indexable && 'www.example.com' === wp_parse_url( home_url(), PHP_URL_HOST );
} );
```
