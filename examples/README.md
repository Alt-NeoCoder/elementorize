# Examples from the reference project

Files from the reference build (a 12-page corporate website for a security company), anonymised: the client is
renamed "Acme" and its contact details are placeholders. They are here to be reused and studied, not run as-is:
page lists and class maps are specific to that project. The page generator that held the client's copy is left out.

| Folder | What it is | How to reuse it |
|---|---|---|
| `acme-elements/` | the companion plugin, version 1.0.8 (GPL-2.0+): 7 widgets, Motion Effects controls on every element, Site Settings motion tab, image focal point, container backdrops, kit media importer and post-import fixes, header/menu/button system, icon library, Host Grotesk (OFL), Lenis (MIT) | `python scripts/clone_plugin.py <out> --brand "Acme"` copies and renames it; then delete what the new design does not use. The minified bundle `ac.min.css` is not included: rebuild it with `scripts/build_css.py` |
| `kit-builder/` | prototype → Elementor pipeline: `build-kit.py` (HTML → Elementor JSON), `layout.py` (component layouts as native settings per breakpoint), `import-site.php` (writes globals, pages, Theme Builder, menu, templates), `build-media.php` / `import-media.php` / `list-media.py` (media ZIP), `package-complete.py`, `clean-install-test.sh`, `icons.py` (line-icon set), `check-wording.py` (wording contract check) | copy into the new project, then change the page list, the component class map in `build-kit.py` and the rules in `layout.py` |
| `docs/` | the handoff docs as delivered: START-HERE, INSTALLATION, ADMIN-GUIDE, DEVELOPER-GUIDE, LICENSES, CHANGELOG, REFINEMENT-REPORT | models for tone and coverage; `templates/INSTALLATION.template.md` is the generic version |

Known stale line in `docs/INSTALLATION.md`: step 1.3 names `acme-elements-v1.0.1.zip` while the package
contains a later version. Use the version-free wording of the template.
