=== Acme Elements ===
Contributors: acme
Tags: elementor, widgets, motion, smooth scroll
Requires at least: 6.8
Tested up to: 7.1
Requires PHP: 7.4
Requires Plugins: elementor
Stable tag: 1.0.8
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Companion plugin for the Acme Elementor kit: seven widgets, native motion controls, a focal-point control for images and the self-hosted Host Grotesk font.

== Description ==

Acme Elements adds what the Acme website needs and Elementor does not ship. Everything else on the site is built from Elementor's own containers and widgets, so it stays editable in the Elementor editor.

Widgets (panel category "Acme Elements"):

* Hero Media: full-bleed hero photograph with overlay and an optional cursor-follow highlight.
* Site Navigation: the header menu with a mobile menu panel; uses a WordPress menu or its own link list.
* Row Progress: counter and progress line for a horizontal card row.
* Image List: list of links with a photo that changes on hover, or rows of photo and text.
* Process Steps: numbered steps with icons and a connecting line.
* Section Navigation: sticky in-page links that highlight the section in view.
* Back to Top: button that appears after the first screen.

Controls added to Elementor:

* Advanced → Acme Motion Effects on every widget and container: reveal on scroll, scroll blur, depth and parallax, expand on scroll, hero layers, header hide and solid states, and the pinned horizontal card row.
* Image → Style → Focal point: which part of a cropped photo stays in view, per device.
* Site Settings → Acme Motion: smooth scrolling on or off, its smoothness, and the exit blur.

Tools → Acme Kit Media: adds the kit's photographs (acme-kit-media.zip, with alternative text) to the Media Library before the kit is imported, so the kit import uses them. Also available as `wp acme import-media <zip>`. Accepts JPEG, PNG and WebP only.

Accessibility: on pages using Elementor's "Elementor Full Width" template, the content is wrapped in a main landmark with id "content", which is where Hello Elementor's skip link points.

Images: photos further down a page get loading="lazy" when nothing else has set how they load (Elementor leaves the first three images eager; on this kit the hero photo already loads first through the Hero Media widget).

Motion is written with CSS, the Web Animations API and IntersectionObserver. It switches off in the editor and for visitors who ask for reduced motion. Smooth scrolling uses Lenis (MIT licence). No other animation library is included.

Requirements: Elementor 3.24 or later. The header, footer and form use Elementor Pro features (Theme Builder, Form widget); Elementor Pro is not included and must be licensed separately.

== Installation ==

1. Plugins → Add New → Upload Plugin, choose acme-elements-v1.0.0.zip, Install, Activate.
2. Tools → Acme Kit Media: upload acme-kit-media.zip.
3. Import the Acme Elementor kit (Elementor → Tools → Import / Export Kit).

On activation the plugin switches off Elementor's default colours and fonts (Elementor → Settings → General) unless the site already set them, so the kit's Global Colours and Global Fonts apply.

== Frequently Asked Questions ==

= Does it change my theme, WordPress or Elementor files? =

No. It works with the unmodified Hello Elementor theme and adds its own files only.

= Can I turn motion off? =

Per element: Advanced → Acme Motion Effects. Site-wide smooth scrolling: Site Settings → Acme Motion. Visitors with "reduce motion" set in their system always get a static page.

= Does it allow SVG uploads? =

No. The Acme Line icons are plain stroke SVG files inside the plugin (no scripts, no external references), shown through CSS masks in Elementor's icon picker. SVG uploads to the Media Library stay as WordPress configures them.

== Third-party resources ==

* Lenis 1.3.30, MIT licence, (c) darkroom.engineering. See assets/vendor/LICENSE-lenis.txt.
* Host Grotesk, SIL Open Font License 1.1. See assets/fonts/OFL.txt.

== Changelog ==

= 1.0.8 =
* Uploads up to 3840px wide are kept at full size (4K hero photos); WordPress still scales anything larger.

= 1.0.7 =
* Front-end styles load as one minified file (ac.min.css, built from font.css, ac-base.css and ac-widgets.css) instead of three. With SCRIPT_DEBUG on, the readable sources load instead. No visual change.

= 1.0.6 =
* Header: no underlines; hover and the current page show a soft tint behind the label. Dropdown tightened (shorter fade, lighter shadow). Logo 64/56/48px in the same 84/72/64px bar.
* Mobile and tablet menu: two-line burger that crosses into an X, rows rise in one after another, Services opens and closes with a chevron button (open by default on a service page), current page marked with a dot, the main button stays at the bottom.
* Section navigation uses the same tint instead of an underline.
* One button recipe everywhere: 52px, medium type, 3px corners, 16px icon box, colour-only hover with a 3px arrow nudge, 97% press; navy, acid, white, outline variants.

= 1.0.5 =
* New "Acme Backdrop" control on every container: faint brand patterns (perimeter rings, dot grid, survey grid) at 3-10% strength, or a slowly turning lattice. Process steps, Why Acme, light grey sections, mission panels and the footer call to action have one by default.
* Lattice backdrop (ac-lattice.js, canvas, no library): draws only while on screen, pauses in hidden tabs, still frame for reduced motion and phones.
* Buttons press to 97% on click; hover moves are shorter and only on devices that hover.
* Breadcrumbs, footer links and small text links have hit areas of at least 24px.
* Section navigation on phones returns to its start at the top of the page.

= 1.0.4 =
* Site Navigation: the page you are on is highlighted in the dropdown (blue on light grey, with a dot).

= 1.0.3 =
* Photo plate: the card over a photo keeps its 12px inset on both sides. Elementor's container width had stretched it to the full frame.

= 1.0.2 =
* Photo band: the link now sits under the text at every screen width (it was above the text on desktop).

= 1.0.1 =
* Section Navigation: the bar now moves below the header while it is pinned (the pinned state was never detected in Elementor, so the header covered it). It also sits below the WordPress admin bar for logged-in users.

= 1.0.0 =
* First release: seven widgets, motion controls, image focal point, Site Settings tab, kit media importer, Host Grotesk font, Acme Line icon set.
