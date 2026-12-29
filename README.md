# Tapfolio

> Contact persons for WordPress — with departments, their own pages, a vCard download, a configurable URL and a switch for search engine indexing.

[![License: GPL v2+](https://img.shields.io/badge/License-GPL%20v2+-blue.svg)](https://www.gnu.org/licenses/gpl-2.0)
![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple)

**Documentation (German):** setup, settings and migration in the [Tapfolio Wiki](https://github.com/mrclksr2409/Tapfolio/wiki).

## Description

Tapfolio manages the contact persons (*Ansprechpartner*) of a company website: name, position, address, phone, email and portrait, grouped into departments (*Abteilungen*). The theme displays a contact person (template `single-ansprechpartner.php`); `Tapfolio_Fields::get_contact()` and `Tapfolio_VCard::url()` provide the data.

Contact persons can optionally have their own pages and an overview page. Their URL slug and whether Google may index them are set in the plugin settings.

## Features

- **Post type `ansprechpartner` and taxonomy `abteilung`** — compatible with existing data; contact details are stored under the same meta keys the former ACF field group used, so no migration is needed.
- **Own contact fields, no ACF required** — first name, last name, company, position, street, postcode, city, state, phone, mobile, fax, email, website. The title is filled in from the name automatically.
- **Departments** — group contact persons; the department appears in the vCard. A department email can replace the personal one (`&abteilung=ID` in the vCard link).
- **URL settings** — URL slug (also nested, e.g. `team/contacts`), public pages on/off, overview page on/off (off: no list of all contact persons by URL, feed or site search). Permalinks are rebuilt automatically.
- **Search engine indexing switch** — `noindex, nofollow` via robots meta tag and `X-Robots-Tag` header, removal from the WordPress, Yoast SEO and Rank Math sitemaps.
- **vCard download** — a download link for the theme and in the admin list: vCard 3.0 with name, company, department, position, address, phone, mobile, fax, email, website and the portrait as photo. Imports on iPhone, Android, Outlook and macOS. Works even when public pages are off; never indexed.
- **AI access** — manage contact persons and departments through an MCP plugin (WordPress 6.9+).
- **Admin list** — portrait, email, phone and a download of the vCard.
- **Unified admin design** — the settings page uses the bundled WP-Backend UI design system.
- **Updates from GitHub** — stable (releases of `main`) or beta channel (`beta` branch) via Plugin Update Checker.
- German translation included (`de_DE` and `de_DE_formal`).

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Optional: Yoast SEO / Rank Math (sitemap and robots integration)

## Installation

1. Download `tapfolio.zip` from the [latest release](https://github.com/mrclksr2409/Tapfolio/releases/latest).
2. **Plugins → Add New → Upload Plugin**, select the ZIP, activate.
3. Configure under **Contact Persons → Settings**.

The plugin folder must be named `tapfolio` so updates are detected.

## AI access (MCP)

On WordPress 6.9 and higher, Tapfolio registers its functions with the Abilities API. A plugin that offers abilities as MCP tools, such as [Easy MCP AI](https://docs.easymcpai.com/), makes them available to AI clients. Tapfolio itself opens no additional access to the site.

| Ability | Purpose | Access |
|---|---|---|
| `tapfolio/persons-query` | Search, filter and sort contact persons | Read |
| `tapfolio/person-create` | Create a contact person (draft by default) | Write |
| `tapfolio/person-update` | Change the submitted fields, departments, portrait or status | Write |
| `tapfolio/person-delete` | Move a contact person to the trash | Destructive |
| `tapfolio/departments-query` | List departments | Read |
| `tapfolio/department-create` | Create a department | Write |
| `tapfolio/department-update` | Change name or email of a department | Write |
| `tapfolio/department-delete` | Delete a department permanently, its contact persons are kept | Destructive |

The abilities check the same capabilities as the admin: by default editors and administrators can use them. The read abilities return all contact details, including those of drafts. In Easy MCP AI you switch them on and off under **Easy MCP AI → Tools**; with its default settings, the two read abilities are switched on automatically and the others stay off until you enable them.

## Hooks & Filters

| Hook | Type | Description |
|---|---|---|
| `tapfolio_indexable` | filter | `bool` — whether contact person pages may be indexed |
| `tapfolio_post_type_args` | filter | Arguments of `register_post_type()` |
| `tapfolio_taxonomy_args` | filter | Arguments of `register_taxonomy()` |
| `tapfolio_contact` | filter | Contact details array of a contact person, `( $contact, $post_id )` |
| `tapfolio_vcard_enabled` | filter | `bool` — whether vCard downloads are offered |
| `tapfolio_vcard_lines` | filter | vCard properties before folding, `( $lines, $contact, $department )` |

The vCard URL of a contact person: `Tapfolio_VCard::url( $post_id )` (e.g. for a theme's single template).

## Development

```bash
composer global require wp-coding-standards/wpcs
phpcs --standard=phpcs.xml.dist
```

Bundled libraries (not edited here): `plugin-update-checker/` (YahnisElsts, 5.7) and `libraries/wp-backend-ui/` (WP-Backend UI 1.1.0).

### Release

Bump the version in the plugin header and `TAPFOLIO_VERSION` in `tapfolio.php`, add a changelog entry, merge into `main`, then:

```bash
git tag v1.0.0
git push origin v1.0.0
```

The workflow `.github/workflows/release.yml` builds `tapfolio.zip` and attaches it to the release. The beta channel follows the `beta` branch; raise the version there to offer a beta update.

## Changelog

### 2.1.0 — 2026-12-29

- New: AI access. Contact persons and departments can be read and managed through the WordPress Abilities API (WordPress 6.9+), e.g. with an MCP plugin.

### 2.0.0 — 2026-12-25

- Removed: shortcode `[tapfolio]`, WPBakery element, card template `templates/ansprechpartner.php`, the settings tab *Shortcode* and the shortcode columns. The card was built for the former theme.
- Removed: display and button settings of departments (only used by the card). Stored values stay in the database.
- Contact persons, their pages, departments and vCards are unchanged.

### 1.2.1 — 2026-12-25

- Fixed: with the overview page off, the admin list "All Contact Persons" showed blog posts instead of contact persons (since 1.2.0).

### 1.2.0 — 2026-12-25

- Fixed: with the overview page off, `/?post_type=ansprechpartner` (also as feed or search) still listed all contact persons; it now returns 404. Single pages and vCards are unaffected.
- Changed: with the overview page off, contact persons no longer appear in the site search.
- New: translation for "German (formal)" (`de_DE_formal`), which was shown in English before.

### 1.1.0 — 2026-12-21

- New: vCard download ("Save contact") on the contact person card, in the admin list and on the edit screen; settings tab *vCard* (on/off, portrait, country, link text); shortcode attribute `show_vcard`.

### 1.0.0 — 2026-12-21

- Initial release as a standalone plugin (rewrite of the former theme include).
- Contact fields without ACF, reading the existing ACF meta keys.
- Settings page: URL slug, public pages, overview page, search engine indexing, update channel.
- Department settings: email, display (email/phone or button), button text, class and link — replaces hard-coded department IDs.
- Shortcode renamed to `[tapfolio]`, output is returned (no longer echoed), all output escaped.
- Fixed: taxonomy arguments were ignored, department queries read the wrong contact person, both selection branches always ran.

## License

GPL-2.0-or-later
