// Lighthouse audit, desktop + mobile, N runs each; keeps every HTML/JSON report and writes medians.
// Usage: PAGES=pages.json node audit.mjs <label> [origin=http://localhost:5177] [runs=3] [name,name]
// Sanity check every run: a page that loads only a few KB in a handful of requests was a login, maintenance or
// password page (e.g. a 'Hide My Site' plugin), not the site. Discard those results; never report them.
// Same Lighthouse version, Chrome and default throttling for every run (mobile: simulated slow 4G + 4x CPU; desktop preset).
import { execFileSync } from 'node:child_process';
import { mkdirSync, readFileSync, writeFileSync, existsSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { loadPages } from './lib.mjs';

const HERE = dirname(fileURLToPath(import.meta.url));
const [label = 'run', origin = 'http://localhost:5177', runsArg = '3', pagesArg] = process.argv.slice(2);
const RUNS = Number(runsArg);
export const PAGES = loadPages();
const pick = pagesArg ? pagesArg.split(',') : Object.keys(PAGES);
const LH = join(HERE, 'node_modules', 'lighthouse', 'cli', 'index.js');
const CHROME = process.env.CHROME_PATH || (process.platform === 'win32' ? 'C:/Program Files/Google/Chrome/Application/chrome.exe' : process.platform === 'darwin' ? '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome' : '/usr/bin/google-chrome');
const out = join(HERE, 'reports', label);

const metric = (lhr, id) => lhr.audits[id]?.numericValue;
const sum = (items, f) => items.reduce((a, i) => a + (f(i) || 0), 0);
function extract(lhr) {
  const items = lhr.audits['network-requests']?.details?.items || [];
  const by = t => sum(items.filter(i => i.resourceType === t), i => i.transferSize);
  const bt = lhr.audits['bootup-time']?.details?.items || [];
  return {
    perf: Math.round(lhr.categories.performance.score * 100),
    a11y: Math.round(lhr.categories.accessibility.score * 100),
    bp: Math.round(lhr.categories['best-practices'].score * 100),
    seo: Math.round(lhr.categories.seo.score * 100),
    lcp: metric(lhr, 'largest-contentful-paint'), fcp: metric(lhr, 'first-contentful-paint'),
    tbt: metric(lhr, 'total-blocking-time'), cls: metric(lhr, 'cumulative-layout-shift'), si: metric(lhr, 'speed-index'),
    totalKB: sum(items, i => i.transferSize) / 1024, imgKB: by('Image') / 1024, cssKB: by('Stylesheet') / 1024,
    jsKB: by('Script') / 1024, fontKB: by('Font') / 1024, requests: items.length,
    jsExecMs: sum(bt, i => i.scripting), mainThreadMs: metric(lhr, 'mainthread-work-breakdown'),
    dom: lhr.audits['dom-size']?.numericValue,
    renderBlocking: (lhr.audits['render-blocking-insight']?.details?.items || lhr.audits['render-blocking-resources']?.details?.items || []).map(i => i.url).filter(Boolean),
    lcpEl: lhr.audits['largest-contentful-paint-element']?.details?.items?.[0]?.items?.[0]?.node?.snippet?.slice(0, 120),
    failing: Object.values(lhr.audits).filter(a => a.score !== null && a.score < 0.9 && a.scoreDisplayMode !== 'informative' && a.scoreDisplayMode !== 'notApplicable' && a.scoreDisplayMode !== 'manual').map(a => a.id)
  };
}
const median = arr => { const s = [...arr].sort((a, b) => a - b); return s[Math.floor(s.length / 2)]; };

const results = {};
for (const device of ['desktop', 'mobile']) {
  for (const name of pick) {
    const runs = [];
    for (let r = 1; r <= RUNS; r++) {
      const base = join(out, device, `${name}-run${r}`);
      mkdirSync(dirname(base), { recursive: true });
      const args = [LH, origin + PAGES[name], '--output=html', '--output=json', `--output-path=${base}`, '--quiet',
        `--chrome-flags=--headless=new --no-first-run`, '--only-categories=performance,accessibility,best-practices,seo'];
      if (device === 'desktop') args.push('--preset=desktop');
      try { execFileSync(process.execPath, args, { env: { ...process.env, CHROME_PATH: CHROME }, stdio: 'ignore', timeout: 180000 }); }
      catch (e) { console.log('lighthouse failed', device, name, r, e.message.split('\n')[0]); continue; }
      runs.push(extract(JSON.parse(readFileSync(base + '.report.json', 'utf8'))));
    }
    if (!runs.length) continue;
    // median run by performance score, plus per-metric medians
    const keys = ['perf', 'a11y', 'bp', 'seo', 'lcp', 'fcp', 'tbt', 'cls', 'si', 'totalKB', 'imgKB', 'cssKB', 'jsKB', 'fontKB', 'requests', 'jsExecMs', 'mainThreadMs', 'dom'];
    const m = Object.fromEntries(keys.map(k => [k, median(runs.map(x => x[k]))]));
    m.renderBlocking = runs[0].renderBlocking; m.lcpEl = runs[0].lcpEl;
    m.failing = [...new Set(runs.flatMap(x => x.failing))];
    m.runs = runs.map(x => x.perf);
    (results[device] ||= {})[name] = m;
    if (m.requests < 12) console.log(`  WARNING ${name}: only ${m.requests} requests / ${Math.round(m.totalKB)} KB - probably a gate or login page, not the site`);
    console.log(device.padEnd(8), name.padEnd(30), `perf ${m.perf} [${m.runs}] a11y ${m.a11y} bp ${m.bp} seo ${m.seo} LCP ${(m.lcp / 1000).toFixed(2)}s FCP ${(m.fcp / 1000).toFixed(2)}s TBT ${Math.round(m.tbt)}ms CLS ${m.cls.toFixed(3)} SI ${(m.si / 1000).toFixed(2)}s ${Math.round(m.totalKB)}KB/${m.requests}req`);
  }
}
const file = join(out, 'summary.json');
const prev = existsSync(file) ? JSON.parse(readFileSync(file, 'utf8')) : {};
for (const d in results) prev[d] = { ...(prev[d] || {}), ...results[d] };
prev.meta = { label, origin, runs: RUNS, lighthouse: JSON.parse(readFileSync(join(HERE, 'node_modules', 'lighthouse', 'package.json'), 'utf8')).version, chrome: CHROME, date: new Date().toISOString() };
writeFileSync(file, JSON.stringify(prev, null, 1));
console.log('saved', file);
