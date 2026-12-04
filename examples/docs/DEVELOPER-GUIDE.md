# Developer guide

How the kit and plugin are built, and how to rebuild them after a design change.

## Layout of the source

```
elementor/
  acme-elements/        the companion plugin (GPL-2.0-or-later)
    acme-elements.php   bootstrap, version, requirement checks
    includes/
      class-plugin.php          loads everything, registers assets, widget category, ac-line icon library
      class-motion.php          Advanced → Acme Motion Effects controls (containers and widgets);
                                writes data-cf-* attributes read by assets/js/ac.js
      class-kit-tab.php         Site Settings → Acme Motion (smooth scrolling, smoothness, exit blur)
      class-image-focus.php     Image → Style → Focal point (responsive, sets --ac-fx / --ac-fy)
      class-kit-media.php       Tools → Acme Kit Media, WP-CLI `acme import-media|finish-kit`,
                                post-import fixes (service page parents, menu location, privacy page)
    widgets/                    seven widgets on class-widget-base.php
    assets/css/ac-base.css      component presets written against Elementor's container variables
    assets/css/ac-widgets.css   styles of the plugin's own widgets
    assets/css/editor.css       editor panel markers only
    assets/js/ac.js             motion runtime: CSS, Web Animations API, IntersectionObserver; Lenis for smooth scroll
    assets/vendor/lenis.min.js  Lenis 1.3.30 (MIT)
    assets/fonts/               Host Grotesk woff2 (OFL 1.1)
    assets/icons/               Acme Line icon set (stroke-only SVG, shown via CSS masks)
  tools/                        build scripts (not shipped in the plugin)
  build/                        generated Elementor JSON (pages, header, footer, sections)
  dist/                         packaged ZIPs
```

The approved prototype in `revamp/home-mockup` is the source of truth for wording, images, alt text and layout.

## Rebuild steps

Run from `revamp/` unless noted. `wp-local/wp.sh <site> …` is WP-CLI against the local SQLite WordPress.

1. **Convert the prototype to Elementor JSON**
   `python elementor/tools/build-kit.py` → `elementor/build/pages/*.json`, `header.json`, `footer.json`, `sections/*.json`.
   - Structure becomes native containers carrying the prototype's component class (prefixed `cf-`).
   - `tools/layout.py` holds every component's grid, gap, padding and column placement per breakpoint as real Elementor settings, so the panel shows the true values. Edit layout there, not in CSS.
   - Images resolve through `tools/media-map.json` (prototype path → attachment).
2. **Build the local site** `wp-local/wp.sh dev eval-file elementor/tools/import-site.php elementor/build --user=<admin>`
   Writes global colours, global fonts, breakpoints, pages, Theme Builder header and footer with conditions, the Main menu, 18 section templates and the front page. Idempotent.
   Afterwards clear Elementor's cached asset lists, or plugin CSS can print in the wrong order:
   `wp.sh dev eval 'global $wpdb; $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key=\"_elementor_page_assets\"");'` then `wp.sh dev elementor flush-css`.
3. **Compare with the prototype** `WP=http://localhost:8881 node elementor/tools/compare.mjs <outdir> [pages] [widths]` (Git Bash: `export MSYS_NO_PATHCONV=1`). Screenshots both at 1440, 1024, 768 and 390 and reports page heights and element differences.
4. **Export and package**
   - `wp.sh dev elementor kit export elementor/dist/work/kit-raw.zip`
   - `python elementor/tools/finalize-kit.py elementor/dist/work/kit-raw.zip elementor/dist/work/acme-elementor-kit-v1.0.0.zip`
   - `wp.sh dev eval-file elementor/tools/build-media.php elementor/dist/work/acme-elementor-kit-v1.0.0.zip elementor/dist/work/acme-kit-media.zip`
   - `python elementor/tools/package-plugin.py`
5. **Clean-install test** `bash elementor/tools/clean-install-test.sh` builds a fresh WordPress in `wp-local/clean`, installs Hello, Elementor, PRO Elements and the plugin ZIP, imports the media ZIP and the kit, and prints pages, parents, menu locations, front page and privacy page.

## Why the media ZIP exists

Elementor's kit importer downloads each image from the URL it had on the exporting site. A local build's URLs are unreachable elsewhere. `acme-kit-media.zip` carries the original files and `media.json` (file, title, alt, source URLs). The importer sideloads them (JPEG, PNG and WebP only, checked with `wp_check_filetype_and_ext`) and stores `_elementor_source_image_hash = sha1(url)`, which Elementor's own importer checks before downloading, so the kit reuses them.

## Motion runtime notes

- Nothing animates in the editor or preview iframe (`elementor-editor-active` / `elementor-preview` guards) or with `prefers-reduced-motion: reduce`.
- The horizontal services row measures its track width on load and on resize, sets the section height to that distance, and moves the track with `transform` only.
- Reveals use IntersectionObserver plus WAAPI. Content is visible by default; the hidden start state is added by script, so the page never sits empty if the script fails.
- GSAP is not used (its licence does not allow redistribution in this context); Lenis provides smooth scrolling.

## Coding standards

PHP follows the WordPress Coding Standards by hand: escaping on output (`esc_html__`, `esc_attr`, `esc_url`), nonces and `current_user_can( 'manage_options' ) && current_user_can( 'upload_files' )` on the media tool, `defined( 'ABSPATH' ) || exit;` in every file, text domain `acme-elements`, PHP namespace `Acme_Elements`, action and option prefix `ace_`. PHPCS was not run (see reports/SECURITY-AND-CODE.md); `php -l` passes on every file.
