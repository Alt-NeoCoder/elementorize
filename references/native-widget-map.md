# Native Elementor map

What reproduced each part of the approved mockup on the reference project (Elementor 4.4.2, PRO Elements 4.4.2,
Hello Elementor 3.5). Reuse this before considering a custom widget.

| Mockup part | Native element and settings |
|---|---|
| Colours | Site Settings → Global Colors (one per role: ink, blue, accent, grey, line, mist, …) |
| Type scale | Site Settings → Global Fonts (display, h1–h4, body, small, label, button) with responsive sizes |
| Breakpoints | Site Settings → Layout → Breakpoints (match the mockup's media queries) |
| Content width, gutters | Site Settings → Layout → Content Width; container padding settings |
| Section | Container (flex, full width) with a component class in Advanced → CSS Classes |
| Grid of cards | Container with Grid layout: columns, rows, gaps per breakpoint; grid-item column span on children |
| Card | Container (flex column) with background, border, radius, padding; inner containers for media and text |
| Headline, two-tone headline | Heading (global typography); a two-tone line uses a `<span>` in the title with a class |
| Paragraph, rich text | Text Editor |
| Photo with focal point | Image widget, size Full, Object Fit Cover, aspect ratio, plus the plugin's Focal point control |
| Background photo | Container background image (or Image widget absolutely positioned when it must be an `<img>` for LCP and alt) |
| Button pair | Two Button widgets in a flex row; icon from the plugin's icon library; variants via CSS class |
| Text link with arrow | Heading with link, or Button styled as a link |
| Icon, icon list | Icon, Icon List widgets with the plugin's SVG icon library (registered as a custom icon tab) |
| Logo | Image widget (or Site Logo) in the Theme Builder header |
| Header, sticky | Theme Builder Header + the plugin's Site Navigation widget (or Nav Menu widget) + Button; sticky and idle-hide via the plugin's header controls |
| Footer | Theme Builder Footer: containers, Icon List, Heading links, Text Editor |
| Breadcrumbs | Icon List or Heading links (no custom widget needed) |
| Contact form | Form widget (Pro): fields, email action, success message |
| Map | Google Maps widget |
| FAQ | Accordion (nested) or Toggle |
| Reusable section | Saved Template, inserted with the Template widget or copied |
| Reveal, parallax, blur | plugin Motion Effects controls on the native element (not custom widgets) |

Settings worth reusing:
- Image widget aspect ratio + Object Fit Cover + focal point keeps faces in frame at every breakpoint.
- Container `min-height` in `svh` units for heroes (`max(680px, 100svh)`), so mobile address bars do not jump.
- Container `overflow: clip` (not hidden) for rows that pin, so keyboard focus never scrolls them sideways.
- `content_width: full` on outer containers and a boxed inner wrap container for the max width.
