# Stage 3: Elementor build

Goal: a local WordPress site, on unmodified Hello Elementor, that matches the approved mockup at every breakpoint
and in which every text, image, button, link, icon and layout value is editable in the Elementor panel.

Read `lessons-learned.md` first. Load the WordPress skills you have (`wp-plugin-development`,
`wp-accessibility-review`, `wp-performance-review`, `wp-security-review`) when writing plugin code, and follow
Ponytail's smallest-complete-change rules.

## 0. Environment

Local WordPress with WP-CLI (see `setup.md`): WordPress, Hello Elementor, Elementor, Elementor Pro or PRO Elements
(local only, never shipped), and the companion plugin. Build only locally until the user approves a write to a
real site.

## 1. Architecture

| Layer | Holds | Edited in |
|---|---|---|
| Kit Site Settings | global colours, global fonts and type presets, breakpoints, container width, button defaults | Site Settings |
| Theme Builder (Pro) | header and footer, condition "Entire Site" | Templates → Theme Builder |
| Pages | native containers and widgets carrying component classes; layout values as container settings | page editor |
| Saved templates | each distinct section, for reuse | Templates → Saved Templates |
| Companion plugin | custom widgets, Advanced-tab controls (motion, backdrop, focal point), component CSS presets, scripts, icon library, font, media importer, post-import fixes | code; its controls in the panel |

Rules:
- Every colour and text style the mockup uses is a **global** (Site Settings), referenced by widgets as
  `globals/colors?id=…` / `globals/typography?id=…`. The user will ask for this explicitly; do it by default.
- **Breakpoints** that match the mockup's (reference project: mobile ≤767, mobile extra ≤1023, tablet ≤1100,
  tablet extra ≤1279, laptop ≤1599). Values set at a larger breakpoint carry down.
- **Layout as settings, not CSS.** Grid columns, gaps, padding, alignment, min-heights and column placement go into
  container settings per breakpoint so the panel shows the true values (`examples/kit-builder/layout.py` is the
  reference table: one rule per component class, values per breakpoint).
- **Component CSS presets** in the plugin are written against Elementor's own container variables (`--padding-*`,
  `--gap`, `--width`), so any value set in the panel still overrides them. Elementor's per-element CSS has
  specificity (0,3,1)–(0,4,0); plugin rules that must win use `.e-con.cx-x` style selectors, never `!important`.

## 2. Converting the mockup

Choose by page count:

- **Few pages:** build by hand in the editor or with the Elementor editor's JS API (`$e.run('document/elements/create' | 'document/elements/settings')`, then `$e.run('document/save/update')`).
- **Many pages (the reference project, 12):** generate Elementor JSON from the mockup HTML with a converter, then
  import it with WP-CLI. Reference implementation in `examples/kit-builder/`:
  - `build-kit.py`: parses each mockup page with BeautifulSoup; sections → containers with the component class
    (prefixed), text → Heading / Text Editor with globals where the role is clear, photos → Image widgets bound to
    attachments (via `media-map.json`), buttons → Button, links → Heading with link, icons → Icon / Icon List from
    the plugin's icon library, behaviour → the plugin's widgets or Motion Effects settings. Wording, links, images
    and alt text are taken from the HTML, never retyped.
  - `layout.py`: component layouts per breakpoint as native settings.
  - `import-site.php` (`wp eval-file`): writes kit settings, pages, Theme Builder header/footer with conditions, the
    menu, saved section templates and the front page. Idempotent: finds by slug and updates in place.
  Adapt the class map and page list for the new project; keep the approach.
- After importing, clear Elementor's cached asset lists and CSS (see lessons-learned) before comparing.

`references/native-widget-map.md` lists which native widget or setting reproduced each mockup part.

## 3. When a custom widget is justified

Only when native widgets cannot reproduce the behaviour or markup. On the reference project 7 widgets were enough:

| Widget | Why native was not enough |
|---|---|
| Hero Media | art-directed `<picture>` (separate mobile crop), LCP attributes (`fetchpriority`, eager, sync decode), cursor-depth layer and cursor light (settings map: `hero-motion.md`) |
| Image List | list rows that swap a shared photo on hover/focus |
| Process Steps | numbered steps with a line drawn by scroll |
| Row Progress | counter and progress line tied to a horizontal pinned row |
| Section Navigation | sticky "On this page" bar with scroll-spy |
| Site Navigation | header menu, dropdown, accessible mobile menu with accordion and pinned CTA |
| Back to Top | floating button with progress |

And instead of more widgets, **controls added to native elements**:
- Advanced → *Motion Effects* section on every container and widget (reveal type, distance, duration, delay,
  easing, start; parallax amount; depth; exit blur per breakpoint; expand-to-full-bleed inset; pinned horizontal
  row: cards per view, ratio, scrub; hero cursor intensity; sticky header idle hide and solid colours). Controls
  print `data-*` attributes; one script reads them; nothing runs unless an effect is on.
- Site Settings → a *Motion* tab (smooth scrolling on/off, smoothness, exit blur).
- Image → Style → *Focal point* (responsive object-position via CSS variables).
- Container → Advanced → *Backdrop* (subtle pattern, corner, strength 3–10%).

Every custom widget must: use the Widget API with name, title, icon and the plugin's category; offer content
controls (text, media, links, repeaters), style controls with global colour and typography support, responsive
controls; render the same in the editor preview; declare script and style dependencies; escape all output. A
shared base class handles category, dependencies and responsive image output.

## 4. Motion runtime

- Plain JS: IntersectionObserver for reveals, Web Animations API, transforms only, `requestAnimationFrame` lerp for
  parallax and cursor depth, sticky + measured scroll distance for the horizontal row. Lenis (MIT) for smooth
  scrolling if the design needs it.
- Off in the editor and preview iframe (`elementor-editor-active`, `elementor-preview`), under
  `prefers-reduced-motion`, and (for heavy effects) on small screens and Save-Data.
- Content is visible by default; the script adds the hidden start state, so a script failure never hides content.
- Hover effects only for `(hover:hover) and (pointer:fine)`.
- Decorative canvas effects: plain canvas 2D before Three.js when the look allows (a wireframe globe was 3 KB in
  canvas versus about 170 KB for Three.js). Pause off-screen and in hidden tabs, cap DPR at 1.5, still frame for
  reduced motion. `threejs-animation` is the reference if a real 3D scene is needed.

## 5. Editability checklist (run before packaging)

- [ ] Every text is a Heading, Text Editor, Button, Icon List or custom-widget text control: inline-editable.
- [ ] Every image is chosen from the Media Library (no hardcoded URLs or IDs in code), has alt text and srcset.
- [ ] Colours and fonts in widgets point to globals; changing a global changes the site.
- [ ] Grid columns, gaps and padding show their real values in the panel at each breakpoint.
- [ ] Custom widgets can be selected, duplicated, reordered and deleted in the Navigator.
- [ ] No page section is an HTML widget, shortcode or iframe (a map embed via the native Google Maps widget is fine).
- [ ] Header and footer are Theme Builder templates; menu items come from Appearance → Menus.
- [ ] The form is the native Form widget with its email action set to the client's address.

## One stylesheet

Several render-blocking plugin stylesheets cost about a second in Lighthouse's slow-4G simulation. Bundle them
with `scripts/build_css.py`, register the bundle only when it exists and `SCRIPT_DEBUG` is off, keep the original
handles registered as empty aliases (`wp_register_style( 'old-handle', false, array( 'bundle' ) )`) so dependants
still resolve, and prove equivalence with `scripts/qa/css-equiv.mjs` (0 differing elements).
