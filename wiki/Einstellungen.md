# Einstellungen

**Ansprechpartner → Einstellungen**

## Tab „URL“

| Einstellung | Standard | Wirkung |
|---|---|---|
| **Öffentliche Seiten** | an | Jeder Ansprechpartner hat eine eigene Seite. Aus: Ansprechpartner erscheinen nur über den Shortcode, ihre URLs liefern 404. |
| **URL-Slug** | `ansprechpartner` | Pfad der Einzelseiten und der Übersicht, z. B. `https://example.com/ansprechpartner/max-mustermann/`. Verschachtelt möglich: `team/kontakte`. |
| **Übersichtsseite** | an | Alle Ansprechpartner unter dem Slug (Archiv des Themes). |

Die Permalinks werden beim Speichern automatisch neu geschrieben – „Einstellungen → Permalinks → Speichern“ ist nicht nötig. Existiert bereits eine Seite mit demselben Pfad, erscheint eine Warnung: Die Übersicht würde sie verdecken.

Alte URLs leitet WordPress nach einer Slug-Änderung in der Regel selbst auf die neuen weiter. Für Suchmaschinen sicherer ist eine eigene 301-Weiterleitung (z. B. mit dem Plugin *Redirection*).

## Tab „Suchmaschinen“

Siehe [Suchmaschinen](Suchmaschinen).

## Tab „Updates“

Update-Kanal Stabil oder Beta, siehe [Updates](Updates).

## Tab „Shortcode“

Kurzreferenz aller Shortcode-Attribute, siehe [Shortcode und WPBakery](Shortcode-und-WPBakery).
