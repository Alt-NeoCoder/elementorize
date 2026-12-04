# Installing the Acme Elementor kit

Time needed: about 15 minutes. Do this on a staging copy of the site first.

## What you need

| Item | Where it comes from |
|---|---|
| WordPress 6.8 or later, PHP 7.4 or later | your host |
| Hello Elementor theme (unmodified) | Appearance → Themes → Add New → "Hello Elementor" |
| Elementor 3.24 or later (built and tested with 4.4.2) | Plugins → Add New → "Elementor" |
| Elementor Pro features: Theme Builder (header, footer) and the Form widget | your own Elementor Pro licence, or PRO Elements (used to build this kit). Not included in this package. |
| `acme-elements-v1.0.8.zip` | this package |
| `acme-kit-media.zip` | this package (`kit/`) |
| `acme-elementor-kit-v1.0.0.zip` | this package |

Elementor Pro is a paid product. This package does not contain it, a licence key or any of its files.

## Before you start

1. Back up the site (files and database).
2. Settings → Permalinks: choose **Post name** and save. The kit's links use `/about/`, `/services/uniformed-guarding/` and so on.
3. Check that the site has no pages with the slugs `home`, `about`, `services`, `industries`, `contact`, `privacy-notice` or the six service slugs. The kit creates new pages; if a slug is taken, WordPress adds `-2` and some links will not match.

## Steps

### 1. Theme and plugins

1. Install and activate **Hello Elementor**.
2. Install and activate **Elementor** and your **Elementor Pro** (or PRO Elements).
3. Plugins → Add New → Upload Plugin → `acme-elements-v1.0.1.zip` → Install → Activate.
   On activation the plugin switches off Elementor's default colours and fonts (only if the site has not chosen yet), so the kit's global colours and fonts apply.

### 2. Photographs

Tools → **Acme Kit Media** → choose `acme-kit-media.zip` → **Import media**.

The 55 photographs are added to the Media Library with their alternative text, and WordPress creates the responsive sizes (srcset) for each one. This takes a minute or two. Running it twice does not duplicate anything.

Why this step exists: Elementor's kit importer downloads every image from the address it had on the site that exported the kit. That site was a local build, so those addresses cannot be reached. This step adds the images first and tags them so the kit import uses them.

### 3. The kit

Elementor → Tools → **Import / Export Kit** → Import → upload `acme-elementor-kit-v1.0.0.zip`.

- Select everything: Site Settings, Templates, Content.
- If Elementor asks about conflicting header or footer conditions, choose the Acme Header and Acme Footer.
- If it lists plugins to install, the three it names are Elementor, PRO Elements and Acme Elements. If you use Elementor Pro instead of PRO Elements, keep Elementor Pro; nothing else is needed.

When the import finishes, Acme Elements completes three things the kit format does not carry:

- puts the six service pages under **Services** (`/services/uniformed-guarding/` …),
- assigns the **Main** menu to the header menu location,
- sets **Privacy Notice** as the site's privacy policy page (only if the site has no published one).

It touches only pages the kit import created.

### 4. Check

Open the site in a private window and check:

- [ ] The home page shows the hero photo, the navy header, and the services row moves sideways as you scroll.
- [ ] Every link in the header menu and footer opens a page (no 404).
- [ ] Settings → Reading shows "Home" as the homepage.
- [ ] The enquiry form on Contact submits and the email arrives. The kit sends it to hello@acme.example; change the recipient in the form widget (Actions After Submit → Email) if enquiries should go elsewhere. Email delivery depends on the host's mail setup (an SMTP plugin is usually needed).
- [ ] On a phone, the menu opens from the burger button.

## If something is wrong

| Problem | Fix |
|---|---|
| Photos show as grey placeholders | Step 2 was skipped or ran after the kit. Run Tools → Acme Kit Media, then import the kit again with Content only. |
| Service pages open at `/uniformed-guarding/` | Run `wp acme finish-kit`, or set each service page's Parent to Services (Page → Page Attributes). |
| Fonts look like Arial | Elementor → Settings → General: tick "Disable Default Fonts" and "Disable Default Colors". |
| Layout looks unstyled after an update | Elementor → Tools → Regenerate CSS & Data, then clear any page cache. |
| Header or footer missing | Templates → Theme Builder: the Acme Header and Footer need the condition "Entire Site". |

## Undo

Elementor → Tools → Import / Export Kit → **Remove the kit** removes what the import added (pages, templates, site settings). The photographs from step 2 stay in the Media Library; delete them there if you need to.
