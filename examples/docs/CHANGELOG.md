# Changelog

## 1.0.8 (2026-12-03)

- Raised WordPress's big-image threshold from 2560 to 3840px (`big_image_size_threshold`), so 4K hero photos are served at full size. Smaller srcset sizes are unchanged.

## 1.0.7 (2026-12-03)

### Plugin
- Speed: `font.css`, `ac-base.css` and `ac-widgets.css` are merged and minified into `assets/css/ac.min.css` (67 KB from 76 KB), so the front end waits on one plugin stylesheet instead of three. `ac-icons.css` stays separate because Elementor loads it as the icon library. With `SCRIPT_DEBUG` on, the three readable sources load as before.
- Build: `tools/build-css.py` writes the bundle; `tools/package-plugin.py` runs it before packaging. Edit the sources, never `ac.min.css`.
- Checked: every element's computed style (including `::before` and `::after`) is identical with the bundle and with the sources, on 8 page and width combinations (`perf/css-equiv.mjs`).

The kit is unchanged (acme-elementor-kit-v1.0.0.zip).

## 1.0.6 (2026-12-03)

### Plugin
- Header navigation: underlines removed from every state. Hover lays a faint tint of the text colour behind the label (white over the photo, mist on the solid bar); the current page or section keeps a firmer tint and, on the solid bar, blue text. Colour-only transitions, 200 ms. Items are 40px tall with 4px gaps; side padding 14px, 16px from 1280px.
- Dropdown: same white surface and hairline, 2px corners, lighter shadow, 180 ms fade with a 4px drop; arrow icon on hover, dot on the current page.
- Logo: 64px (desktop), 56px (tablet), 48px (phone) inside the unchanged 84/72/64px bar; 88% while the bar is solid. Set with `--ac-logo` on the header container.
- Mobile and tablet menu: 44px two-line burger that crosses into an X; panel fades in and the rows rise one after another (35 ms apart); 22px row labels on 60px rows; Services opens and closes with its own chevron button (the label still opens the Services page), open by default on a service page; current page marked with an acid dot; the main button keeps the button recipe and stays at the bottom of the panel while a long list scrolls. Escape closes and returns focus to the burger.
- Section navigation ("On this page"): tint instead of underline, matching the header.
- Button system: every Button widget, the form button and the menu button share 52px height, 15.2px medium type, 22px sides, 3px corners, 12px gap and a 16px icon box. Primary is filled (acid on dark, navy on light, white over the header photo, navy on the solid bar); secondary is a 1px outline. Hover is colour only plus a 3px arrow nudge; press scales to 97%. Focus ring white on dark grounds, blue on light.

The kit is unchanged (acme-elementor-kit-v1.0.0.zip).

## 1.0.5 (2026-12-03)

### Plugin
- Backdrops: a "Acme Backdrop" section on every container's Advanced tab (pattern, corner, strength 3–10%). Defaults: perimeter rings on Process steps and the mission panels, a dot grid on Why Acme, a survey grid on light grey sections, and a slowly turning lattice in the footer call to action. Drawn on `::after` (Elementor keeps `::before` for its overlay), never clickable, hidden in forced-colours mode and print.
- Lattice (`assets/js/ac-lattice.js`, about 3 KB, canvas 2D, no library): runs only while on screen and the tab is visible, eases in, caps the pixel ratio at 1.5, and shows a still frame for reduced motion, phones and Save-Data.
- Interaction: buttons and the form button press to 97% (160 ms, strong ease-out); arrow and title nudges are 240 ms; photo zoom is 500 ms; hover moves are off on touch screens.
- Tap targets: breadcrumbs, footer links and small text links have hit areas of at least 24px without moving anything.
- Section navigation: on phones the row returns to its start when no section is active (it stayed scrolled sideways at the top of the page).

The kit is unchanged (acme-elementor-kit-v1.0.0.zip).

## 1.0.4 (2026-12-03)

### Plugin
- Site Navigation: the page you are on is highlighted in the Services dropdown (blue text on light grey, with a small dot), so a service page shows which service is open.

The kit is unchanged (acme-elementor-kit-v1.0.0.zip).

## 1.0.3 (2026-12-03)

### Plugin
- Photo plate (the white card over a photo, e.g. "Every engagement starts with a site survey."): it now keeps its 12px inset on the left, right and bottom, as in the prototype. Elementor's default container width had stretched it to the full photo.

The kit is unchanged (acme-elementor-kit-v1.0.0.zip).

## 1.0.2 (2026-12-03)

### Plugin
- Photo band ("The industries we protect"): the "View industries" link now sits under the text at every screen width. It was above the text on desktop.

The kit is unchanged (acme-elementor-kit-v1.0.0.zip).

## 1.0.1 (2026-12-03)

### Plugin
- Section Navigation: the "On this page" bar now moves below the header while it is pinned. The pinned state was read from the wrong element in Elementor, so the header covered the bar.
- Section Navigation sits below the WordPress admin bar for logged-in users.

The kit is unchanged (acme-elementor-kit-v1.0.0.zip).

## 1.0.0 (2026-12-02)

First release of the Acme Elementor kit and the Acme Elements plugin.

### Kit
- 12 pages: Home, About, Services, six service pages (under Services), Industries, Contact, Privacy Notice.
- Theme Builder header (Main menu, smart hide and solid states) and footer, condition Entire Site.
- Site Settings: 12 global colours, 11 global fonts (Host Grotesk), breakpoints at 767, 1023, 1100, 1279, 1599 px, buttons, layout.
- 18 saved section templates.
- Built from native containers and Elementor widgets (Heading, Text Editor, Image, Button, Icon, Icon List, Nested Accordion, Google Maps, Form).
- Enquiry form sends to hello@acme.example.

### Plugin: Acme Elements 1.0.0
- Widgets: Hero Media, Site Navigation, Row Progress, Image List, Process Steps, Section Navigation, Back to Top.
- Advanced → Acme Motion Effects on every widget and container; Site Settings → Acme Motion.
- Image → Style → Focal point.
- Tools → Acme Kit Media and WP-CLI `acme import-media`, `acme finish-kit`.
- Post-import fixes: service page parents, header menu location, privacy policy page.
- Accessibility: page content sits in a `<main id="content">` landmark, so Hello Elementor's skip link works; the privacy link under the enquiry form is underlined.
- Photos below the hero load lazily (Elementor leaves the first three images eager); the hero photo decodes with the first paint (`decoding="sync"`), as in the prototype.
- Host Grotesk self-hosted; Acme Line icon library; Lenis 1.3.30 for smooth scrolling.
- Motion without GSAP: CSS, Web Animations API, IntersectionObserver.
