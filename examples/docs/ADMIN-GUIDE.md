# Editing the Acme site

Everything on the site is edited in Elementor: open a page, click **Edit with Elementor**, click any text, photo or section, and change it in the panel on the left. No code is needed for anything below.

## Text, links and buttons

- **Headings and paragraphs:** click the text on the page and type, or edit it in the panel.
- **Buttons:** Content tab → Text, Link, Icon. Colours come from the Global Colours (see below).
- **Links in a list** (the services rows, footer links): each line is a Heading widget with a link. Change the text and the Link field.

## Photographs

- Click the photo → Content → **Choose image** opens the Media Library. Replace the picture and fill in its **Alternative text** in the Media Library (it describes the photo for screen readers and search).
- **Focal point** (Image → Style → Focal point X / Y): which part of a cropped photo stays in view. Set it per device with the monitor icon (desktop, tablet, phone).
- **Hero photos** use the Acme **Hero Media** widget: Photo (desktop and tablet), Phone crop (optional), Alternative text, Load first (keep this on for the hero, it makes the page appear faster), Cursor light, Overlay and Overlay opacity.

Use WebP or JPEG photos about 2400 px wide. WordPress makes the smaller sizes itself.

## Colours and fonts for the whole site

Site Settings (the ☰ menu at the top left of the editor → Site Settings):

**Global Colours**

| Name | Use |
|---|---|
| Corporate Blue `#1769AA` | links, accents |
| Deep Blue `#102A43` | headings |
| Body Text `#33475B` | paragraphs |
| Acid (primary button) `#C6FF00` | main buttons |
| Acid (pressed) `#B4EA00` | main button hover |
| Navy Night `#0B1B2B` | header, dark sections, text on acid |
| Drench Blue `#0E4A80` | blue sections |
| Sky (on dark) `#A9CBEA` | small text on dark sections |
| Tone Grey `#637387` | secondary text |
| Line `#D9E1E9` | rules and borders |
| Mist `#F2F5F8` | light grey sections |
| White | |

**Global Fonts** (all Host Grotesk, served from the site itself): Display, Title, Body, Button, Hero, Hero (inner pages), Display XL, Display Small, Closing Title, Card Title, Lead.

Changing a global colour or font changes it everywhere it is used.

## Header and footer

Templates → Theme Builder → **Acme Header** / **Acme Footer** → Edit.

- **Menu:** the header uses the WordPress menu **Main** (Appearance → Menus). Add, remove or reorder pages there. The Site Navigation widget also has its own Fallback links, used only if no menu is chosen.
- **Phone number, email, address** in the footer are plain text widgets.

## The enquiry form

Contact page → click the form.

- **Fields:** Content → Form Fields. Add, remove or reorder; the checkbox list of services is the "Your enquiry is about" field.
- **Where enquiries go:** Actions After Submit → **Email** → To. It is set to `hello@acme.example`.
- **Privacy note** under the form is the "Privacy note" field (HTML).

Email delivery depends on your host. Install an SMTP plugin if test enquiries do not arrive.

## Motion

Motion is set per element: select a section, widget or photo → **Advanced** → **Acme Motion Effects**. Motion never plays inside the editor (so editing stays easy) and is switched off for visitors who ask their device to reduce motion.

| Control | What it does |
|---|---|
| Entrance | the element fades and rises in when it scrolls into view (heading, text, image, hero or none) |
| Duration, Delay, Rise distance, Easing, Starts when | timing of the entrance |
| Photo parallax, Parallax distance | the photo moves slightly slower than the page |
| Depth | the element drifts gently as you scroll past |
| Exit blur | the element softens as it scrolls out of view |
| Section opens out | the section grows from an inset card to full width as it arrives; Start inset sets how far in it starts |
| Cursor-responsive hero, Cursor intensity, Hero layer | the hero's layers follow the mouse slightly (desktop only) |
| Horizontal scroll row | the services cards move sideways while the section stays pinned; the scroll distance is worked out from the number and width of the cards. Scrub smoothing, Cards across, Photo aspect ratio and Card text height tune it |
| Smart header | header hides when you scroll down and returns when you scroll up; Hide after idle, Scrolled background, Scrolled text colour |

Site-wide switches: Site Settings → **Acme Motion**: Smooth scrolling (on or off), Smoothness, Section exit blur.

## Ready-made sections

Templates → Saved Templates lists 18 Acme sections (Home hero, Inner page hero, Section navigation, Services row (pinned), Photo band, Industries list, Why Acme, Process steps, Enquiry with form, Split text and photo, Values, Leadership, FAQ, Related services, Closing band, Contact form, Map, Intro with chairman).

To add one to a page: in the editor, click the folder icon in an empty drop area → My Templates → Insert. Then replace its text and photos.

## Adding a new service page

1. Pages → Add New. Set Page Attributes → Parent to **Services**, then Edit with Elementor and insert the sections you need from My Templates (Inner page hero, Split text and photo, FAQ, Related services, Closing band). Alternatively, open an existing service page in Elementor, use the arrow next to Publish → **Save as Template**, and insert that template into the new page.
2. Add the page to the Main menu and to the services row on Home and Services (duplicate an existing card in the row).

## When something looks wrong

- Elementor → Tools → **Regenerate CSS & Data**, then clear any page cache.
- See INSTALLATION.md → "If something is wrong".
