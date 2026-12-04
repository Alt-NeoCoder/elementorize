# Installing the {Client} Elementor kit

Time needed: about 15 minutes. Do this on a staging copy of the site first.

## What you need

| Item | Where it comes from |
|---|---|
| WordPress {6.8} or later, PHP {7.4} or later | your host |
| Hello Elementor theme (unmodified) | Appearance → Themes → Add New → "Hello Elementor" |
| Elementor {3.24} or later (built and tested with {4.4.2}) | Plugins → Add New → "Elementor" |
| Elementor Pro features: Theme Builder (header, footer) and the Form widget | your own Elementor Pro licence. Not included in this package. |
| `{slug}-v{version}.zip` | this package |
| `{client}-kit-media.zip` | this package |
| `{client}-elementor-kit-v{kit-version}.zip` | this package |

Elementor Pro is a paid product. This package does not contain it, a licence key or any of its files.

## Before you start

1. Back up the site (files and database).
2. Settings → Permalinks: choose **Post name** and save.
3. Check that the site has no pages with the slugs {list}. If a slug is taken, WordPress adds `-2` and links break.

## Steps

1. **Theme and plugins.** Install and activate Hello Elementor, Elementor, Elementor Pro, then Plugins → Add New →
   Upload Plugin → `{slug}-v{version}.zip` → Install → Activate.
2. **Photographs.** Tools → **{Client} Kit Media** → choose `{client}-kit-media.zip` → Import media.
   (Elementor's kit importer would otherwise try to download each image from the site the kit was made on.)
3. **The kit.** Elementor → Tools → Import / Export Kit → Import → upload the kit ZIP. Select Site Settings,
   Templates and Content. If asked about header or footer conditions, choose the {Client} Header and Footer.
   Afterwards the plugin sets page parents, the header menu location and the privacy page (only pages the import
   created).
4. **Check** in a private window:
   - [ ] Home shows the hero photo and the header; the main interactions work.
   - [ ] Every header and footer link opens a page (no 404).
   - [ ] Settings → Reading shows "Home" as the homepage.
   - [ ] The form on Contact submits and the email arrives at {email} (change it in the Form widget → Actions
         After Submit → Email). Delivery depends on the host's mail setup; an SMTP plugin is usually needed.
   - [ ] On a phone, the menu opens and closes.

## If something is wrong

| Problem | Fix |
|---|---|
| Photos are grey placeholders | Step 2 was skipped or ran after the kit: run it, then import the kit again with Content only. |
| Child pages open at the wrong URL | `wp {prefix} finish-kit`, or set each page's Parent in Page Attributes. |
| Fonts look like Arial | Elementor → Settings: tick "Disable Default Fonts" and "Disable Default Colors". |
| Layout unstyled after an update | Elementor → Tools → Regenerate CSS & Data, then clear the page cache. |
| Header or footer missing | Templates → Theme Builder: both need the condition "Entire Site". |

## Undo

Elementor → Tools → Import / Export Kit → **Remove the kit** removes the pages, templates and site settings the import
added. The photographs stay in the Media Library.
