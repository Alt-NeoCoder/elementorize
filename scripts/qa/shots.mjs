// Full-page screenshots and layout checks of a site at several widths, logged out.
// Reduced motion is emulated so every reveal is already in place and nothing is caught mid-animation.
//
// PAGES=pages.json node shots.mjs <base-url> <out-dir> [path,path|all] [width,width] [--motion]
//   --motion: keep motion on (for checking animations) instead of emulating reduced motion.
// Writes <out-dir>/<slug>-<width>.jpg and <out-dir>/report.json (horizontal overflow, elements outside
// the viewport, small tap targets, clipped headings, console errors).
import { openBrowser, loadPages, settle, slugOf } from './lib.mjs';
import fs from 'node:fs';
import path from 'node:path';

const [base, OUT, pagesArg = 'all', widthsArg = '320,375,390,430,768,1024,1280,1440,1920,2560'] = process.argv.slice(2);
const MOTION = process.argv.includes('--motion');
const ALL = Object.values(loadPages());
const pages = pagesArg === 'all' ? ALL : pagesArg.split(',');
const widths = widthsArg.split(',').map(Number);
fs.mkdirSync(OUT, { recursive: true });

const { browser, close } = await openBrowser(['--force-device-scale-factor=1']);
const report = [];

const check = () => {
  const vw = innerWidth, de = document.documentElement;
  const clipped = el => { for (let a = el.parentElement; a && a !== document.body; a = a.parentElement) { if (/hidden|clip|auto|scroll/.test(getComputedStyle(a).overflowX)) return true; } return false; };
  const outside = [];
  document.querySelectorAll('main *, footer *, header *').forEach(el => {
    const r = el.getBoundingClientRect();
    if (!r.width || getComputedStyle(el).position === 'fixed') return;
    if ((r.right > vw + 1 || r.left < -1) && !clipped(el)) outside.push(`${(el.className || el.tagName).toString().slice(0, 60)} ${Math.round(r.left)}..${Math.round(r.right)}`);
  });
  const small = [...document.querySelectorAll('a, button, input, select, textarea, summary')].filter(a => {
    const r = a.getBoundingClientRect(), cs = getComputedStyle(a);
    return r.width && r.height && cs.visibility !== 'hidden' && (r.height < 24 || r.width < 24) && !a.closest('.elementor-widget-text-editor p');
  }).map(a => `${(a.textContent.trim() || a.getAttribute('aria-label') || a.name || a.className).toString().slice(0, 30)} ${Math.round(a.getBoundingClientRect().width)}x${Math.round(a.getBoundingClientRect().height)}`);
  const heads = [...document.querySelectorAll('h1,h2,h3')].filter(h => h.scrollWidth > h.clientWidth + 2).map(h => h.textContent.trim().slice(0, 40));
  return { overflowX: de.scrollWidth - vw, outside: [...new Set(outside)].slice(0, 8), small: [...new Set(small)].slice(0, 8), heads };
};

for (const p of pages) {
  for (const w of widths) {
    const page = await browser.newPage();
    const errors = [];
    page.on('console', m => { if (m.type() === 'error') errors.push(m.text().slice(0, 160)); });
    page.on('pageerror', e => errors.push(String(e).slice(0, 160)));
    await page.setViewport({ width: w, height: w < 768 ? 844 : 900 });
    if (!MOTION) await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
    try {
      await page.goto(base + p, { waitUntil: 'networkidle2', timeout: 90000 });
      await settle(page);
      const res = await page.evaluate(check);
      const slug = slugOf(p);
      await page.screenshot({ path: path.join(OUT, `${slug}-${w}.jpg`), type: 'jpeg', quality: 62, fullPage: true, captureBeyondViewport: true });
      report.push({ page: p, width: w, ...res, errors });
      console.log(`${p} @${w}: overflow ${res.overflowX}, outside ${res.outside.length}, small ${res.small.length}, heads ${res.heads.length}, errors ${errors.length}`);
    } catch (e) {
      report.push({ page: p, width: w, error: String(e) });
      console.log(`${p} @${w}: ERROR ${e}`);
    }
    await page.close();
  }
}
fs.writeFileSync(path.join(OUT, 'report.json'), JSON.stringify(report, null, 1));
await close();
