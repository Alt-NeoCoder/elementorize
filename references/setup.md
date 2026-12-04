# Setup

One-time setup on the machine that runs Claude Code. Paths use `~` for your home folder.

## 1. This skill

Unzip so the folder is `~/.claude/skills/elementorize/` (with `SKILL.md` directly inside), then start a
new Claude Code session. Check with `/elementorize` or by asking "which skills do you have?".

## 2. Supporting skills (enable separately)

Install each into `~/.claude/skills/<name>/` from wherever you obtained it originally (the reference project did not
record their download sources; copy them from a machine that has them, or get them from their publishers).

| Skill | Needed for | Required? |
|---|---|---|
| `impeccable` | stage 1 context, stage 2 design and critique | strongly recommended |
| `taste-skill` (name `design-taste-frontend`) | stage 2 mockup quality rules | recommended |
| `gsap-scrolltrigger` (and the other `gsap-*` skills) | stage 2 prototype motion | if the mockup uses GSAP |
| `emil-design-eng` | interaction polish, stages 2–3 | recommended |
| `ponytail` | keeping code minimal, stage 3 | recommended |
| `wp-plugin-development`, `wp-accessibility-review`, `wp-performance-review`, `wp-security-review` | stage 3 plugin code and review | recommended |
| `threejs-animation`, `wp-playground-development`, `ui-styling` | special cases only | optional |
| `anthropic-skills:built-in-browser`, `anthropic-skills:chrome-browser` | browser work | built into the Claude desktop app |

Ponytail, if it was installed for Codex:

```powershell
Copy-Item -Recurse "$HOME\.codex\skills\ponytail" "$HOME\.claude\skills\ponytail"
```

## 3. Local WordPress for building and clean-install tests

Any local WordPress with WP-CLI works (LocalWP, Docker, wp-env). The reference project used a portable setup with
no database server:

1. Download (official sources): WordPress, PHP 8.x for your OS (Windows: the official non-thread-safe ZIP), WP-CLI
   (`wp-cli.phar`), the SQLite Database Integration plugin, Hello Elementor, Elementor, and PRO Elements or your
   Elementor Pro ZIP. Keep them in `wp-local/downloads/`.
2. Unpack WordPress into `wp-local/dev/`, the SQLite plugin into `wp-content/plugins/`, and copy its `db.copy` to
   `wp-content/db.php`.
3. Run WP-CLI through `scripts/local-wp/wp.sh <site-dir> <args>` (edit the PHP path in it), and serve the site with
   PHP's built-in server and `scripts/local-wp/router.php`:
   `php -S localhost:8881 -t wp-local/dev scripts/local-wp/router.php`
4. Install with `wp core install`, set permalinks to `/%postname%/`, install the theme and plugins from the ZIPs.
5. Keep local admin credentials in a git-ignored file; never put them in scripts, ZIPs or chat.

## 4. Node and Python tools

- Node 20+ and Google Chrome. In `scripts/qa/`: `npm install` (puppeteer-core, chrome-launcher, lighthouse). Copy
  `pages.example.json` to `pages.json` and list the site's pages. Set `CHROME_PATH` if Chrome is not found.
- Python 3.10+: `pip install beautifulsoup4 pillow numpy` (converter and hero grading).
- Git Bash on Windows: `export MSYS_NO_PATHCONV=1` before passing URL paths like `/` to scripts.

## 5. Images (optional, when generating or upscaling)

- Google Flow needs your Google account in the browser pane; higher resolutions may need a paid plan (Claude will
  ask, never upgrade).
- Real-ESRGAN ncnn-vulkan for local 4× upscaling: official release `realesrgan-ncnn-vulkan-20220424-windows.zip`
  (about 45 MB, BSD-3) from github.com/xinntao/Real-ESRGAN releases (v0.2.5.0); macOS and Linux builds are in the same
  release. Needs a Vulkan-capable GPU. Claude asks before downloading it.

## 6. Elementor Pro

Theme Builder (header, footer) and the Form widget need Elementor Pro. Use the client's licence on real sites. PRO
Elements (GPL, github.com/proelements/proelements) was used for local building on the reference project. Neither is
ever included in deliverables.
