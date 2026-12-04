// Shared helpers: Chrome via chrome-launcher, puppeteer-core attached to it, and the page list.
// Set CHROME_PATH if Chrome is not found automatically.
import { launch } from 'chrome-launcher';
import puppeteer from 'puppeteer-core';
import fs from 'node:fs';

export async function openBrowser(flags = []) {
  const chrome = await launch({ chromeFlags: ['--headless=new', '--hide-scrollbars', ...flags] });
  const browser = await puppeteer.connect({ browserURL: `http://127.0.0.1:${chrome.port}`, defaultViewport: null });
  return { browser, close: async () => { await browser.disconnect(); await chrome.kill(); } };
}

// PAGES=path/to/pages.json (name -> path); falls back to pages.json next to this file.
export function loadPages(file = process.env.PAGES || new URL('./pages.json', import.meta.url)) {
  return JSON.parse(fs.readFileSync(file, 'utf8'));
}

export const wait = ms => new Promise(r => setTimeout(r, ms));
export const slugOf = p => (p === '/' ? 'home' : p.replace(/^\/|\/$/g, '').replace(/\//g, '_'));

// Walk down the page so lazy images and scroll-driven states settle, then return to the top.
export async function settle(page, step = 0.8, pause = 120) {
  await page.evaluate(async (step, pause) => {
    await document.fonts.ready;
    for (let y = 0; y < document.documentElement.scrollHeight; y += innerHeight * step) { scrollTo(0, y); await new Promise(r => setTimeout(r, pause)); }
    scrollTo(0, 0); await new Promise(r => setTimeout(r, 400));
  }, step, pause);
}
