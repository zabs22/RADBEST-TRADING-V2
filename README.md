# RAD Best Trading: Laravel (Blade) site

Migrated from the static HTML site (`../RADBEST TRADING`, kept untouched as reference). The design, CSS and JS are unchanged; the original single stylesheet and script were split into files under `public/css/` and `public/js/` (see `MIGRATION_SUMMARY.md`).

## Run
```
php artisan serve        # http://127.0.0.1:8000
```
For XAMPP, point a virtual host's document root at `public/`.

## Where things live
| What | Where |
|---|---|
| Contact details (phone, WhatsApp, e-mail, socials, address) | `config/radbest.php` |
| Per-page title, description, canonical, preload, WhatsApp text | `config/pages.php` |
| Layout: head, header + mega menu, drawer, footer, contact dock | `resources/views/layouts/app.blade.php`, `resources/views/partials/` |
| Components (`x-channels`, `x-cta-band`, `x-breadcrumb`) | `resources/views/components/` |
| Which CSS/JS each page loads (in cascade/execution order) | `config/assets.php` |
| Page content | `resources/views/pages/<page>.blade.php` |
| Routes, retired-URL and `*.html` 301 redirects | `routes/web.php` |
| Archived unused template CSS/JS/images/icons, old generator, draft 1 | `resources/legacy/` |

Add a page: create `resources/views/pages/<slug>.blade.php`, an entry in `config/pages.php`, and add the slug to the list in `routes/web.php`.

Tests: `php artisan test`. Add a page-specific stylesheet or script by dropping the file in `public/css/pages` or `public/js/pages` and listing it in `config/assets.php`.
