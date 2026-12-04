# Working on a real staging site

Only after the user approves the specific site and steps (gate 4). Never the live site without its own approval.
Load `anthropic-skills:built-in-browser` (or `anthropic-skills:chrome-browser` if the user asks for their Chrome).

## Sign-in

Open `https://<site>/wp-admin/` in the browser pane. On the login page, ask the user to sign in (name the host).
Never type passwords. Sign-ins persist in the pane's profile between sessions.

## Installing or updating a plugin or kit ZIP

1. Open `wp-admin/plugin-install.php?tab=upload` (or the kit import screen).
2. Ask the user to click Choose File and pick the exact file; give the full local path and byte size.
3. Verify the choice before submitting:
   `const i=document.querySelector('input[type=file]'); [i.files[0].name, i.files[0].size]`
4. Click Install Now. For an update WordPress shows Current vs Uploaded versions; follow the
   "Replace current with uploaded" link (read its href from the page; it carries the package id and nonce).
5. "The plugin has been updated, but could not be reactivated" is usually harmless; confirm with REST:
   `fetch('/wp-json/wp/v2/plugins/<slug>/<slug>',{headers:{'X-WP-Nonce':wpApiSettings.nonce}})` → `status: active`.
6. Purge the page cache (LiteSpeed: admin bar → Purge All, or
   `wp-admin/index.php?LSCWP_CTRL=purge&LSCWP_NONCE=<from the admin bar link>&litespeed_type=purge_all_lscache`).
7. Verify from outside: `curl -s https://<site>/ | grep -o '<plugin>/assets/[^"]*ver=[0-9.]*'` shows the new version.

## Changing content without retyping it

- REST from any wp-admin tab with `wpApiSettings.nonce`: pages, media alt text and titles, plugin status, Yoast
  meta (`POST /wp/v2/pages/<id> {meta:{_yoast_wpseo_title, _yoast_wpseo_metadesc, _yoast_wpseo_focuskw}}`).
- Elementor content (`_elementor_data`) is not exposed by REST. Edit it through the editor's JS API instead, which
  saves exactly like the user would:
  ```js
  // in wp-admin/post.php?post=<id>&action=elementor, after elementor.documents.getCurrent() exists
  const hits=[]; const walk=c=>{ const s=c.settings.toJSON();
    for (const [k,v] of Object.entries(s)) if (v && typeof v==='object' && String(v.id)===String(OLD_ID)) hits.push({c,k,v});
    (c.children||[]).forEach(walk); };
  walk(elementor.getPreviewContainer());
  const h=hits[0];
  $e.run('document/elements/settings',{container:h.c,settings:{[h.k]:{...h.v,id:String(NEW_ID),url:NEW_URL}},options:{external:true}});
  await $e.run('document/save/update');   // then check elementor.documents.getCurrent().editor.isChanged === false
  ```
  Report how many matches each page had; change only the intended one.
- Media uploads: the user picks the files on `wp-admin/media-new.php` (multi-select); then set alt text and titles by
  REST. Use a new file name (e.g. `-4k`) rather than overwriting, so the old attachment stays as a restore point.

## After every change

Purge the cache, check the public page with curl (served file, version, image width), take screenshots at the
widths that matter, and write what changed into the project notes and memory.

## Host quirks seen on the reference project

- Upload limits differ per host (2 MB on one staging host, 1 GB on another): check `media-new.php`'s
  "Maximum upload file size".
- A "Hide My Site" style password gate makes headless browsers and Lighthouse see only the gate page.
- LiteSpeed Cache defaults (page cache only) cut a cached page's response time from about 0.55 s to 0.06 s but did not move
  Lighthouse mobile scores; purge after plugin updates or pages keep old asset versions until the TTL expires.
