/* Acme Elements: frontend behaviour and motion (no GSAP; Lenis for smooth scrolling).
   Every effect is a preset from the approved prototype, switched on per element in Elementor
   (Advanced → Acme Motion Effects), which prints these attributes:
     data-reveal="text|heading|image|hero"   entrance (IntersectionObserver + Web Animations; data-ac-dur / -delay / -dist / -ease / -start tune it)
     data-hero (+ data-ac-cursor)             hero section: photo settles in, follows the mouse in depth, sinks on scroll
     data-hero-copy / data-hero-deco          hero layers that follow the cursor (copy also drifts up on scroll)
     data-depth="0.1"                         block moves slightly against the scroll
     data-parallax="6"                        photo drifts inside its frame (percent)
     data-expand="4"                          full-bleed section opens out from an inset frame
     data-blur="4,2.5,1.5"                    photo layer softens as it leaves the top (desktop, tablet, phone px)
     data-rail (+ data-ac-scrub)              horizontal row: its section pins (CSS sticky) and vertical scroll moves the row
     data-hdr (+ data-ac-idle)                smart header
   Widgets add their own hooks (data-ac-nav, data-ind, data-count, data-progress, data-steps, data-toc, data-totop).
   Transforms are split so effects compose: reveals use `transform`, scroll effects use `translate`, CSS hovers use `scale`.
   Content is fully visible without JS, with reduced motion and inside the Elementor editor. */
(() => {
  if (window.__acMotion) return;
  window.__acMotion = true;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const CFG = Object.assign({ smooth: true, lerp: 0.1, blur: true }, window.acElements || {});
  const EDITOR = document.body.classList.contains('elementor-editor-active') || /[?&]elementor-preview=/.test(location.search);
  const num = (el, k, d) => { const v = parseFloat(el.dataset[k]); return Number.isFinite(v) ? v : d; };
  const clamp = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
  const EASE = {
    'power2.out': 'cubic-bezier(.25,.46,.45,.94)', 'power3.out': 'cubic-bezier(.215,.61,.355,1)',
    'power4.out': 'cubic-bezier(.165,.84,.44,1)', 'expo.out': 'cubic-bezier(.19,1,.22,1)',
    'sine.out': 'cubic-bezier(.39,.575,.565,1)', 'power3.inOut': 'cubic-bezier(.645,.045,.355,1)'
  };
  const ease = (el, d = 'power3.out') => EASE[el.dataset.acEase] || EASE[d];
  const motionOK = () => !EDITOR && matchMedia('(prefers-reduced-motion: no-preference)').matches && 'animate' in Element.prototype;

  /* ---------- Header: transparent at the top, frosted while scrolling, slides away when idle ---------- */
  const hdr = $('[data-hdr]');
  let showHdr = () => {}, armHdr = () => {};
  if (hdr && !EDITOR) {
    const IDLE = num(hdr, 'acIdle', 2000), TOP = 8;
    let idle = 0;
    const atTop = () => window.scrollY <= TOP;
    const held = () => hdr.classList.contains('is-menu') || hdr.matches(':hover') || !!hdr.querySelector(':focus-visible');
    showHdr = () => hdr.classList.remove('is-hidden');
    armHdr = () => { clearTimeout(idle); if (IDLE > 0 && !atTop()) idle = setTimeout(() => { if (!held() && !atTop()) hdr.classList.add('is-hidden'); }, IDLE); };
    const frame = () => { hdr.classList.toggle('is-solid', !atTop()); showHdr(); armHdr(); };
    window.addEventListener('scroll', frame, { passive: true });
    hdr.addEventListener('focusin', () => { showHdr(); clearTimeout(idle); });
    hdr.addEventListener('focusout', () => setTimeout(armHdr));
    hdr.addEventListener('pointerenter', () => clearTimeout(idle));
    hdr.addEventListener('pointerleave', armHdr);
    frame();
  }

  /* ---------- Widgets ---------- */
  const initMenu = root => {
    const burger = $('[data-burger]', root), menu = $('[data-ac-menu]', root);
    if (!burger || !menu || burger.dataset.ready) return;
    burger.dataset.ready = '1';
    const mq = matchMedia(`(max-width: ${parseInt(root.dataset.acBreakpoint || '1100', 10)}px)`);
    const host = root.closest('[data-hdr]');
    const label = $('.ac-sr', burger);
    const set = open => {
      burger.setAttribute('aria-expanded', open);
      if (label) label.textContent = open ? burger.dataset.close : burger.dataset.open;
      menu.classList.toggle('is-open', open);
      menu.inert = !open;
      if (host) host.classList.toggle('is-menu', open);
      root.classList.toggle('is-menu', open);
      document.documentElement.style.overflow = open ? 'hidden' : '';
      if (window.acLenis) window.acLenis[open ? 'stop' : 'start']();
      if (open) showHdr(); else armHdr();
    };
    menu.inert = true;
    // Rows rise in one after another when the menu opens (CSS reads --i).
    [...$$('.ac-menu__list > li', menu), ...$$(':scope > .ac-menu__cta', menu)].forEach((el, i) => el.style.setProperty('--i', i));
    // A row with pages under it gets a chevron button that opens and closes its list. The list starts open
    // when it holds the page you are on.
    $$('.ac-menu__list > li.ac-nav__has-sub', menu).forEach((li, n) => {
      const sub = $(':scope > ul', li), link = $(':scope > a', li);
      if (!sub || !link) return;
      if (!sub.id) sub.id = `${menu.id}-sub-${n}`;
      const wrap = document.createElement('div');
      wrap.className = 'ac-menu__subwrap';
      sub.before(wrap);
      wrap.append(sub);
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'ac-menu__toggle';
      btn.setAttribute('aria-controls', sub.id);
      const sr = document.createElement('span');
      sr.className = 'ac-sr';
      sr.textContent = link.textContent.trim();
      btn.append(sr);
      link.after(btn);
      const expand = on => { btn.setAttribute('aria-expanded', on); li.classList.toggle('is-expanded', on); sub.inert = !on; };
      expand(!!$('[aria-current="page"]', sub));
      btn.addEventListener('click', () => expand(btn.getAttribute('aria-expanded') !== 'true'));
    });
    burger.addEventListener('click', () => set(burger.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && menu.classList.contains('is-open')) { set(false); burger.focus(); } });
    menu.addEventListener('click', e => { if (e.target.closest('a')) set(false); });
    mq.addEventListener('change', e => { if (!e.matches) set(false); });
  };
  const initIndex = box => {
    if (box.dataset.ready) return;
    box.dataset.ready = '1';
    const shots = $$('[data-ind-stage] img', box), items = $$('[data-ind-item]', box);
    const show = i => {
      shots.forEach((s, n) => s.classList.toggle('is-on', n === i));
      items.forEach((l, n) => l.classList.toggle('is-on', n === i));
    };
    items.forEach((l, i) => { l.addEventListener('mouseenter', () => show(i)); l.addEventListener('focusin', () => show(i)); });
    box.acShow = show;
  };
  const initToc = toc => {
    if (toc.dataset.ready) return;
    toc.dataset.ready = '1';
    const links = $$('a[href^="#"]', toc);
    const secs = links.map(a => document.getElementById(decodeURIComponent(a.getAttribute('href').slice(1)))).filter(Boolean);
    const row = $('[data-toc-row]', toc) || toc;
    const pin = toc.closest('.elementor-widget-ac-section-nav') || toc;
    let current = null;
    const mark = a => {
      if (a === current) return;
      current = a;
      links.forEach(l => l === a ? l.setAttribute('aria-current', 'location') : l.removeAttribute('aria-current'));
      // Keep the active link in view; with none active (top of page) the row returns to its start.
      if (row.scrollWidth > row.clientWidth) row.scrollTo({ left: a ? a.offsetLeft - 24 : 0, behavior: motionOK() ? 'smooth' : 'auto' });
    };
    const spy = () => {
      // In Elementor the sticky element is the widget wrapper (or its container), not .ac-toc itself.
      const lim = parseFloat(getComputedStyle(pin).top) || 0;
      toc.classList.toggle('is-stuck', pin.getBoundingClientRect().top <= lim + 1 && scrollY > 0); // pin is not transformed, so this does not flip itself
      const line = innerHeight * .35;
      let hit = null;
      secs.forEach((s, i) => { if (s.getBoundingClientRect().top <= line) hit = links[i]; });
      const last = secs.at(-1);
      if (last && last.getBoundingClientRect().bottom < line * .5) hit = null;
      mark(hit);
    };
    addEventListener('scroll', spy, { passive: true });
    addEventListener('resize', spy, { passive: true });
    spy();
  };
  const initTop = b => {
    if (b.dataset.ready) return;
    b.dataset.ready = '1';
    if (EDITOR) { b.classList.add('is-on'); return; }
    const at = num(b, 'acAfter', 0.9);
    let on = false, tick = false;
    const check = () => { tick = false; const v = scrollY > innerHeight * at; if (v !== on) { on = v; b.classList.toggle('is-on', v); } };
    addEventListener('scroll', () => { if (!tick) { tick = true; requestAnimationFrame(check); } }, { passive: true });
    check();
    b.addEventListener('click', () => {
      if (window.acLenis) window.acLenis.scrollTo(0); else scrollTo({ top: 0, behavior: motionOK() ? 'smooth' : 'auto' });
      const main = $('main') || document.getElementById('content') || document.body;
      if (!main.hasAttribute('tabindex')) main.setAttribute('tabindex', '-1');
      main.focus({ preventScroll: true });
    });
  };
  const initWidgets = (root = document) => {
    if (root.matches?.('[data-ac-nav]')) initMenu(root); else $$('[data-ac-nav]', root).forEach(initMenu);
    $$('[data-ind]', root).forEach(initIndex);
    $$('[data-toc]', root).forEach(initToc);
    $$('[data-totop]', root).forEach(initTop);
  };
  initWidgets();
  window.addEventListener('elementor/frontend/init', () => {
    if (!window.elementorFrontend || !elementorFrontend.hooks) return;
    ['ac-site-navigation', 'ac-image-list', 'ac-section-nav', 'ac-back-to-top'].forEach(n =>
      elementorFrontend.hooks.addAction(`frontend/element_ready/${n}.default`, $el => initWidgets($el[0])));
  });

  /* ---------- Horizontal rows: native swipe by default; the track's scroll drives counter and line ---------- */
  const rows = $$('[data-rail]').map(rail => {
    const sec = rail.closest('.e-con.e-parent') || rail.parentElement;
    let pin = rail; while (pin.parentElement && pin.parentElement !== sec && !pin.parentElement.matches('.e-con-inner')) pin = pin.parentElement;
    if (pin.parentElement && pin.parentElement.matches('.e-con-inner') && pin.parentElement.parentElement === sec) pin = pin.parentElement;
    const track = rail.parentElement;
    const cards = [...rail.children].filter(c => !c.matches('style, script'));
    const count = $('[data-count]', sec), total = $('[data-total]', sec), bar = $('[data-progress]', sec);
    sec.setAttribute('data-svc', '');
    track.setAttribute('data-track', '');
    if (total) total.textContent = '/' + String(cards.length).padStart(2, '0');
    let shown = -1;
    const setProgress = p => {
      if (!cards.length) return;
      p = clamp(p || 0);
      const n = cards.length;
      if (bar) bar.style.transform = `scaleX(${(1 + p * (n - 1)) / n})`;
      const i = Math.round(p * (n - 1));
      if (count && i !== shown) { shown = i; count.textContent = String(i + 1).padStart(2, '0'); }
    };
    const nativeProgress = () => {
      if (sec.classList.contains('is-pinned')) return;
      const max = track.scrollWidth - track.clientWidth;
      setProgress(max > 0 ? track.scrollLeft / max : 0);
    };
    track.addEventListener('scroll', nativeProgress, { passive: true });
    addEventListener('resize', nativeProgress, { passive: true });
    nativeProgress();
    return { rail, track, sec, pin, cards, setProgress };
  });

  if (EDITOR || !('animate' in Element.prototype)) return;

  /* ---------- Smooth scroll (Lenis): wheel and trackpad eased; touch, keys, scrollbar native ---------- */
  let scrollY0 = window.scrollY;
  const listeners = new Set();
  const onScroll = y => { scrollY0 = y; listeners.forEach(f => f(y)); };
  let lenis = null;
  if (CFG.smooth && window.Lenis) {
    const on = () => {
      lenis = window.acLenis = new Lenis({ lerp: CFG.lerp, smoothWheel: true, wheelMultiplier: 1, syncTouch: false,
        allowNestedScroll: true, stopInertiaOnNavigate: true, autoRaf: true });
      lenis.on('scroll', l => onScroll(l.animatedScroll));
    };
    const off = () => { if (lenis) { lenis.destroy(); lenis = window.acLenis = null; } };
    /* Same-page anchors glide; the hash lands in history and focus moves like a native jump */
    document.addEventListener('click', e => {
      const a = e.target.closest('a[href*="#"]');
      if (!lenis || !a || a.classList.contains('skip-link') || e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (a.pathname !== location.pathname || a.hash.length < 2) return;
      const el = document.getElementById(decodeURIComponent(a.hash.slice(1)));
      if (!el) return;
      e.preventDefault();
      if (location.hash !== a.hash) history.pushState(null, '', a.hash);
      lenis.scrollTo(el, { onComplete: () => { if (!el.hasAttribute('tabindex')) el.setAttribute('tabindex', '-1'); el.focus({ preventScroll: true }); } });
    });
    const rm = matchMedia('(prefers-reduced-motion: reduce)');
    if (!rm.matches) on();
    rm.addEventListener('change', e => e.matches ? off() : on());
  }
  addEventListener('scroll', () => { if (!lenis) onScroll(window.scrollY); }, { passive: true });

  /* ---------- Scroll engine: progress between two scroll positions, optionally smoothed ----------
     Positions are measured once per refresh from offsetTop (ignores transforms), so scrolling reads no layout. */
  const docTop = el => { let y = 0; while (el) { y += el.offsetTop; el = el.offsetParent; } return y; };
  const at = (spec, top, h, vh) => {
    const [a, b] = spec.split(' ');
    const f = (s, size) => s === 'top' || s === 'left' ? 0 : s === 'center' ? size / 2 : s === 'bottom' || s === 'right' ? size : parseFloat(s) / 100 * size;
    return top + f(a, h) - f(b, vh);
  };
  let tracks = [];
  let loop = 0, last = 0;
  const tick = now => {
    const dt = Math.min(.1, (now - (last || now)) / 1000); last = now;
    let busy = false;
    tracks.forEach(t => {
      if (!t.tau || t.p === t.goal) return;
      t.p += (t.goal - t.p) * (1 - Math.exp(-dt / t.tau));
      if (Math.abs(t.goal - t.p) < 1e-4) t.p = t.goal; else busy = true;
      t.set(t.p);
    });
    loop = busy ? requestAnimationFrame(tick) : 0;
    if (!busy) last = 0;
  };
  const update = y => {
    let lerp = false;
    tracks.forEach(t => {
      const goal = t.s === t.e ? (y >= t.s ? 1 : 0) : clamp((y - t.s) / (t.e - t.s));
      if (goal === t.goal) return;
      t.goal = goal;
      if (t.tau) lerp = true; else { t.p = goal; t.set(goal); }
    });
    if (lerp && !loop) loop = requestAnimationFrame(tick);
  };
  listeners.add(update);
  /* track(el, {start, end, trigger, scrub, set}) */
  const track = (el, o) => tracks.push(Object.assign({ el, p: -1, goal: -1, tau: o.scrub ? o.scrub / 3 : 0 }, o));
  const measure = () => {
    const vh = innerHeight;
    tracks.forEach(t => {
      const trg = t.trigger || t.el, top = docTop(trg), h = trg.offsetHeight;
      t.s = typeof t.start === 'function' ? t.start() : at(t.start, top, h, vh);
      t.e = typeof t.end === 'function' ? t.end() : at(t.end, top, h, vh);
      t.goal = -1;
    });
    update(scrollY0);
  };

  /* ---------- Build per breakpoint ---------- */
  let undo = [];
  const build = () => {
    undo.forEach(f => f()); undo = []; tracks = [];
    if (!motionOK()) return;
    const w = innerWidth, desktop = w >= 1024, tablet = w >= 768 && !desktop, mobile = w < 768;
    const k = desktop ? 1 : tablet ? .5 : 0;
    const mouse = matchMedia('(hover: hover) and (pointer: fine)').matches;
    const style = (el, props) => { Object.assign(el.style, props); undo.push(() => Object.keys(props).forEach(p => { el.style[p] = ''; })); };

    /* 1. Pinned rows: the section becomes tall, its content sticks, vertical scroll moves the row */
    rows.filter(r => r.cards.length > 1).forEach(({ rail, track: tr, sec, pin, cards, setProgress }) => {
      sec.classList.add('is-pinned');
      tr.scrollLeft = 0;
      const travel = () => Math.max(0, rail.scrollWidth - tr.clientWidth);
      let skip = 0;
      const ctrl = $('[data-progress]', sec)?.closest('.elementor-element');
      const size = () => {
        skip = 0;
        if (mobile && ctrl) {
          const rs = getComputedStyle(rail), v = p => parseFloat(rs.getPropertyValue(p));
          const width = (tr.clientWidth - parseFloat(rs.paddingLeft)) / v('--n');
          const short = width / v('--ar') + v('--t') - tr.clientHeight;
          const room = ctrl.getBoundingClientRect().top - pin.getBoundingClientRect().top;
          skip = Math.round(Math.min(Math.max(0, short), Math.max(0, room)));
        }
        sec.style.setProperty('--skip', skip + 'px');
        sec.style.setProperty('--ac-travel', travel() + 'px');
      };
      size();
      const scrub = num(rail, 'acScrub', .8);
      const row = { s: 0, e: 0 };
      track(rail, {
        trigger: sec, scrub: mobile ? Math.min(scrub, .4) : scrub,
        start: () => (row.s = docTop(sec) + skip), end: () => (row.e = row.s + travel()),
        set: p => { rail.style.translate = `${-p * travel()}px 0`; setProgress(p); cardFx(p); }
      });
      /* photos drift against the movement; words of off-screen cards settle in as they arrive */
      const drift = mobile ? 4 : 6, vw = () => tr.clientWidth;
      const late = cards.filter(c => c.offsetLeft > vw() * .85);
      const imgs = cards.map(c => $('img', c));
      imgs.forEach(i => i && style(i, { transform: 'scale(1.16)' }));
      const cardFx = p => {
        const x = p * travel(), W = vw();
        cards.forEach((c, i) => {
          const img = imgs[i]; const left = c.offsetLeft - x, cw = c.offsetWidth;
          if (img) img.style.translate = `${(-drift + 2 * drift * clamp((W - left) / (W + cw))).toFixed(2)}% 0`;
          if (late.includes(c)) {
            const q = clamp((W * .98 - left) / (W * .36));
            [...c.children].forEach((el, j) => { if (!$('img', el) && el.tagName !== 'IMG') { const qq = clamp(q * 1.3 - j * .06); el.style.opacity = qq; el.style.translate = `0 ${(1 - qq) * 24}px`; } });
          }
        });
      };
      cardFx(0);
      const onFocus = e => {
        const c = cards.find(k => k.contains(e.target));
        if (!c || !travel()) return;
        const y = row.s + clamp((c.offsetLeft - cards[0].offsetLeft) / travel()) * travel();
        requestAnimationFrame(() => lenis ? lenis.scrollTo(y, { immediate: true }) : scrollTo({ top: y, behavior: 'instant' }));
      };
      rail.addEventListener('focusin', onFocus);
      addEventListener('resize', size);
      undo.push(() => {
        rail.removeEventListener('focusin', onFocus); removeEventListener('resize', size);
        sec.classList.remove('is-pinned'); sec.style.removeProperty('--skip'); sec.style.removeProperty('--ac-travel');
        rail.style.translate = ''; imgs.forEach(i => i && (i.style.translate = ''));
        cards.forEach(c => [...c.children].forEach(el => { el.style.opacity = ''; el.style.translate = ''; }));
        setProgress(0);
      });
    });

    /* 2. Hero: photo settles in, cursor depth, sinks and fades on scroll */
    const hero = $('[data-hero]'), hImg = hero && $('[data-hero-img]', hero);
    const ci = hero ? num(hero, 'acCursor', 1) : 0;
    const cursor = !mobile && mouse && hImg && ci > 0;
    const base = cursor ? 1.03 : 1;
    if (hImg) {
      style(hImg, { transform: `scale(${base})` });
      if (!build.done) hImg.animate([{ transform: `scale(${base + .08})` }, { transform: `scale(${base})` }], { duration: 1800, easing: EASE['power2.out'] });
      $$('[data-reveal="hero"]').forEach((el, i) => { if (!build.done) el.animate([{ opacity: 0, transform: `translateY(${num(el, 'acDist', 24)}px)` }, { opacity: 1, transform: 'none' }],
        { duration: num(el, 'acDur', .7) * 1000, delay: num(el, 'acDelay', .15 + i * .1) * 1000, easing: ease(el), fill: 'backwards' }); });
    }
    if (cursor) {
      const copy = $$('[data-hero-copy]', hero), deco = $$('[data-hero-deco]', hero), light = $('[data-hero-light]', hero);
      const layers = [[[hImg], -24, -16, .25], [copy, 12, 8, .22], [deco, 10, 10, .2]].map(([els, ax, ay, tau]) => ({ els: els.filter(Boolean), ax, ay, tau, x: 0, y: 0, tx: 0, ty: 0 }));
      const lt = { x: 0, y: 0, tx: 0, ty: 0, tau: .28 };
      let raf = 0, t0 = 0;
      const step = now => {
        const dt = Math.min(.1, (now - (t0 || now)) / 1000); t0 = now;
        let busy = false;
        const ease1 = o => { const a = 1 - Math.exp(-dt / o.tau); o.x += (o.tx - o.x) * a; o.y += (o.ty - o.y) * a; if (Math.abs(o.tx - o.x) + Math.abs(o.ty - o.y) > .05) busy = true; };
        layers.forEach(o => { ease1(o); o.els.forEach(el => { el.style.setProperty('--ac-cx', o.x.toFixed(2) + 'px'); el.style.setProperty('--ac-cy', o.y.toFixed(2) + 'px'); }); });
        if (light) { ease1(lt); light.style.translate = `${lt.x.toFixed(1)}px ${lt.y.toFixed(1)}px`; }
        raf = busy ? requestAnimationFrame(step) : 0; if (!busy) t0 = 0;
      };
      const kick = () => { if (!raf) raf = requestAnimationFrame(step); };
      const move = e => {
        if (e.pointerType !== 'mouse') return;
        const r = hero.getBoundingClientRect();
        const nx = ((e.clientX - r.left) / r.width - .5) * ci, ny = ((e.clientY - r.top) / r.height - .5) * ci;
        layers.forEach(o => { o.tx = nx * o.ax; o.ty = ny * o.ay; });
        lt.tx = e.clientX - r.left; lt.ty = e.clientY - r.top;
        kick();
      };
      const enter = e => {
        if (e.pointerType !== 'mouse' || !light) return;
        const r = hero.getBoundingClientRect();
        lt.x = lt.tx = e.clientX - r.left; lt.y = lt.ty = e.clientY - r.top;
        light.style.translate = `${lt.x}px ${lt.y}px`;
        light.classList.add('is-on');
      };
      const leave = () => { layers.forEach(o => { o.tx = o.ty = 0; }); if (light) light.classList.remove('is-on'); kick(); };
      hero.classList.add('is-cursor');
      hero.addEventListener('pointerenter', enter);
      hero.addEventListener('pointermove', move, { passive: true });
      hero.addEventListener('pointerleave', leave);
      undo.push(() => {
        hero.classList.remove('is-cursor'); cancelAnimationFrame(raf);
        hero.removeEventListener('pointerenter', enter); hero.removeEventListener('pointermove', move); hero.removeEventListener('pointerleave', leave);
        layers.forEach(o => o.els.forEach(el => { el.style.removeProperty('--ac-cx'); el.style.removeProperty('--ac-cy'); }));
      });
    }
    if (k && hero) {
      const media = $('[data-hero-media]', hero);
      if (media) track(media, { trigger: hero, start: 'top top', end: 'bottom top', set: p => { media.style.translate = `0 ${(14 * k * p).toFixed(2)}%`; } });
      $$('[data-hero-copy]', hero).filter(el => !el.parentElement.closest('[data-hero-copy]')).forEach(el =>
        track(el, { trigger: hero, start: 'top top', end: 'bottom top', set: p => { el.style.translate = `0 ${(-90 * k * p).toFixed(1)}px`; el.style.opacity = 1 - .65 * p; } }));
    }

    /* 3. Scroll-linked effects */
    if (k) $$('[data-depth]').forEach(el => {
      const d = num(el, 'depth', .1) * 120 * k;
      track(el, { start: 'top bottom', end: 'bottom top', set: p => { el.style.translate = `0 ${(d - 2 * d * p).toFixed(1)}px`; } });
    });
    if (k) $$('[data-expand]').forEach(el => {
      const inset = num(el, 'expand', 4) * k;
      track(el, { start: 'top bottom', end: 'top 30%', set: p => { const i = (inset * (1 - p)).toFixed(3), r = (3 * (1 - p)).toFixed(2); el.style.clipPath = `inset(0% ${i}% 0% ${i}% round ${r}px)`; } });
    });
    if (k) $$('[data-parallax]').forEach(p => {
      const px = num(p, 'parallax', 6), img = $('img', p) || p;
      const isFrame = p.dataset.reveal === 'image';
      if (isFrame) style(img, { transform: 'scale(1.14)' });
      track(img, { trigger: isFrame ? p : (p.closest('.e-con.e-parent') || p), start: 'top bottom', end: 'bottom top',
        set: q => { img.style.translate = `0 ${(-px * k + 2 * px * k * q).toFixed(2)}%`; } });
    });
    if (k) $$('[data-ind][data-ind-scroll]').forEach(box => $$('[data-ind-item]', box).forEach((l, i) => {
      track(l, { start: 'top 55%', end: 'bottom 55%', set: p => { if (p > 0 && p < 1 && box.acShow) box.acShow(i); } });
    }));
    if (k) $$('[data-steps]').forEach(list => {
      const line = $('[data-steps-line]', list);
      if (line) track(line, { trigger: list, start: 'top 80%', end: 'bottom 60%', scrub: .6, set: p => { line.style.transform = `scaleX(${p.toFixed(4)})`; } });
    });
    if (CFG.blur) $$('[data-blur]').forEach(el => {
      if (el.closest('[data-svc], .no-scroll-effect')) return;
      const [bd = 4, bt = 2.5, bm = 1.5] = el.dataset.blur.split(',').map(Number);
      const B = desktop ? bd : tablet ? bt : (navigator.hardwareConcurrency || 8) > 4 ? bm : 0;
      if (!B) return;
      track(el, { start: el.dataset.acBlurStart || 'center 35%', end: 'bottom top', scrub: .6, set: p => {
        if (p <= 0) { el.style.filter = ''; el.style.opacity = ''; el.style.scale = ''; return; } // fully sharp: drop the filter layer
        el.style.filter = `blur(${(B * p).toFixed(2)}px)`; el.style.opacity = 1 - .1 * p; el.style.scale = 1 - .01 * p;
      } });
      undo.push(() => { el.style.filter = el.style.opacity = el.style.scale = ''; });
    });
    undo.push(() => tracks.forEach(t => { if (t.el && t.el.style) { t.el.style.translate = ''; } }));
    $$('[data-expand]').forEach(el => undo.push(() => { el.style.clipPath = ''; }));
    $$('[data-hero-copy]').forEach(el => undo.push(() => { el.style.opacity = ''; }));
    build.done = true;
    measure();
  };

  /* ---------- Entrances (once per element; IntersectionObserver + Web Animations) ---------- */
  const reveal = () => {
    if (!motionOK() || !('IntersectionObserver' in window)) return;
    const k = innerWidth >= 1024 ? 1 : innerWidth >= 768 ? .5 : 0;
    const play = (el, i) => {
      const type = el.dataset.reveal, delay = (num(el, 'acDelay', 0) + i * .1) * 1000;
      if (type === 'heading') el.animate([{ clipPath: 'inset(0 0 100% 0)', transform: `translateY(${num(el, 'acDist', 28)}px)` }, { clipPath: 'inset(0 0 0% 0)', transform: 'none' }],
        { duration: num(el, 'acDur', .8) * 1000, delay, easing: ease(el), fill: 'backwards' });
      else if (type === 'image') {
        el.animate([{ clipPath: 'inset(100% 0 0 0)' }, { clipPath: 'inset(0% 0 0 0)' }], { duration: num(el, 'acDur', 1) * 1000, delay, easing: EASE['power3.inOut'], fill: 'backwards' });
        const img = $('img', el), end = k && el.hasAttribute('data-parallax') ? 1.14 : 1;
        if (img) img.animate([{ transform: `scale(${k ? 1.3 : 1.15})` }, { transform: `scale(${end})` }], { duration: num(el, 'acDur', 1) * 1400, delay, easing: EASE['power2.out'], fill: 'backwards' });
      } else el.animate([{ opacity: 0, transform: `translateY(${num(el, 'acDist', 24)}px)` }, { opacity: 1, transform: 'none' }],
        { duration: num(el, 'acDur', .7) * 1000, delay, easing: ease(el), fill: 'backwards' });
    };
    const groups = new Map();
    const io = new IntersectionObserver(entries => {
      let i = 0;
      entries.filter(e => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top || a.boundingClientRect.left - b.boundingClientRect.left)
        .forEach(e => { io.unobserve(e.target); play(e.target, i++); });
    }, { rootMargin: '0px 0px -12% 0px' });
    $$('[data-reveal="text"], [data-reveal="heading"], [data-reveal="image"]').forEach(el => {
      if (el.closest('[data-svc]') && el.closest('[data-rail]')) return;
      const r = el.getBoundingClientRect();
      if (r.top < innerHeight * .88 && r.bottom > 0) return; // already on screen at load: no flash
      io.observe(el);
    });
    /* rows enter as one */
    rows.forEach(r => {
      const ro = new IntersectionObserver(([e]) => { if (!e.isIntersecting) return; ro.disconnect();
        r.cards.forEach((c, i) => c.animate([{ opacity: 0, transform: 'translateY(32px)' }, { opacity: 1, transform: 'none' }], { duration: 800, delay: i * 80, easing: EASE['power3.out'], fill: 'backwards' })); },
      { rootMargin: '0px 0px -15% 0px' });
      if (r.track.getBoundingClientRect().top > innerHeight * .85) ro.observe(r.track);
    });
  };

  /* ---------- Start: hero first, everything else one task later; rebuild on breakpoint change ---------- */
  const start = () => {
    build();
    setTimeout(reveal, 0);
    let w = innerWidth, t = 0;
    addEventListener('resize', () => { clearTimeout(t); t = setTimeout(() => {
      const band = x => x >= 1024 ? 2 : x >= 768 ? 1 : 0;
      if (band(innerWidth) !== band(w)) { w = innerWidth; build(); } else measure();
    }, 200); });
    matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', build);
    if (window.ResizeObserver) {
      let h = document.body.scrollHeight, rt = 0;
      new ResizeObserver(() => { const n = document.body.scrollHeight; if (Math.abs(n - h) < 2) return; h = n; clearTimeout(rt); rt = setTimeout(measure, 120); }).observe(document.body);
    }
    if (document.fonts && document.fonts.status !== 'loaded') document.fonts.ready.then(measure);
    addEventListener('load', measure, { once: true });
  };
  if (document.readyState !== 'loading') start(); else document.addEventListener('DOMContentLoaded', start, { once: true });
})();
