// Visual and geometric comparison: approved prototype vs the Elementor build.
// For each page and width it captures both (reduced motion, so nothing is mid-animation), saves screenshots,
// and lists text blocks whose position, size, font size or colour differ.
//
// PROTO=http://localhost:5177 WP=http://localhost:8881 PAGES=pages.json node compare.mjs <out-dir> [path,path] [width,width]
// Read report.txt: MISSING = text in the mockup but not in WordPress; EXTRA = the reverse; other rows = moved,
// resized, or different font size, weight, colour or line height. Fix layout in the builder, not with CSS hacks.
import { openBrowser, loadPages } from './lib.mjs';
import fs from 'node:fs';
import path from 'node:path';

const OUT = process.argv[2] || 'compare-out';
const PROTO = process.env.PROTO || 'http://localhost:5177';
const WP = process.env.WP || 'http://localhost:8881';
const ALL = Object.values(loadPages());
const pages = process.argv[3] ? process.argv[3].split(',') : ALL;
const widths = process.argv[4] ? process.argv[4].split(',').map(Number) : [1440, 1024, 768, 390];
const shots = !process.env.NOSHOT;
fs.mkdirSync(OUT, { recursive: true });

const { browser, close } = await openBrowser(['--force-device-scale-factor=1']);

// Text blocks: every element whose own text is visible, identified by its text.
const probe = () => {
  const out = [];
  const seen = new Set();
  const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  while (walker.nextNode()) {
    const n = walker.currentNode;
    const t = n.textContent.replace(/\s+/g, ' ').trim();
    if (t.length < 3) continue;
    const el = n.parentElement;
    if (!el || seen.has(el) || el.closest('script,style,noscript,[hidden],[data-qa-skip],[class$="-menu"],.menu,option,select')) continue;
    seen.add(el);
    const cs = getComputedStyle(el);
    if (cs.visibility === 'hidden' || cs.display === 'none') continue;
    const r = el.getBoundingClientRect();
    if (!r.width || !r.height) continue;
    out.push({ t: t.slice(0, 48), x: Math.round(r.left), y: Math.round(r.top + scrollY), w: Math.round(r.width), h: Math.round(r.height),
      fs: parseFloat(cs.fontSize).toFixed(1), fw: cs.fontWeight, c: cs.color, lh: cs.lineHeight });
  }
  return { blocks: out, H: document.documentElement.scrollHeight };
};

async function grab(url, w, file) {
  const page = await browser.newPage();
  await page.setViewport({ width: w, height: 900 });
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.goto(url, { waitUntil: 'networkidle0', timeout: 60000 });
  await page.evaluate(async () => { await document.fonts.ready; });
  // load lazy images by stepping down the page, then return to top
  await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 700) { scrollTo(0, y); await new Promise(r => setTimeout(r, 40)); } scrollTo(0, 0); });
  await new Promise(r => setTimeout(r, 400));
  const data = await page.evaluate(probe);
  if (shots) await page.screenshot({ path: file, fullPage: true, type: 'jpeg', quality: 60 });
  await page.close();
  return data;
}

const report = [];
for (const p of pages) {
  for (const w of widths) {
    const slug = (p === '/' ? 'home' : p.split('/').filter(Boolean).pop()) + '-' + w;
    const a = await grab(PROTO + p, w, path.join(OUT, slug + '-proto.jpg'));
    const b = await grab(WP + p, w, path.join(OUT, slug + '-wp.jpg'));
    const rows = [];
    const used = new Set();
    for (const x of a.blocks) {
      const i = b.blocks.findIndex((y, k) => !used.has(k) && y.t === x.t);
      if (i < 0) { rows.push(`  MISSING  "${x.t}"`); continue; }
      used.add(i);
      const y = b.blocks[i];
      const d = [];
      if (Math.abs(x.y - y.y) > 12) d.push(`y ${x.y}→${y.y}`);
      if (Math.abs(x.x - y.x) > 6) d.push(`x ${x.x}→${y.x}`);
      if (Math.abs(x.w - y.w) > 12) d.push(`w ${x.w}→${y.w}`);
      if (Math.abs(x.h - y.h) > 6) d.push(`h ${x.h}→${y.h}`);
      if (x.fs !== y.fs) d.push(`fs ${x.fs}→${y.fs}`);
      if (x.fw !== y.fw) d.push(`fw ${x.fw}→${y.fw}`);
      if (x.c !== y.c) d.push(`c ${x.c}→${y.c}`);
      if (x.lh !== y.lh) d.push(`lh ${x.lh}→${y.lh}`);
      if (d.length) rows.push(`  "${x.t}"  ${d.join('  ')}`);
    }
    b.blocks.forEach((y, k) => { if (!used.has(k)) rows.push(`  EXTRA    "${y.t}"`); });
    report.push(`== ${slug}  height ${a.H} → ${b.H}  (${rows.length} differences)`, ...rows);
    console.log(`${slug}: ${a.H} → ${b.H}, ${rows.length} diffs`);
  }
}
fs.writeFileSync(path.join(OUT, 'report.txt'), report.join('\n'));
await close();
