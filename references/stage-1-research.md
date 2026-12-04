# Stage 1: references and content

Goal: know exactly what the client says, what they sell, and which ideas to borrow, before drawing anything.

## Inputs to collect (ask once, together, only for what is missing)

| Input | Why it matters | If missing |
|---|---|---|
| Reference URLs or screenshots | layout and interaction ideas | ask; a site with no reference gets its direction from `impeccable`'s new-work flow |
| The client's current site or copy | the words to keep | crawl the current site; ask only if there is none |
| Logo, brand colours, fonts | identity | derive a palette from the logo and say it is a proposal |
| Pages in scope | effort and sitemap | propose a sitemap from the content; ask only if pages are ambiguous |
| Keep the wording word for word, or rewrite? | changes every later check | default: word for word |
| Elementor Pro or PRO Elements available? | header, footer and form need Theme Builder and Form | ask; it decides the build path |
| Where may you write? (local only, staging host, never live) | approval scope | default: local only |

## Steps

1. **Load design context.** Run `impeccable`'s context step (its `scripts/impeccable context`) and read its
   `reference/new-work.md` (and the world/visual references it points to) when starting a new design. If the project
   has no `PRODUCT.md` / `DESIGN.md`, write them: who the client serves, what they sell, tone, constraints.
2. **Study the references** in the browser pane (`anthropic-skills:built-in-browser`). For each reference record,
   in a notes file: grid and container width, section rhythm, type scale and pairing, radius, colour roles, image
   treatment, header behaviour, signature interactions (pinned rows, cursor depth, reveals). Take screenshots of
   the parts you will borrow. Note what you will deliberately not copy (brand, logo, photos, text).
3. **Inventory the content.** Fetch every page of the client's current site logged out and write
   `CONTENT-INVENTORY.md`: one block per page with its title and every visible text node, image alt text, link
   targets, phone numbers, addresses, form fields. Header and footer once. This file is the wording contract;
   later `examples/kit-builder/check-wording.py` proves every line is present in the mockup.
4. **Flag facts to verify.** Claims taken from old pages (response times, certifications, guarantees, years,
   counts) go into a list for the client. Never add facts the content does not contain; leave out stats,
   testimonials and logos that cannot be verified.
5. **Propose the sitemap** (an HTML page or table) when pages are added, merged or removed, and get it approved
   before mockups if the structure changes.
6. **Write the direction** in a short notes file: what is borrowed from which reference, the palette with roles,
   the type pairing, radius rule, motion principles, and the deviations from the reference with reasons.

## Done when

- `CONTENT-INVENTORY.md` covers every page in scope with 0 missed text nodes.
- The direction notes and the facts-to-verify list exist.
- Any question whose answer changes the design has been asked and answered.
