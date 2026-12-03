# Migration summary: static HTML to Laravel (Blade)

Source: `../RADBEST TRADING` (left untouched). Result: this project. No redesign: same markup, classes, IDs, data attributes, CSS declarations and JS logic.

## How it was verified
- Rendered HTML of all 8 pages diffed against the original HTML (whitespace/URL-normalised): identical apart from the intentional differences listed below.
- Computed styles + geometry of every element, 8 pages x 5 viewports (1440, 1366, 768, 390, 360): identical (the few differences were timing flicker that the original shows against itself).
- Pixel screenshots, same matrix: identical where the page is deterministic; the rest differ from the original by the same amount the original differs from itself (scroll-linked effects, lazy images).
- Behaviour: every button / summary / tab clicked on all 8 pages at 1440 and 390, plus the `/` search shortcut: 441 of 442 steps identical (the last was a 1.2 s transition class caught mid-flight; a re-run matched). No JS errors on any page.
- `php artisan test`: 5 tests (routes, SEO tags, asset files exist, redirects, 404, config-driven contact details).
- Not done: a manual click-through on real phones/Safari/Firefox (automated checks used Chrome).

## Pages and routes
| Page | Route | View |
|---|---|---|
| Home | `/` | `pages/home` |
| Office Furniture | `/office-furniture` | `pages/office-furniture` |
| FSL Lighting | `/fsl-lighting` | `pages/fsl-lighting` |
| Window Blinds | `/window-blinds` | `pages/window-blinds` |
| Carpet Tiles | `/carpet-tiles` | `pages/carpet-tiles` |
| WACKER Silicone Sealant | `/silicone-sealant` | `pages/silicone-sealant` |
| Façade Systems | `/facade-systems` | `pages/facade-systems` |
| Contact / Request a quote | `/request-quote` | `pages/request-quote` |
| 404 | any unknown URL | `errors/404` |

301 redirects: `/index.html`, any `/<page>.html`, `/commercial-furniture` and `/custom-furniture` (to Office Furniture anchors), `/silicon-sealant`, `/led-lights`.

## Structure
- Layout `layouts/app.blade.php`; partials `head, sprite, header (mega menu), drawer, footer, contact-dock, process`.
- Components: `x-channels` (Call/WhatsApp/Telegram/Email), `x-cta-band`, `x-breadcrumb`.
- Config: `config/radbest.php` (contact details), `config/pages.php` (per-page meta, WhatsApp text), `config/assets.php` (which CSS/JS each page loads).
- CSS: original `radbest.css` split losslessly into 23 files in original cascade order (`css/global`, `components`, `sections`, `pages`). Page-only files load only where their selectors exist.
- JS: original `radbest.js` split into 11 files (`js/global`, `components`, `pages`); `global/core.js` shares the helpers via `window.RadBest`. Page scripts load only on their page.
- Assets: `public/images/{logo,web}` (originals, unchanged names). Unused files archived in `resources/legacy/`.

## Intentional differences from the original
1. URLs are extensionless (`/office-furniture`), old `.html` URLs 301 to them.
2. `window.RADBEST.routes` script in `<head>` so the site search uses the new URLs.
3. Façade page title: bare `&` is now `&amp;` (valid HTML).
4. Stylesheet/script tags reflect the split files.
5. New custom 404 page (uses the site's existing "page moved" styling).
6. Asset paths use `asset()`, so the site works from any base URL.

## Dependencies and libraries retained
None added. The site is vanilla CSS/JS plus the Google Fonts Manrope stylesheet and Google Maps embed (lazy-loaded by JS), as before. Laravel 12, PHP 8.2; no database use (sessions/cache set to `file`).
The original template's Bootstrap, jQuery, Swiper, PhotoSwipe etc. were never loaded by any page and are archived, not ported.

## Issues found and resolved
- `tools/build.mjs` no longer reproduced the site (HTML had been hand-edited, 2 pages not generated), so views were converted from the HTML.
- Relative asset and `.html` links would break under clean URLs: converted to `asset()` / `route()`.
- Hard-coded `.html` links in the search index of the JS: now route-aware.
- Per-page `aria-current` and contact-dock WhatsApp text/email subject were page-specific: handled via config.

## Remaining / for you to decide
- Confirm the WhatsApp number `251903444440` (the old build script marked it "to be confirmed by the client"); it is only in `config/radbest.php`.
- The quote form still has no backend (opens WhatsApp or a `mailto:`), as in the original; sending real email would be a new feature.
- Not converted to WebP (visual accuracy first). Only 8 of the pages' breadcrumbs/CTA blocks use components; unique sections stay in their pages by design.
- Original had no Twitter-card, robots or structured-data tags; none were added.
- Serve with the document root set to `public/` (see README).
