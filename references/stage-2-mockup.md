# Stage 2: mockup and approval

Goal: an interactive, high-fidelity mockup of every page, in the client's real words and photographs, that the
user explicitly approves. It then becomes the single source of truth for the build and for verification.

## Form of the mockup

- **Static HTML/CSS/JS**, one folder per page (`about/index.html`, `services/<slug>/index.html`), served locally
  (`npx serve` or any static server) and shown in the browser pane. Plain HTML lets the user review quickly; say
  so when they ask whether the site "will be HTML": the build is native Elementor (stage 3).
- **Write it as Elementor will build it.** Each section is a container with a component class; inner boxes are
  flex or grid containers; text is heading/paragraph elements; images are `<img>` with `srcset`, `alt` and an
  `object-position` focal point. This keeps the stage 3 conversion mechanical (see `examples/kit-builder/`).
- **One design system** in CSS custom properties: colour roles, one or two font families, a fluid type scale,
  spacing (section padding, gutter, gaps), radius, container width. Every value later becomes an Elementor global
  or a container setting, so avoid one-off values.
- **Inner pages are generated** from the approved homepage's header and footer plus shared inner-page pieces
  (the reference project used a small Python generator; it is not bundled because it held the client's copy). Wording comes from
  `CONTENT-INVENTORY.md`, never retyped.

## Order

1. **Homepage first**, desktop + tablet + mobile. Present it with full-page screenshots at 1440, 1024, 768 and 390
   (and 320), the local URL, and a short notes file (`HOMEPAGE-MOCKUP.md`): structure, design system, motion table
   per breakpoint, photography, deviations from the reference and why, checks run. **Stop for approval.**
2. Apply feedback in place. Keep backups of files before large changes (`cf.before-<change>.css`).
3. **All other pages** in the approved system, then present them the same way (`PAGES-MOCKUP.md`). **Stop for
   approval.** Approval of one aspect (scrolling, header) is not approval of the pages.
4. Refinement passes the user asks for (icons, scrolling, header, performance) each end with their own notes
   section and checks.

## Motion in the mockup

- **Hero preset first.** Start the homepage hero from `templates/hero-motion.html` and the values in
  `hero-motion.md` (settle, cursor depth, cursor light, scroll sink, photo parallax) unless the brief says
  `Hero motion: calm` or `none`. It uses plain JS with the plugin's own `data-hero*` hooks, so stage 3 maps it
  one to one. Note it in the motion table as "Hero preset, intensity 1" and show it working with a real mouse
  when presenting the homepage.
- Prototype motion may use GSAP + ScrollTrigger (`gsap-scrolltrigger` skill) for speed: pinned horizontal rows
  (`pin`, `scrub`, `ease: "none"`, travel measured live, `invalidateOnRefresh`), reveals, parallax, cursor depth
  (`quickTo`), smooth scrolling with Lenis. Decide early whether the shipped plugin may use the same library
  (licence, see `lessons-learned.md`); the reference project rebuilt the motion natively for WordPress.
- Every behaviour needs a reduced-motion and no-JS state where content is visible and usable.
- Touch devices: no hover-only information; hover effects gated with `@media (hover:hover) and (pointer:fine)`.
- Use `emil-design-eng` for interaction details: strong ease-out (`cubic-bezier(.23,1,.32,1)`), 150–250 ms UI
  transitions, `scale(.97)` press, no animation on high-frequency actions.

## Photography

Real or generated photos in every slot (no grey boxes, no stock with other brands visible). Follow
`references/images.md`. Name files `<client>-<page>-<subject>-<width>.webp`, give each its own alt text, and record
masters and the prompt per slot.

## Checks before each approval request

- Wording: `check-wording.py` reports 0 missing lines.
- Layout sweep at 320–2560: no horizontal overflow, nothing outside the viewport, no clipped headings, tap targets
  at least 24px (44px for menu controls), no console errors (`scripts/qa/shots.mjs` works on the mockup too).
- One H1 per page, correct `aria-current` in the nav, every internal link returns 200, anchors resolve.
- `impeccable`'s detector or critique pass; fix real findings and list the ones left with reasons.
- Motion on and reduced motion both checked.
- Say which browsers were not tested (Safari and Firefox were unavailable on the reference project).

## Done when

The user has written that the pages are approved. Record the date in memory. From now on the mockup folder is
read-only except for changes the user requests, and every later change is made in both the mockup and the build.
