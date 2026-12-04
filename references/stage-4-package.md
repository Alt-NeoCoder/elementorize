# Stage 4: packaging

Goal: files anyone can install on a clean WordPress to get the same site, with docs that say how.

## Deliverables

| File | Contents | Made with |
|---|---|---|
| `<client>-elementor-kit-v1.0.0.zip` | Elementor Website Kit: pages, Theme Builder header and footer, saved section templates, Site Settings | Elementor's own kit export + `scripts/finalize_kit.py` |
| `<slug>-v<version>.zip` | the companion plugin | `scripts/package_plugin.py` |
| `<client>-kit-media.zip` | every photo with `media.json` (file, title, alt, source URLs) | `examples/kit-builder/build-media.php` |
| `templates/*.json` | optional: each page, header, footer and section as a single Elementor template file | wrap each document in Elementor's template export format |
| `docs/` | INSTALLATION, ADMIN-GUIDE (editing), DEVELOPER-GUIDE (rebuild), LICENSES, CHANGELOG | `templates/INSTALLATION.template.md`, `examples/docs/` |
| `<client>-elementor-complete-v<version>.zip` | all of the above in one download | `examples/kit-builder/package-complete.py` |

A WordPress theme or child theme ZIP is included only if the implementation needs one. With Hello Elementor plus
the companion plugin it does not.

## Export method (verified on the reference project)

1. On the local build site: `wp elementor kit export <dir>/kit-raw.zip` (or Elementor → Tools → Export Kit, all
   parts selected).
2. `python scripts/finalize_kit.py kit-raw.zip <client>-elementor-kit-v1.0.0.zip kit-config.json`
   (config: `templates/kit-config.example.json`). It renames the kit, keeps only the plugins the kit needs (as a
   **list**: the WP-CLI export writes an object, which breaks the import screen), keeps only needed experiments,
   and drops WordPress's sample post and page.
3. Media: `wp eval-file build-media.php <kit.zip> <client>-kit-media.zip` collects every image the kit references,
   with alt text and source URLs.
4. Plugin: bump the version everywhere, then
   `python scripts/package_plugin.py <plugin-dir> dist --css "assets/css <bundle>.min.css <src1> <src2> …"`.

### Why a separate media ZIP

Elementor's kit importer downloads each image from the URL it had on the exporting site; a local site's URLs are
unreachable anywhere else, so images come through as grey placeholders. The plugin's media importer
(Tools → *Kit Media*, or `wp <prefix> import-media <zip>`) sideloads the photos first (JPEG, PNG, WebP only,
checked with `wp_check_filetype_and_ext`) and stores `_elementor_source_image_hash = sha1(original URL)` on each
attachment. Elementor's importer checks that hash before downloading, so it reuses them. Running it twice creates
no duplicates.

### What the kit format does not carry (the plugin fixes it after import)

Hooked to `elementor/import-export/import-kit` (and the `-customization` and `runner/after-run` variants), touching
only pages the import created:
- page parents (child pages such as `/services/<slug>/`),
- the menu assigned to the header menu location,
- the privacy policy page (only if the site has none published).
Also available as `wp <prefix> finish-kit`.

## Install order (document it exactly)

1. Back up. Settings → Permalinks → Post name. Check the kit's page slugs are free.
2. Hello Elementor → Elementor → Elementor Pro (or PRO Elements) → companion plugin. Activate each.
3. Tools → Kit Media → import the media ZIP.
4. Elementor → Tools → Import Kit → all parts; resolve header/footer condition conflicts in favour of the kit.
5. Check: header, footer, menu, front page, form email, mobile menu (checklist in the install template).

## Versions to state

Record the versions you built and tested with, and the minimums the plugin checks. Reference project:
WordPress 6.8+ (tested up to 7.1.5), PHP 7.4+ (tested 8.3), Hello Elementor 3.5, Elementor 3.24+ (built with
4.4.2), PRO Elements 4.4.2 (Elementor Pro equivalent features: Theme Builder, Form). State clearly that Elementor
Pro is a paid product, not included, and which features need it.

## Licences page

List every bundled third-party file with its licence and location (fonts: OFL; Lenis: MIT; plugin code: GPL-2.0+),
the photography's origin, and what is not included (Elementor Pro, any animation library whose licence does not
allow it, keys and credentials).
