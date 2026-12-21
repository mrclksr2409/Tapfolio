# Suchmaschinen

**Ansprechpartner → Einstellungen → Suchmaschinen**

Der Schalter **„Google und anderen Suchmaschinen erlauben, Ansprechpartner-Seiten zu indexieren“** gilt für die Einzelseiten und die Übersichtsseite.

Ist er **aus**:

- Meta-Tag `<meta name="robots" content="noindex, nofollow">`
- HTTP-Header `X-Robots-Tag: noindex, nofollow` (greift auch bei Themes ohne `wp_head()`)
- Der Post-Type wird aus der XML-Sitemap entfernt – WordPress-Sitemap, **Yoast SEO** und **Rank Math**
- Yoast und Rank Math bekommen ebenfalls `noindex, nofollow`

Die `robots.txt` wird bewusst **nicht** geändert: Eine gesperrte URL darf Google nicht abrufen und sieht dann auch das `noindex` nicht – bereits indexierte Seiten blieben im Index.

Bereits indexierte Seiten verschwinden nach dem nächsten Crawl. Schneller geht es über die Google Search Console (URL-Prüfung bzw. „Entfernen“).

Seiten, auf denen nur der **Shortcode** steht, sind davon nicht betroffen – deren Indexierung steuert die jeweilige Seite.

Ist die ganze Website unter **Einstellungen → Lesen** für Suchmaschinen gesperrt, hat das Vorrang; die Einstellungsseite weist darauf hin.

Für Entwickler: Filter `tapfolio_indexable`.
