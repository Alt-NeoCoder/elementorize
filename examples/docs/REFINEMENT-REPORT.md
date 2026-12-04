# Acme: design refinement, motion and header report

Staging: staging.example.com. Plugin 1.0.4 → 1.0.5 (backgrounds, motion, tap targets) → 1.0.6 (header, menu, buttons).
All changes are in the Acme Elements plugin; no page content, text or WordPress settings were changed.
Live site: untouched.

## 1. Audit (staging, before changes)

- 12 pages × 10 widths (320, 375, 390, 430, 768, 1024, 1280, 1440, 1920, 2560): 120 checks with `perf/shots.mjs`.
- No horizontal overflow, no elements outside the viewport, no clipped headings, no console errors.
- Problems found: tap targets 18–23px tall on phones (breadcrumbs, footer links, Privacy Notice, "All services"); the "On this page" bar on phones stayed scrolled sideways at the top of the page.
- Spacing, alignment and type were already consistent across widths, so they were not changed.
- Screenshots: `qa/staging-before/`, report `qa/staging-before/report.json`.

## 2. Design improvements

| Area | Before | After | Version |
|---|---|---|---|
| Section backgrounds | flat colour | faint brand patterns at 6–10%: square rings (process steps, mission panels), dot grid (Why Acme), survey grid (light grey sections) | 1.0.5 |
| Footer call to action | flat ink | slowly turning wireframe globe, 10% strength | 1.0.5 |
| Button press | 1px drop | 97% scale, 160 ms | 1.0.5 |
| Hover moves | 400–900 ms, also on touch | 240–500 ms, mouse/trackpad only | 1.0.5 |
| Small links | 18–23px tall | at least 24px hit area, no layout change | 1.0.5 |
| Header navigation | underline on hover/current | soft tint behind the label, no underlines | 1.0.6 |
| Logo | 52 / 46 / 42px | 64 / 56 / 48px in the same 84 / 72 / 64px bar | 1.0.6 |
| Dropdown | 260–300 ms, heavy shadow | 180–220 ms, lighter shadow, arrow on hover, dot on current page | 1.0.6 |
| Mobile menu | Services list always open, underlined current page | Services opens with its own chevron button, rows rise in, acid dot on current page, main button pinned at the bottom | 1.0.6 |
| "On this page" bar | underline | same tint as the header | 1.0.6 |
| Buttons | icons 12 / 15 / 16px, mixed hover | one recipe: 52px, 15.2px medium, 22px sides, 3px corners, 16px icon box, colour-only hover, 3px arrow nudge | 1.0.6 |

## 3. Motion and backgrounds: decisions

- Three.js was not used. A wireframe globe in Three.js costs about 170 KB gzipped; the same look in canvas 2D is about 3 KB (`assets/js/ac-lattice.js`). The brief prefers lighter options.
- The globe draws only while on screen and while the tab is visible, eases in, caps the pixel ratio at 1.5, and shows one still frame for reduced motion, phones and Save-Data.
- Backgrounds are pure CSS on `::after` (Elementor uses `::before` for its own overlay), `pointer-events:none`, hidden in forced-colours mode and print.
- Every container has a "Acme Backdrop" control (pattern, corner, strength 3–10%, or none).

## 4. Where the code lives

| File | What |
|---|---|
| `includes/class-backdrop.php` | Backdrop control on containers; loads the lattice script |
| `assets/js/ac-lattice.js` | Canvas globe |
| `assets/css/ac-base.css` | Backdrops, interaction refinements, tap targets, logo size, button system (sections marked 1.0.5 / 1.0.6) |
| `assets/css/ac-widgets.css` | Site Navigation (desktop, dropdown, burger, mobile menu), section navigation |
| `assets/js/ac.js` | Mobile menu stagger and Services accordion; section-nav row reset |

## 5. Performance (staging, Lighthouse, 2 runs, median)

| Page | Device | Before (1.0.4) | After (1.0.5) |
|---|---|---|---|
| Home | Desktop | 98, LCP 0.85 s | 100, LCP 0.59 s |
| About | Desktop | 98, LCP 0.88 s | 99, LCP 0.87 s |
| Armed Security Officers | Desktop | 98, LCP 0.96 s | 99, LCP 0.93 s |
| Contact | Desktop | 95, LCP 1.18 s | 98, LCP 0.96 s |
| Home | Mobile | 89, LCP 2.96 s | 90, LCP 2.97 s |
| About | Mobile | 82, LCP 4.22 s | 81, LCP 4.28 s |
| Armed Security Officers | Mobile | 80, LCP 4.54 s | 80, LCP 4.44 s |
| Contact | Mobile | 78, LCP 4.58 s | 78, LCP 4.52 s |

- Accessibility, Best Practices and SEO: 100 on every page, before and after. CLS ≤ 0.021 everywhere.
- The differences between before and after are within run-to-run noise: the additions did not slow the site.
- 1.0.6 (header CSS and a few lines of script) was not re-measured with Lighthouse; its checks are functional (section 6).
### With LiteSpeed Cache 7.9.4 (installed with approval, default settings: page cache only)

| Page | Desktop | Mobile |
|---|---|---|
| Home | 99, LCP 0.61 s | 90, LCP 2.96 s |
| About | 99, LCP 0.92 s | 78, LCP 4.36 s |
| Armed Security Officers | 99, LCP 0.98 s | 78, LCP 4.53 s |
| Contact | 98, LCP 0.99 s | 77, LCP 4.52 s |

- The cache works: a cached page answers in about 0.06 s (curl, was about 0.55 s); Lighthouse measured server response 300 ms against 534 ms before.
- Lighthouse scores did not change beyond run-to-run noise. Its mobile test simulates a slow 4G phone, and in that model the page waits on render-blocking files (jQuery and the plugin's four stylesheets, about 1.1 s of estimated savings) and on the hero photo's render delay, not on the server.
- Mobile LCP stays above 2.5 s on the inner pages in this simulation. Remaining options: minify and merge the plugin stylesheets, load non-critical CSS after first paint (LiteSpeed's CSS settings, some of which need a free QUIC.cloud account), and smaller hero images for phones. Each needs a decision; none was turned on.

## 6. QA performed

- 1.0.5, staging: `perf/check-105.mjs` (backdrops render behind content and are not clickable; globe moves on desktop, still on phones and with reduced motion; no tap targets under 24px; no overflow; no console errors) and the full 120-check layout sweep (`qa/staging-after/`): no overflow or console errors.
- 1.0.6, local and staging: `perf/header-qa.mjs` at all 10 widths (bar height unchanged, logo size, no underlines, current-page tint, dropdown open and inside the screen, solid header, mobile menu opens, Services accordion toggles, main button visible, no menu controls under 44px, Escape closes and returns focus, no overflow, no errors); `perf/btn-audit.mjs` (identical button metrics on every page at 1440 and 390); `perf/hover.mjs` (hover and press states).
- Screenshots: `qa/local-105/`, `qa/header-106/`, `qa/header-106-staging/`.

## 7. Limitations and open items

- The logo size is set in the plugin (`--ac-logo` on the header container), so the image widget's own width setting no longer applies to the header logo.
- The approved prototype (`home-mockup`) has not been updated to the 1.0.6 header and buttons.
- The brief mentioned an attached header reference; none was received, so the header was refined from the written brief.
- Lighthouse was not re-run after 1.0.6.
- LiteSpeed Cache is installed (page cache only). After editing pages or updating plugins, purge it (admin bar → LiteSpeed Cache → Purge All).
- Mobile LCP on inner pages is still above 2.5 s in Lighthouse's slow-4G simulation (see section 5).

## 8. Restore points

- Back to 1.0.5: upload `dist/old/acme-elements-v1.0.5.zip` and replace.
- Back to 1.0.4 (before this brief): upload `dist/old/acme-elements-v1.0.4.zip` and replace.
