# Stage 5: verification and handoff

Goal: prove the delivered ZIPs rebuild the approved site on a clean WordPress, that it is editable, and that it
matches the mockup. Report every check you ran and every check you could not run.

## 1. Clean-install test (from the release ZIPs only)

The reference project's script is `examples/kit-builder/clean-install-test.sh` (fresh SQLite WordPress built
from the release ZIPs; it reads the test admin password from a local credentials file, never from the script).
The procedure:

1. Fresh WordPress (local, SQLite is fine) with Post name permalinks.
2. Install from ZIP files only: Hello Elementor, Elementor, PRO Elements/Elementor Pro, the plugin ZIP.
3. `wp <prefix> import-media <media.zip>`, then `wp elementor kit import <kit.zip> --user=<admin>`.
4. Print and check: pages and parents, menu locations, front page, privacy page.
   (`wp post list --post_type=page --fields=ID,post_name,post_parent`, `get_nav_menu_locations()`,
   `wp option get page_on_front`, `wp option get wp_page_for_privacy_policy`.)
5. Open every page logged out: images load (no grey placeholders), header and footer present, no console errors.

Also test the UI path once (Elementor → Import Kit in wp-admin), because the CLI and the UI importer differ (the
manifest `plugins` list bug only shows in the UI).

## 2. Matches the mockup

`scripts/qa/compare.mjs` captures mockup and WordPress at 1440, 1024, 768, 390 with reduced motion and lists, per
text block, MISSING / EXTRA / moved / resized / different font size, weight, colour, line height, plus page
heights. Iterate on the converter and layout table until the differences are explained (anti-aliasing, a
deliberate change the user approved). Save the screenshot pairs and report in `reports/`.

Interactions to check by hand or script at each width: sticky header states, dropdown, mobile menu (open, submenu
accordion, Escape returns focus, CTA visible), pinned rows (start, end on the last card, release, reverse), hero
cursor effect (mouse only), reveals, reduced motion, keyboard focus order and visible focus.

## 3. Layout sweep

`scripts/qa/shots.mjs <base> <out> all 320,375,390,430,768,1024,1280,1440,1920,2560`: full-page screenshots and a
report of horizontal overflow, elements outside the viewport, tap targets under 24px, clipped headings and console
errors per page and width. 0 of each is the bar.

## 4. Editability

Open each page in the Elementor editor and walk the checklist in `stage-3-build.md`. Change one global colour and
one global font and confirm the site follows; undo.

## 5. Performance (report honestly)

`scripts/qa/audit.mjs <label> <origin> 2 <pages>`: Lighthouse desktop and mobile, median of runs, every report kept.
- Compare before and after with the same Lighthouse version and throttling; differences of a few points are noise.
- Mobile Lighthouse simulates slow 4G: render-blocking CSS/JS and the LCP image dominate, server caching barely
  moves the score. Say so rather than chasing it.
- A run that loads a few KB in a handful of requests measured a login, maintenance or password page: discard it.
- Do not lift a staging noindex to improve the SEO score.
- Image weight per device (which `srcset` file each width downloads) is a useful substitute when Lighthouse cannot
  reach the real page.

## 6. Code and security

`php -l` every PHP file; PHPCS with WordPress standards if available (say if it was not run). Check: escaping on
output, nonces and capability checks on admin actions, `defined( 'ABSPATH' ) || exit;`, no credentials or keys in
any ZIP, SVGs script-free, media importer limited to image types.

## 7. Handoff message

Lead with what the user can do now (files and install order), then what was verified with numbers, then what was
not verified and why (browsers not available, no real email test, Lighthouse blocked by a gate), then restore
points (previous ZIPs). Keep the reports in the package's `reports/` folder.
