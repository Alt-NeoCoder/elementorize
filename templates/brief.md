# Elementorize brief

Copy this into a Claude Code (or Codex) session, fill in what you know and delete what you don't. Anything missing
that would change the result gets asked at gate 1; everything else Claude decides and tells you.

Start the message with `/elementorize` (Codex: `$elementorize`) to make sure the skill is used, or just describe
the job in plain words.

```text
/elementorize

CLIENT
Name:
What they do (one line):
Location / audience:

CONTENT
Current site or copy: <URL, or folder of documents>
Wording: keep word for word | light edit | rewrite
Facts I can confirm: <years, clients, certifications, or "none, do not invent any">

REFERENCES (2 or 3, and say what to take from each)
1. <URL or screenshot> - take: <e.g. big type, scroll motion>
2. <URL or screenshot> - take: <e.g. services grid>
3. <URL or screenshot> - take: <e.g. footer>
Avoid: <e.g. dark mode, stock-photo look>

SCOPE
Pages: Home, About, Services, Contact
Must have: <contact form, map, WhatsApp button, two languages>
Hero motion: preset (default: parallax, cursor depth and light) | calm | none
Brand assets: <folder with logo, colours, fonts, photos, or "none yet">

SETUP
Elementor: Free | Pro (licensed) | PRO Elements
Build: local first
Real sites: <staging URL Claude may use after approval> | do not touch: <live URL>
Budget: no paid tools or upgrades without asking

FINISH
Deliver: kit ZIP, plugin ZIP, media ZIP, docs, clean-install report
First check-in: <e.g. homepage mockup>
```

## The lines that matter most

1. **What to take from each reference.** Without it Claude has to guess what you liked, and the design drifts
   toward the whole reference. The skill borrows layout, rhythm and interaction, never a reference's brand,
   photography or text.
2. **Wording.** "Word for word" keeps the client's copy exactly; "rewrite" lets Claude write new copy.
3. **Facts you can confirm.** The skill never invents testimonials, figures or certifications. Real ones listed
   here can go on the page; anything unverified is listed back to you.
4. **Real sites and do-not-touch.** Gate 4 approval covers only the site and steps you name. A site you call off
   limits stays off limits until you say otherwise.
5. **Elementor version.** Free, Pro and PRO Elements unlock different widgets, so this changes the build plan.

## Short version

For small jobs:

```text
/elementorize Site for <client> (<what they do>). Copy from <URL>, keep it word for word.
References: <URL> for <what>, <URL> for <what>. Pages: <list>. Elementor Free, build locally.
```

## Starting part-way through

| You have | Say |
|---|---|
| An approved HTML mockup | `/elementorize Convert the approved mockup in ./mockup to native Elementor on Hello Elementor.` |
| A finished local build | `/elementorize Package this site: kit ZIP, plugin ZIP, media ZIP and install docs.` |
| A kit to check | `/elementorize Verify this kit imports cleanly on a fresh WordPress and matches the mockup.` |
| A new client, same plugin base | `/elementorize Clone the companion plugin for a brand called Nimbus.` |
| A paused project | `/elementorize Continue the project in ./clientname from the homepage mockup gate.` |

## Answering at the gates

Claude stops at five gates (direction, homepage mockup, all pages, any write to a real site, costs and accounts)
and waits. Be explicit; "looks nice" is not a yes.

- Approve: "Homepage approved, do the other pages."
- Approve a real-site step: "Approved: import the kit to staging.example.com, steps 1 to 3 only."
- Send back: "Not yet. The hero is too quiet and the services cards feel generic."
