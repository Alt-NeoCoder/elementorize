# Photography

## Sources, in order of preference

1. The client's own photographs and logo.
2. Generated photos made for each slot (reference project: Google Flow, project per client, model Nano Banana
   Pro; Nano Banana 2.1 when the daily Pro quota ran out). One shared grade and wardrobe rule across all prompts
   (e.g. "cobalt blue-hour grade, plain navy uniforms, no badges, logos or text") so the set looks like one shoot.
3. Licensed stand-ins, flagged in the notes for replacement. Never photos showing another company's branding.

Every slot gets its own image; do not reuse a photo across pages unless the user agrees.

## Generation workflow (Google Flow)

- Needs the user's Google sign-in in the browser pane; stop and ask when the sign-in page appears.
- Write one prompt per slot with subject, framing for the slot's aspect ratio and crop (leave room for headline
  text), lighting and grade. Keep prompts in the notes so images can be regenerated.
- Native output: 1376×768 (16:9), 1200×896 (4:3), 896×1200 (3:4). Flow's own 2K upscale is available; 4K needs a
  higher paid Google AI plan: never upgrade, ask.
- The browser pane blocks downloads. The reference project ran a tiny local HTTP receiver on 127.0.0.1 and posted
  each image from the page to it with `fetch`; recreate one if needed (accept POSTed bytes, write to a folder,
  nothing else), or ask the user to download.
- Keep masters (`masters/<set>/`, original downloads in `incoming/`, a `map.txt` of generation → slot).

## Heroes at 4K (full-width images)

Full-width heroes are shown at 100vw: a 1376px file on a 2560px screen is stretched about 1.9× and looks blurry.

1. Upscale the existing approved image (do not regenerate if the user wants to keep it):
   `realesrgan-ncnn-vulkan -i in/ -o x4/ -n realesrgan-x4plus -s 4 -f png` (Real-ESRGAN, BSD-3, runs locally on a
   Vulkan GPU; 11 heroes took 4 minutes on a GTX 1650). Ask before downloading the tool (setup.md).
2. Grade and export: `python scripts/hero_grade.py x4/<name>.png out/<name>-4k.webp --width 3840 --budget 1900000`
   (local contrast, small shadow lift, highlight roll-off, light clarity, output sharpening, WebP quality stepped
   down until under the byte budget). Check close crops of faces, hands and dark fabric at 100%: the first version
   of this grade put coloured fringes in near-black navy, fixed by lifting all channels equally.
3. WordPress cuts uploads wider than 2560px down (`big_image_size_threshold`). The companion plugin raises it to
   3840 so the 4K file is served; smaller srcset sizes still go to phones and laptops.
4. Check which file each device actually downloads (`img.currentSrc` at 2560@1x, 1440@2x, 390@3x) and the size
   cost; report it (reference: 0.36–1.6 MB per hero at 4K versus 50–240 KB before).

"HDR" on the web means an HDR-look grade in an sRGB file; true HDR images are not practical across browsers.
Say so when the user asks for HDR.

## Export rules

- WebP, sRGB. Hero masters at 2560 or 3840; content images at their largest displayed size ×2, capped.
- File names: `<client>-<page>-<subject>[-4k].webp` (SEO-readable, lower case, hyphens).
- Alt text describes what the photo shows; decorative images behind a headline may have empty alt, consistently.
- Check the host's upload limit before planning file sizes (2 MB on one staging host, 1 GB on another).
- Upload to the Media Library with alt text and titles (REST `POST /wp/v2/media/<id> {alt_text, title}` from a
  wp-admin tab with `wpApiSettings.nonce`), so WordPress builds the srcset.
