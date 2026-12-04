# Elementorize

A Claude Skill that turns reference websites and a client's own copy into an original website design. Once you
approve the design, it rebuilds it as a fully editable Elementor site on the unmodified Hello Elementor theme.

**Interactive guide:** open [`docs/index.html`](docs/index.html), or the GitHub Pages copy of it if Pages is
enabled for this repository. The guide is an animated diagram of the five stages and the files each one produces.

## What you get at the end

- An import-ready **Elementor kit** with native containers, headings, buttons and images, so everything stays
  editable in Elementor.
- **One companion plugin ZIP** for the few things Elementor cannot do natively: custom widgets, motion controls,
  icons, a self-hosted font and a 4K image threshold.
- A **media ZIP**, install and admin docs, and a **verified clean import** on a fresh WordPress install.

## How it works

| Stage | What happens | Gate |
|---|---|---|
| 1. Research | Read the references and the client's content, and write the brief | You confirm the brief |
| 2. Mockup | Build a static HTML prototype, then iterate on it | You approve the design |
| 3. Build | Convert the prototype to native Elementor, adding a companion plugin only where needed | Every page matches the mockup |
| 4. Package | Kit ZIP, plugin ZIP, media ZIP and docs | Licences checked, no secrets |
| 5. Verify | Clean install, screenshot comparison, CSS equivalence check, Lighthouse | Results reported as measured |

The approved mockup is the single source of truth: the build is a conversion, never a redesign. Nothing is deployed,
installed or published without your explicit approval.

## Install

Clone the repository into your Claude skills folder:

```bash
git clone https://github.com/Alt-NeoCoder/elementorize ~/.claude/skills/elementorize
```

On Windows the folder is `%USERPROFILE%\.claude\skills\elementorize`. Claude picks the skill up the next time a
session starts; ask for something like *"design a site from these three references and build it in Elementor"*,
or start your message with `/elementorize` to make sure the skill is used.

**Best results:** fill in [`templates/brief.md`](templates/brief.md) and paste it into the session. It covers the
client, their copy, references and what to take from each, pages, Elementor version and which sites Claude may
touch, plus short prompts for starting part-way through and how to answer at the gates.

### Using Codex

Codex reads the same `SKILL.md` format, so the same repository works. Clone it into your Codex skills folder:

```bash
git clone https://github.com/Alt-NeoCoder/elementorize ~/.codex/skills/elementorize
```

Some Codex versions read `~/.agents/skills/` instead (or `.agents/skills/` inside a project); check
[the Codex skills docs](https://developers.openai.com/codex/skills) for your version, then restart Codex. Invoke it
with `$elementorize` or let Codex pick it from the request. The skill's text is written for Claude Code: where it
mentions Claude Code tools or subagents, Codex uses its own equivalents. It has not been tested end to end in Codex.

Read [`references/setup.md`](references/setup.md) for the tools each stage needs: Python 3.10+ (Pillow, NumPy,
Beautiful Soup), Node 20+ with Google Chrome (puppeteer-core, Lighthouse), a local PHP, WordPress and WP-CLI for the
clean-install test, and Real-ESRGAN (optional, for hero upscaling).

## Repository layout

```
SKILL.md              entry point Claude reads first
references/           one file per stage, plus images, staging, lessons learned and the widget map
scripts/              build_css, package_plugin, finalize_kit, clone_plugin, hero_grade, local-wp, qa/
templates/            client brief, kit config and installation guide templates
examples/             an anonymised reference build ("Acme"): companion plugin, kit builder, docs
docs/index.html       the interactive guide
```

The `examples/` folder comes from a real 12-page corporate site build, anonymised: the client is renamed
"Acme" and its contact details are placeholders. Start a new client's plugin from it with:

```bash
python scripts/clone_plugin.py ./out --brand "Nimbus" --css nb --php NBE
```

## Licensing and safety rules the skill follows

- No Elementor Pro files are bundled, and Pro licensing is never bypassed. The kit works with free Elementor
  plus the companion plugin.
- Distributed plugins never contain credentials, API keys or licence keys.
- SVGs are sanitised, and unrestricted SVG uploads are never enabled.
- Indexing restrictions on staging sites are never removed to raise a Lighthouse score.

## Licence

GPL-2.0-or-later, the same licence as WordPress and Elementor (see [LICENSE](LICENSE)). Bundled third-party files
keep their own licences: Lenis (MIT) and Host Grotesk (SIL OFL 1.1).
