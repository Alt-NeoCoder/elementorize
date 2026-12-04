// Proves a minified CSS bundle is equivalent to its sources: loads a page twice, once with the bundle and once with
// the bundle swapped for its sources, and compares the computed styles (and ::before/::after) of every element.
// Custom properties (--x) are skipped: whitespace inside them differs harmlessly.
//   node css-equiv.mjs <base> <path> <width> <bundle.min.css> <src1.css,src2.css,...>
// Expect "styles differing 0" on every page and width you try (8 page/width pairs were used on the reference project).
import { openBrowser } from './lib.mjs';
const [base, path, w, bundle = 'ac.min.css', srcArg = 'font.css,ac-base.css,ac-widgets.css'] = process.argv.slice(2);
const SOURCES = srcArg.split(',');
const { browser, close } = await openBrowser();
const grab = async swap => {
  const page = await browser.newPage(); await page.setViewport({ width: +w, height: 900 });
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);
  await page.goto(base + path, { waitUntil: 'networkidle2', timeout: 120000 });
  if (swap) await page.evaluate(async (bundle, sources) => {
    const l = document.querySelector(`link[href*="${bundle}"]`), href = l.href;
    const srcs = sources.map(f => href.replace(bundle, f));
    await Promise.all(srcs.map(h => new Promise(r => { const n = document.createElement('link'); n.rel = 'stylesheet'; n.href = h; n.onload = r; l.before(n); })));
    l.remove();
  }, bundle, SOURCES);
  await new Promise(r => setTimeout(r, 500));
  const res = await page.evaluate(() => {
    const out = [], els = [...document.querySelectorAll('body *')];
    els.forEach((e, i) => ['', '::before', '::after'].forEach(p => { const c = getComputedStyle(e, p || null); let s = ''; for (const k of c) if (!k.startsWith('--')) s += k + ':' + c.getPropertyValue(k) + ';'; out.push(i + p + '|' + s); }));
    return { n: els.length, out, sheets: [...document.styleSheets].map(s => (s.href || 'inline').split('/').pop()).filter(h => /\.css/.test(h)) };
  });
  await page.close(); return res;
};
const a = await grab(false), b = await grab(true);
let diff = 0; const ex = [];
for (let i = 0; i < Math.min(a.out.length, b.out.length); i++) if (a.out[i] !== b.out[i]) { diff++; if (ex.length < 3) { const x = a.out[i].split(';'), y = b.out[i].split(';'); ex.push(a.out[i].split('|')[0] + ' ' + x.filter(v => !y.includes(v)).slice(0, 3).join(' ; ') + ' VS ' + y.filter(v => !x.includes(v)).slice(0, 3).join(' ; ')); } }
console.log(path, w, 'elements', a.n, b.n, 'sheets', a.sheets.join(','), '/', b.sheets.join(','), 'styles differing', diff, ex.join('\n   '));
await close();
