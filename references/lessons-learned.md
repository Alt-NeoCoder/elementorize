# Lessons learned (decisions made after earlier approaches)

## Direction changes on the reference project

| Earlier approach | What happened | Decision kept |
|---|---|---|
| Restyling an existing third-party Elementor template kit (the staging site's third-party demo kit) | demo content and the template's look fought the new design | design from the client's content and the references; start the build from an empty site |
| Single Elementor template JSON files imported page by page (first build) | the format carries one page at a time; Site Settings, Theme Builder parts and the menu need separate steps | one Website Kit (pages + Theme Builder + Site Settings) plus a media ZIP |
| Custom WordPress theme / child theme (an earlier brief's approach) | the user's revised brief replaced it so the whole site stays editable in Elementor and survives theme updates | unmodified Hello Elementor + one companion plugin; nothing in functions.php |
| GSAP + ScrollTrigger in the shipped plugin | GSAP's standard licence restricts use in no-code tools that compete with Webflow; exposing GSAP animation as editor controls was judged too close | prototype keeps GSAP; the plugin uses native IntersectionObserver, Web Animations API, sticky + transforms, rAF lerp, and Lenis (MIT) |
| Three.js for a decorative globe | about 170 KB for a background effect | canvas 2D, about 3 KB, paused off-screen |
| Testing imports in WordPress Playground (`@wp-playground/cli` blueprint) | blueprint steps failed with Elementor (kit sync outside a logged-in context, auto-login), slow to iterate | portable PHP + SQLite WordPress with WP-CLI (`scripts/local-wp/`) |
| Flow 1K images for full-width heroes | blurry on wide and retina screens | 4K hero masters (upscale + grade) and a 3840 big-image threshold |
| Three plugin stylesheets | about 1.1 s render-blocking in mobile Lighthouse | one minified bundle with equivalence proof |

## Elementor

- `.e-con::before` is Elementor's background overlay. Put decorative layers on `::after` with `isolation:isolate`.
- Every `.e-con` gets `width: var(--width)` = 100%, which overrides left/right insets on an absolutely positioned
  container: set `width:auto` for such overlays.
- Per-element CSS is (0,3,1)–(0,4,0) specific. Plugin presets must be at least as specific (`.e-con.cx-x`) or be
  written against Elementor's variables so panel values still win.
- Theme Builder header/footer are served from Elementor's element cache, so `elementor/frontend/*render*` hooks do
  not fire for them on cached views: enqueue scripts those templates need on every page.
- After importing or changing data by script: delete `_elementor_page_assets` post meta and run
  `wp elementor flush-css`, or plugin CSS can print in the wrong order.
- Elementor adds `loading="eager"` to the first images; add `loading=lazy` to content images below the fold via the
  `wp_content_img_tag` filter, and keep the hero eager with `fetchpriority="high"`.
- The kit manifest's `plugins` must be a list for the UI importer (the CLI export writes an object).
- Image URLs in a kit point at the exporting site: ship a media ZIP and the source-hash trick (stage 4).
- Kit import does not set page parents, the menu location or the privacy page: fix them in the plugin after import.
- Editor-safe motion: nothing animates when `body.elementor-editor-active` or inside the preview iframe.
- A sticky in-page bar must read the stuck state from the element that actually sticks, or the header covers it.
- Elementor Pro features (Theme Builder, Form) are required for header/footer/form; PRO Elements provides them for
  local building. Never ship either.

## WordPress

- `big_image_size_threshold` (2560 by default) silently replaces large uploads with a `-scaled` copy; raise it in
  the plugin when 4K images are intended.
- Plugin updates by upload: bump the version or WordPress will not offer "Replace current with uploaded".
- PRO Elements' form submission needs no nonce ("all visitors may send the form"), so cached pages with forms work.
- Yoast: the description length limit counts the date in the preview; write meta by REST.

## Tooling

- Git Bash rewrites a lone `/` argument into `C:/Program Files/Git/`: `export MSYS_NO_PATHCONV=1` before passing URL
  paths to scripts.
- Headless screenshots can catch CSS transitions midway; disable transitions (or wait) before judging hover states.
- Puppeteer `clip` uses document coordinates: add `scrollY` when clipping a fixed header after scrolling.
- Emulate `prefers-reduced-motion` for layout screenshots so reveals are in place; check motion separately.
- The local PHP built-in server can make `robots.txt` take about 60 s and skew Lighthouse; put a caching proxy in front
  or measure on a real host.
- The browser pane blocks downloads and a public site cannot fetch from localhost: use a local receiver for
  downloads and the user's file picker for uploads.
- Codex skills (`~/.codex/skills`) are not loaded by Claude Code; copy a skill into `~/.claude/skills` to use it.
