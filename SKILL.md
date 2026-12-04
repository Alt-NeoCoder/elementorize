---
name: elementorize
description: >-
  Turns reference websites and a client's own copy into an original, approved website design, then into a fully
  editable Elementor website on the unmodified Hello Elementor theme: an import-ready Elementor kit, one companion
  plugin ZIP for the few custom widgets and motion controls, a media ZIP, install docs and a verified clean import.
  Use when the user wants a WordPress/Elementor site designed from reference URLs or screenshots, wants an approved
  HTML mockup converted to native Elementor, wants an Elementor template kit or companion widget plugin packaged,
  or wants an Elementor build checked against its mockup.
---

# Elementorize

Turn references and a client's content into an approved design, then elementorize it.

Design an original site from references and real client content, get it approved as a mockup, rebuild it in
native Elementor, package it so anyone can import it, and prove the import works. The approved mockup is the
single source of truth from the moment it is approved: the build is a conversion, never a redesign.

Read the stage file before starting each stage. `references/setup.md` lists what must be installed first.
If the user pastes a filled `templates/brief.md`, treat its answers as the gate 1 inputs and ask only about what
it leaves out that would change the result.

## The five stages

| # | Stage | Ends with | Read | Supporting skills (see `references/skills-inventory.md`) |
|---|---|---|---|---|
| 1 | References and content | content inventory, product brief, direction | `references/stage-1-research.md` | `impeccable` (context, new-work), browser |
| 2 | Mockup and approval | approved interactive mockup, all pages | `references/stage-2-mockup.md`, `references/images.md` | `impeccable`, `design-taste-frontend`, `gsap-scrolltrigger`, `emil-design-eng`, Ponytail rules |
| 3 | Elementor build | local WordPress matching the mockup | `references/stage-3-build.md` | WordPress skills, `emil-design-eng`, Ponytail rules |
| 4 | Packaging | kit ZIP, plugin ZIP, media ZIP, docs | `references/stage-4-package.md` | none |
| 5 | Verification and handoff | clean-install report, comparison, QA | `references/stage-5-verify.md`, `references/staging-deploy.md` | browser skills |

`references/lessons-learned.md` holds the decisions that only came after earlier approaches failed. Read it once
before stage 3; most of its rules save a day each.

## Gates: stop and wait for an explicit yes

1. **Direction** (end of stage 1), only if a missing answer would change the result: reference to follow,
   pages in scope, wording to keep, brand assets, Elementor Pro or PRO Elements.
2. **Homepage mockup** (desktop, tablet, mobile). Do not build other pages before it is approved.
3. **All pages mockup.** Do not open WordPress for building until the user says the pages are approved.
   Approvals of parts ("scrolling approved") are not approval of the pages.
4. **Any write to a real WordPress site**: installing or updating plugins, importing, uploading media, editing
   or publishing pages, changing settings. Approval covers the named site and the named steps only. A site the
   user has called off limits stays off limits until they say otherwise in chat.
5. **Costs and accounts**: paid plans, quota upgrades, new accounts. Never upgrade; ask.

Between gates, work without asking. Ask a focused question only when the answer materially changes the result.

## Decision rules

- **Client words, verbatim.** Use the client's existing copy word for word unless the user asks for rewriting.
  Never invent facts, figures, testimonials, clients or certifications; list unverified claims for the user.
- **Original design.** Take layout ideas, rhythm and interaction patterns from references; never copy a
  reference's brand, logo, photography or text. Follow the user's explicit reference instructions over the
  supporting skills' house defaults (for example their colour dealing or pill buttons).
- **Native first.** Every heading, text, image, button, icon, list, form, menu and layout box is a native Elementor
  element with its values in panel settings (global colours and fonts, container grid and flex settings per
  breakpoint). A custom widget only when native widgets cannot reproduce the behaviour, and then with full
  content and style controls. Never whole sections as HTML widgets, shortcodes, iframes or screenshots.
- **Theme:** the original Hello Elementor, unmodified. No custom theme or child theme unless the implementation
  truly needs one; on the reference project it did not.
- **One companion plugin** holds every custom widget, control, script and style. Start it from
  `scripts/clone_plugin.py`, then delete what the new design does not use.
- **Licences before packaging.** Bundle only what may be redistributed (MIT, OFL, GPL). Never bundle Elementor Pro
  or PRO Elements files, licence keys, credentials or API keys. Check animation libraries' terms (GSAP's licence
  led the reference project to drop it from the plugin; see lessons-learned).
- **Hero motion by default.** A full-bleed photo hero gets the hero motion preset (`references/hero-motion.md`):
  photo settles in, photo, copy and details follow the mouse at different depths under a soft light, the hero
  sinks on scroll, other photos drift (parallax). Build it into the homepage mockup without asking, mouse-only
  and off for reduced motion; the user approves it at gate 2. Skip or tone it down only when the brief says
  `Hero motion: calm` or `none`, or the direction is deliberately still.
- **SVG:** ship sanitised, script-free SVG icons inside the plugin; never enable unrestricted SVG uploads.
- **Images:** the user may grant standing permission for the image pipeline (generate, upscale, grade, WebP,
  upload with alt text). Record it in memory and stop only for sign-in, quota or cost.
- **Report only what was verified.** Say what was checked, how, and what could not be checked. A Lighthouse score
  from a login, maintenance or password page is not a result.
- **Indexing:** never lift a staging site's intentional noindex to improve a score.
- **Smallest complete change** (Ponytail): reuse what exists, no new dependency for a few lines, delete unused code.

## Working conventions that held up

- Serve the mockup locally and show it in the browser pane; screenshot full pages at 1440, 1024, 768 and 390 for
  the approval message, plus the user's own widths if they report a problem.
- Keep one living notes file per stage (`HOMEPAGE-MOCKUP.md`, `PAGES-MOCKUP.md`, `REFINEMENT-REPORT.md`) with
  what changed, why, and what is unverified. They become the handoff docs.
- Version the plugin on every change (header, constant, readme Stable tag, changelog) and keep old ZIPs in
  `dist/old/` as restore points.
- The user signs in. Never type passwords. Let the user pick upload files in the browser pane, then verify the
  chosen file name and size before clicking Install.

## Files in this skill

| Path | Use |
|---|---|
| `references/skills-inventory.md` | every skill used on the reference project, its role, and how to get it |
| `references/setup.md` | one-time installs: skills, local WordPress, Node and Python tools, upscaler |
| `references/stage-*.md` | the procedure and checklist for each stage |
| `references/images.md` | photography: generation, upscaling to 4K, HDR-look grade, WebP, alt text |
| `references/hero-motion.md` | default hero motion preset: values, safety rules, Elementor mapping, checks |
| `references/staging-deploy.md` | installing and updating on a real staging site through the browser pane |
| `references/lessons-learned.md` | Elementor, WordPress and tooling pitfalls with their fixes |
| `references/native-widget-map.md` | which native widget or setting reproduces which mockup part |
| `references/example-brief.md` | a brief to paste into a new conversation |
| `scripts/` | generic tools: plugin cloning and packaging, CSS bundling, kit finalising, hero grading, QA |
| `templates/` | client brief (`brief.md`), hero motion demo (`hero-motion.html`), kit config and install-guide templates |
| `examples/` | the reference project's plugin, prototype-to-Elementor converter and docs, for reuse and study |
