# Skills inventory

Every skill used on the reference project (a 12-page corporate website, 23 Nov – 4 Dec 2026), verified from the project's six
conversation transcripts (Skill tool calls and loaded skill files) and its project files. "Loaded" means the skill's
instructions were loaded into the conversation; "read" means its files were read and applied without loading it.

## Verified skills

| Skill (exact name) | Where it came from | Used (dates) | Stage | What it contributed | Status in this package |
|---|---|---|---|---|---|
| `impeccable` v4.9.2 | user skills folder `~/.claude/skills/impeccable`, Apache-2.0. Upstream not recorded in the project (unverified: Paul Bakaus's Impeccable) | loaded 8×: 23 Nov, 27 Nov, 2 Dec | 1, 2 | project context script (`scripts/impeccable context`), `reference/new-work.md` and its world/visual and craft-floor references, `PRODUCT.md` / `DESIGN.md`, the design detector and critique pass on the mockups (fixed a skipped heading level, an accent side-stripe, tight line spacing) | **enable separately** (2.4 MB, maintained upstream; licence would allow bundling with its notice, but a copy would go stale) |
| `design-taste-frontend` (folder `taste-skill`, "tasteskill 2.5 / 2.5.1") | user skills folder `~/.claude/skills/taste-skill`; licence not stated in its files | loaded 27 Nov and 2 Dec (under both names) | 2 | anti-template rules for the mockup: one system, one section per screen, equal edges, real photography in every slot, hover micro-interactions, a checker mindset. The user's brief overrode its house defaults (pill buttons, dealt palettes, caption and address rules) | **enable separately** (39 MB; no licence file, so not redistributed) |
| `gsap-scrolltrigger` | user skills folder, MIT (frontmatter); "official GSAP skill" | loaded 2 Dec | 2 | prototype motion: pinned horizontal services row (`pin`, `scrub`, `ease:"none"`, live-measured travel, `invalidateOnRefresh`, `ignoreMobileResize`), reveals, parallax, `quickTo` cursor depth. Not used in the shipped plugin (licence decision) | **enable separately** (single SKILL.md; licence allows bundling, but it belongs to the GSAP skill set) |
| `emil-design-eng` | user skills folder; licence not stated | loaded 3 Dec (user asked for it by name) | 2, 3 | plugin 1.0.5 interaction refinements: strong ease-out `cubic-bezier(.23,1,.32,1)`, `scale(.97)` press, 240 ms nudges, hover only on fine pointers, 24px tap targets; plugin 1.0.6 header and button system timings | **enable separately** |
| `threejs-animation` | user skills folder; licence not stated | loaded 3 Dec (user asked for it by name) | 3 | evaluated for a background effect; led to the decision to draw the wireframe globe in canvas 2D (3 KB) instead of Three.js (about 170 KB) | **enable separately** (optional: only for real 3D scenes) |
| `wp-playground-development` | user skills folder | loaded 25 Nov | 5 | first local import tests with a `@wp-playground/cli` blueprint; replaced by the portable PHP + SQLite WordPress after blueprint problems (see lessons-learned) | **enable separately** (optional) |
| `ui-styling` (claudekit) | user skills folder, MIT / Apache-2.0 licence file | loaded 27 Nov (hero redesign session) | 2 | loaded alongside impeccable and taste-skill for the hero redesign; no specific output can be traced to it in the records (**contribution unverified**) | **not required**; enable separately if wanted |
| `anthropic-skills:built-in-browser` | Anthropic-managed plugin skill in the Claude desktop app | loaded 30 Nov, 2 Dec | 1, 2, 5 | browser pane use: studying references and the client site, Google Flow, wp-admin on staging (sign-in by the user, file picks, REST with nonce, Elementor editor JS) | **built into the Claude desktop app**; nothing to install |
| `anthropic-skills:chrome-browser` | Anthropic-managed plugin skill (Claude in Chrome extension) | loaded 3 Dec | 5 | loaded when the user first asked for the staging import; the user then asked to use the browser pane instead | **built in**; needs the Claude in Chrome extension if you prefer your own Chrome |

## Read and applied, not loaded

| Skill | Where | How it was used | Status |
|---|---|---|---|
| `ponytail` ("lazy senior dev mode", MIT, github.com/dietrichgebert/ponytail) | installed by the user into Codex's folder `~/.codex/skills/ponytail`, which Claude Code does not load | the user's briefs required it; its SKILL.md was read and its rules applied by hand: smallest complete change, reuse before adding, no new dependency for a few lines, delete unused code (a Ponytail review flagged an unused icon and a duplicate helper for removal). Its core rules are restated in this skill's SKILL.md | **enable separately**: copy the folder into `~/.claude/skills/ponytail` (see setup.md) |

## Named in briefs but not loaded

- "WordPress development skills, where available": the user's folder has `wp-plugin-development`,
  `wp-accessibility-review`, `wp-performance-review`, `wp-security-review`, `wp-wpcli-and-ops` and others, but the
  records show none of them loaded. WordPress standards were followed from the official handbooks instead. This skill
  recommends loading them at stage 3 (unverified on the reference project).
- `/autocompact` appears in one transcript; it is a Claude Code command, not a skill.

## Not skills (tools, libraries and services used)

| Item | Role | Licence / access |
|---|---|---|
| Elementor 4.4.2, PRO Elements 4.4.2, Hello Elementor 3.5 | build platform; PRO Elements for local building only | GPL; Elementor Pro is paid and never bundled |
| WP-CLI, portable PHP 8.3, SQLite Database Integration | local WordPress for building and clean-install tests | GPL / PHP licence |
| BeautifulSoup (Python) | mockup HTML → Elementor JSON converter | MIT |
| Puppeteer-core, chrome-launcher, Lighthouse | screenshots, comparison, layout sweep, audits | Apache-2.0 |
| GSAP 3.13 + ScrollTrigger | prototype motion only | GSAP standard licence (not redistributed in the plugin) |
| Lenis 1.3.30 | smooth scrolling in prototype and plugin | MIT, bundled in the example plugin |
| Host Grotesk | the project's typeface | SIL OFL 1.1, bundled in the example plugin |
| Google Flow (Nano Banana Pro / 2.1) | photo generation | Google account; 4K needs a paid plan |
| Real-ESRGAN ncnn-vulkan v0.2.5.0 (`realesrgan-x4plus`) | local 4× hero upscaling | BSD-3; download separately (45 MB) |
| Pillow, NumPy | hero grading (`scripts/hero_grade.py`) | open source |
| LiteSpeed Cache 7.9.4, Yoast SEO 29 | staging host cache and SEO meta | GPL; installed on staging with approval |

## What is bundled in this package

- Written for this skill: `SKILL.md`, `references/*`, `templates/*`, `scripts/clone_plugin.py`,
  `scripts/finalize_kit.py`, `scripts/build_css.py`, `scripts/package_plugin.py`, `scripts/qa/lib.mjs`.
- From the reference project (the user's own code, GPL-2.0+ where it is plugin code): `examples/acme-elements/`
  (with Lenis MIT and Host Grotesk OFL and their licence files), `examples/kit-builder/*`, `examples/docs/*`,
  `scripts/hero_grade.py`, `scripts/qa/{shots,compare,css-equiv,audit}.mjs` (made generic), `scripts/local-wp/*`.
- No third-party skill files are bundled. Install them as described in `setup.md`.
