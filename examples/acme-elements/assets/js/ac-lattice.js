/* Acme Elements: lattice backdrop.
 * A geodesic wireframe that turns slowly behind a dark section (by default the footer call to action).
 * Canvas 2D, no library. It draws only while on screen and the tab is visible, eases in when it starts,
 * caps the pixel ratio at 1.5, and shows one still frame for reduced motion, phones and Save-Data.
 */
(() => {
  'use strict';
  const SEL = '.e-con.ac-bd--lattice, .e-con.ac-ftr__top:not(.ac-bd)';

  // Unit icosahedron subdivided twice: 162 points, 480 edges.
  const t = (1 + Math.sqrt(5)) / 2;
  let V = [[-1, t, 0], [1, t, 0], [-1, -t, 0], [1, -t, 0], [0, -1, t], [0, 1, t], [0, -1, -t], [0, 1, -t], [t, 0, -1], [t, 0, 1], [-t, 0, -1], [-t, 0, 1]];
  let F = [[0, 11, 5], [0, 5, 1], [0, 1, 7], [0, 7, 10], [0, 10, 11], [1, 5, 9], [5, 11, 4], [11, 10, 2], [10, 7, 6], [7, 1, 8],
    [3, 9, 4], [3, 4, 2], [3, 2, 6], [3, 6, 8], [3, 8, 9], [4, 9, 5], [2, 4, 11], [6, 2, 10], [8, 6, 7], [9, 8, 1]];
  const norm = v => { const l = Math.hypot(v[0], v[1], v[2]); return [v[0] / l, v[1] / l, v[2] / l]; };
  V = V.map(norm);
  for (let s = 0; s < 2; s++) {
    const cache = new Map(), nf = [];
    const mid = (a, b) => {
      const k = a < b ? a + '_' + b : b + '_' + a;
      if (!cache.has(k)) { cache.set(k, V.length); V.push(norm([(V[a][0] + V[b][0]) / 2, (V[a][1] + V[b][1]) / 2, (V[a][2] + V[b][2]) / 2])); }
      return cache.get(k);
    };
    F.forEach(([a, b, c]) => { const ab = mid(a, b), bc = mid(b, c), ca = mid(c, a); nf.push([a, ab, ca], [b, bc, ab], [c, ca, bc], [ab, bc, ca]); });
    F = nf;
  }
  const E = [], seen = new Set();
  F.forEach(f => [[f[0], f[1]], [f[1], f[2]], [f[2], f[0]]].forEach(([a, b]) => {
    const k = a < b ? a * 1000 + b : b * 1000 + a;
    if (!seen.has(k)) { seen.add(k); E.push(a, b); }
  }));
  const P = new Float32Array(V.length * 3); // projected x, y, depth

  const still = () => matchMedia('(prefers-reduced-motion: reduce)').matches || matchMedia('(max-width: 767px)').matches ||
    (navigator.connection && navigator.connection.saveData);

  const init = host => {
    if (!host || host.querySelector(':scope > .ac-lattice')) return;
    const cv = document.createElement('canvas');
    cv.className = 'ac-lattice';
    cv.setAttribute('aria-hidden', 'true');
    host.prepend(cv);
    const ctx = cv.getContext('2d');
    if (!ctx) return;
    let w = 0, h = 0, colour = '#A9CBEA', raf = 0, last = 0, angle = 0.6, speed = 0, visible = false;

    const size = () => {
      const r = cv.getBoundingClientRect(), dpr = Math.min(devicePixelRatio || 1, 1.5);
      w = Math.round(r.width * dpr); h = Math.round(r.height * dpr);
      if (!w || !h) return;
      cv.width = w; cv.height = h;
      colour = getComputedStyle(cv).color || colour;
      draw();
    };
    const draw = () => {
      if (!w) return;
      const R = Math.min(w, h) * 0.46, cx = w / 2, cy = h / 2, tilt = 0.42 + Math.sin(angle * 0.37) * 0.06;
      const cy1 = Math.cos(angle), sy1 = Math.sin(angle), cx1 = Math.cos(tilt), sx1 = Math.sin(tilt);
      for (let i = 0; i < V.length; i++) {
        const [x, y, z] = V[i];
        const x1 = x * cy1 + z * sy1, z1 = -x * sy1 + z * cy1; // turn about the vertical axis
        const y2 = y * cx1 - z1 * sx1, z2 = y * sx1 + z1 * cx1; // fixed forward tilt
        const p = 3.2 / (3.2 - z2); // gentle perspective
        P[i * 3] = cx + x1 * R * p; P[i * 3 + 1] = cy + y2 * R * p; P[i * 3 + 2] = z2;
      }
      ctx.clearRect(0, 0, w, h);
      ctx.strokeStyle = colour;
      ctx.lineWidth = Math.max(1, w / 520);
      // Three depth bands, one path each: back edges faint, front edges full.
      [[-2, -0.33, 0.3], [-0.33, 0.33, 0.6], [0.33, 2, 1]].forEach(([lo, hi, a]) => {
        ctx.globalAlpha = a;
        ctx.beginPath();
        for (let i = 0; i < E.length; i += 2) {
          const a1 = E[i] * 3, b1 = E[i + 1] * 3, d = (P[a1 + 2] + P[b1 + 2]) / 2;
          if (d < lo || d >= hi) continue;
          ctx.moveTo(P[a1], P[a1 + 1]); ctx.lineTo(P[b1], P[b1 + 1]);
        }
        ctx.stroke();
      });
      ctx.globalAlpha = 1;
    };
    const frame = now => {
      raf = 0;
      if (!cv.isConnected) { stop(); io.disconnect(); ro.disconnect(); return; }
      const dt = Math.min(0.05, last ? (now - last) / 1000 : 0);
      last = now;
      speed += (0.07 - speed) * (1 - Math.exp(-1.2 * dt)); // eases up to about one turn in 90 s
      angle += speed * dt;
      draw();
      raf = requestAnimationFrame(frame);
    };
    const start = () => { if (!raf && visible && !document.hidden && !still()) { last = 0; raf = requestAnimationFrame(frame); } };
    const stop = () => { if (raf) cancelAnimationFrame(raf); raf = 0; speed = 0; };

    const io = new IntersectionObserver(([e]) => { visible = e.isIntersecting; visible ? start() : stop(); }, { rootMargin: '100px 0px' });
    const ro = new ResizeObserver(size);
    io.observe(host);
    ro.observe(cv);
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    size();
  };

  const run = (root = document) => {
    if (root.matches && root.matches(SEL)) init(root);
    root.querySelectorAll && root.querySelectorAll(SEL).forEach(init);
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => run()); else run();
  // In the Elementor editor containers re-render; draw into the new copy.
  window.addEventListener('elementor/frontend/init', () => {
    if (window.elementorFrontend && elementorFrontend.hooks) elementorFrontend.hooks.addAction('frontend/element_ready/container', $el => run($el[0]));
  });
})();
