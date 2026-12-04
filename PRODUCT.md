# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Static HTML, CSS and JavaScript in one file (`docs/index.html`), served by GitHub Pages. three.js (MIT) loaded from a CDN for the animated diagram, as the user asked.

## Users

WordPress freelancers and small agencies who build Elementor sites for clients and use Claude Code. They want a repeatable process from "here are some sites I like" to a handoff the client can edit.

## Product Purpose

Elementorize is a Claude Skill. It turns reference websites and a client's own copy into an original design, gets that design approved as an HTML mockup, rebuilds it as native Elementor on the unmodified Hello Elementor theme, packages it (kit ZIP, one companion plugin ZIP, media ZIP, docs) and proves a clean import works. Success for the guide: a visitor understands the five stages and the approval gates in under a minute, then copies the install command.

## Positioning

The approved mockup is the single source of truth, and the build is a conversion, never a redesign. Claude stops at five named gates (direction, homepage mockup, all pages, any write to a real site, costs and accounts) and waits for an explicit yes. Everything stays native and editable in Elementor; custom code lives in one companion plugin.

## Operating Context

Claude Code sessions on the freelancer's machine, a local WordPress for building, a staging site for deploys, the client approving mockups in a browser.

## Capabilities and Constraints

- Five stages: research, mockup, build, package, verify. Five gates.
- Never bundles Elementor Pro files, licence keys or credentials; sanitised SVGs only; never lifts staging noindex.
- The repo's examples are an anonymised real build ("Acme"); nothing in it names the real client.
- Licence GPL-2.0-or-later.

## Brand Commitments

- Name: Elementorize. Tagline in SKILL.md: "Turn references and a client's content into an approved design, then elementorize it."
- Visual reference the user made binding for the guide: the "Mew" website as pinned on Pinterest (pin 753719687676784775): fun, loud, very interactive. The guide takes that energy but must stay original: no cat mascot, no copy, logo or artwork from that site.

## Evidence on Hand

No testimonials, users, download counts or benchmarks exist. Do not invent any. The only real numbers are structural: 5 stages, 5 gates, the files in the repo.

## Product Principles

1. Approval before building: nothing ships past a gate without a yes.
2. Native first: editable in Elementor, not screenshots or HTML blobs.
3. Report only what was verified.
4. Smallest complete change.
