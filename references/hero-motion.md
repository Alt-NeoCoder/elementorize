# Hero motion preset

The homepage hero of the reference build moves in four layers: the photo settles in on load, the photo, copy and
details follow the mouse at different depths under a soft light, and the hero sinks away as the page scrolls.
Other photos drift inside their frames (parallax). This file is that preset with its exact values, so every new
project starts from a hero that already feels alive instead of a static banner.

## When it applies

- **On by default** for the homepage hero mockup in stage 2 (and any other full-bleed photo hero), unless the
  brief says `Hero motion: calm` or `none`, the direction is deliberately still (a Read or Operate surface, a
  sober legal or medical brand), or the hero has no photograph.
- It is part of the mockup, so the user approves it at gate 2 like everything else. If they say "less motion",
  lower the intensity (below) before removing layers; if they say "no motion", drop the preset entirely.
- `calm` means: settle-in and scroll sink only, no cursor depth or light, intensity 0.

## The layers and their values

| Layer | What moves | Value | Where |
|---|---|---|---|
| 1. Settle | photo scales from `base + .08` to `base` | 1800 ms, `cubic-bezier(.25,.46,.45,.94)`; `base` is 1.03 with cursor depth, 1 without | all sizes |
| 1. Settle | copy items (`data-reveal="hero"`) fade up 24 px | 700 ms, delay 150 ms + 100 ms per item, `cubic-bezier(.215,.61,.355,1)` | all sizes |
| 2. Cursor depth | photo moves against the mouse | up to -24 px x, -16 px y, smoothing 0.25 s | desktop, mouse only |
| 2. Cursor depth | copy moves with the mouse | up to 12 px x, 8 px y, smoothing 0.22 s | desktop, mouse only |
| 2. Cursor depth | details (badges, shapes) move further | up to 10 px x, 10 px y, smoothing 0.2 s | desktop, mouse only |
| 3. Cursor light | soft radial light follows the pointer | 64vmax circle, screen blend, 16% to 0, smoothing 0.28 s, fades in on enter | desktop, mouse only |
| 4. Scroll sink | photo wrapper moves down | 0 to 14% while the hero scrolls out (tablet: half) | desktop and tablet |
| 4. Scroll sink | copy moves up and fades | 0 to -90 px, opacity 1 to 0.35 (tablet: half) | desktop and tablet |
| Parallax | other photos drift inside their frame | ±6% of the frame, image held at `scale(1.14)` (tablet: half) | desktop and tablet |

All cursor values are multiplied by the **intensity** (default 1, range 0 to 2). Smoothing is exponential
(`1 - exp(-dt / tau)`), so the layers lag the mouse slightly and come to rest on their own; the animation loop
stops when nothing is moving.

Above intensity 1.2 raise `base` (for example 1.05), or the photo's edge shows when it moves 24 px.

## Rules that keep it safe

- **Mouse only.** Cursor depth and light run only under `(hover: hover) and (pointer: fine)` and at least 768 px
  wide, and ignore `pointerType` other than `mouse`. Touch screens get the settle and (on tablets) the sink.
- **Phones:** settle-in only. No scroll-linked motion below 768 px.
- **Reduced motion:** nothing moves; the hero is the final, still frame.
- **No JavaScript and inside the Elementor editor:** fully visible and static. Never hide content with CSS and
  rely on the script to show it.
- **LCP:** the hero photo is never faded in (`opacity: 0`) or lazy-loaded; it only scales. Keep
  `fetchpriority="high"`, eager loading and a separate mobile crop (Hero Media widget does this).
- **Transforms only.** Cursor depth uses the `translate` property, settle uses `transform`, so they compose;
  never animate `top`, `left`, `margin` or `background-position`.
- **Readability.** The copy must stay readable at every point of the motion: keep the gradient overlay that sits
  between photo and text, and check contrast with the light on.
- **Licence.** No GSAP in the shipped plugin (see `lessons-learned.md`); this preset is plain JS. The mockup may
  use the same plain JS (below) so stage 3 is a one-to-one conversion.

## In the mockup (stage 2)

Copy `templates/hero-motion.html`: it holds the markup hooks, the CSS and the script, and runs on its own. The
hooks are the same ones the companion plugin prints, so nothing is renamed in stage 3.

```html
<section class="hero" data-hero data-ac-cursor="1">
  <div class="hero__media" data-hero-media><img data-hero-img src="hero.webp" alt="..." fetchpriority="high"></div>
  <div class="hero__shade" aria-hidden="true"></div>
  <div class="hero__light" data-hero-light aria-hidden="true"></div>
  <div class="hero__copy" data-hero-copy>
    <h1 data-reveal="hero">...</h1><p data-reveal="hero">...</p><a data-reveal="hero" href="#">...</a>
  </div>
  <div class="hero__badge" data-hero-deco>...</div>
</section>
```

Record it in the mockup's motion table (`HOMEPAGE-MOCKUP.md`) as "Hero preset, intensity 1" plus any change.

## In Elementor (stage 3)

| Mockup hook | Elementor setting (companion plugin; the section is named after the brand, e.g. *Acme Motion Effects*) |
|---|---|
| `data-hero` + `data-ac-cursor` on the hero section | hero container → Advanced → *<Brand> Motion Effects* → **Cursor-responsive hero** on, **Cursor intensity** |
| `data-hero-media` / `data-hero-img` | **Hero Media** widget inside that container (art-directed photo, overlay) |
| `data-hero-light` | Hero Media → **Cursor light** on, **Cursor light colour** |
| `data-hero-copy` | copy container → Motion Effects → **Hero layer: Copy (follows cursor, drifts up)** |
| `data-hero-deco` | badge or shape → Motion Effects → **Hero layer: Detail (follows cursor further)** |
| `data-reveal="hero"` | each heading, text and button → Motion Effects → reveal **Hero entrance (on load)** |
| `data-parallax="6"` on other photos | image or container → Motion Effects → **Photo parallax** on, **Parallax distance (%)** 6 |

The prefixes follow the plugin: after `clone_plugin.py --css nb`, the attribute is `data-nb-cursor` and the
classes are `nb-...`; the `data-hero*` hooks keep their names.

## Checks

- Real mouse in a real browser at 1440 and 1024: layers move in opposite directions (photo against, copy and
  details with), come to rest after the mouse stops, and return to centre when it leaves.
- Scroll: copy rises and fades, photo sinks, nothing jumps at the end of the hero.
- 768 and 390: no cursor effects; 390 has no scroll motion.
- Reduced motion (DevTools rendering panel): everything still and visible.
- Lighthouse: the hero photo is the LCP element and is not delayed by the settle; CLS stays 0.
- Editor: the hero is static and editable.
