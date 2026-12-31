/* =========================================================================
   EXACT VANTA R 4-STEP CAR CONFIGURATOR ENGINE (NO VIDEO)
   Plain Vanilla JS, rAF tween helper, Canvas levels-clip & wheel extraction,
   exact log-space circle radius curves, 1-deep request queue.
   ========================================================================= */

(function () {
  'use strict';

  const root = document.getElementById('ak-vanta-root');
  if (!root) return;

  const proxy = (url, w) =>
    `https://images.higgs.ai/?default=1&output=webp&url=${encodeURIComponent(url)}&w=${w}&q=85`;

  const COLOURS = [
    {
      id: 'crimson', name: 'Crimson', dot: '#b3171d', stage: '#1a0809',
      side: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062437_2a8444f8-f6f6-4207-8a98-89a8abfe8f20.png',
      top:  'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062439_5628c6a1-be6d-4042-9ca3-4f1740da7b18.png',
    },
    {
      id: 'ember', name: 'Ember', dot: '#5a2a1e', stage: '#1c0e08',
      side: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062536_f2ef62ae-678c-4bbe-8709-72a2b92d65c3.png',
      top:  'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062540_a7c18593-44fc-4826-bdd9-86bdebb7ad04.png',
    },
    {
      id: 'carbon', name: 'Carbon', dot: '#3a3838', stage: '#111214',
      side: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062537_5960ed82-0103-42e9-b21f-70447b19c036.png',
      top:  'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062541_875bfe39-024f-403d-82c6-c86fe4100f11.png',
    },
    {
      id: 'bone', name: 'Bone', dot: '#b2aba3', stage: '#27231f',
      side: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062538_dc38f3f7-adb0-4614-844f-1db89777eb04.png',
      top:  'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062543_baee512f-6629-4405-a392-60c2748f8b08.png',
    },
  ];

  const WHEELS = [
    { id: 'aero',    num: '01', name: '01 Aero Spoke', sub: 'Forged Aluminium', hub: [477, 545] },
    { id: 'mesh',    num: '02', name: '02 Track Mesh', sub: 'Forged Aluminium', hub: [1343, 535] },
    { id: 'turbine', num: '03', name: '03 Turbine',    sub: 'Forged Aluminium', hub: [2200, 525] },
  ];
  const WHEEL_SHEET = 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062442_a369c22f-07bd-424c-9224-afc99d191f94.png';

  const INTERIORS = [
    { id: 'carbon',    num: '01', name: '01 Carbon Fibre',       sub: 'Racing Buckets',   url: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062440_a0501d36-5f4e-4989-a442-0e135e3a190c.png' },
    { id: 'leather',   num: '02', name: '02 Leather',            sub: 'Sport Seats',      url: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062544_3b1ec3d5-5f77-4a44-b066-60c164b2b966.png' },
    { id: 'alcantara', num: '03', name: '03 Alcantara',          sub: 'Track Package',    url: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062546_1bcd073a-21dc-4136-8987-3b376b5aa645.png' },
    { id: 'nappa',     num: '04', name: '04 Nappa Leather',      sub: 'Luxury Seats',     url: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062625_5d775aee-fd95-44ed-9bb3-0bcf480e6b33.png' },
    { id: 'mix',       num: '05', name: '05 Leather + Alcantara',sub: 'Performance Trim', url: 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20261205_062627_143b26f2-346a-4e17-8b67-9cfb8f01bcd0.png' },
  ];

  // Exact Geometry (3840x2160)
  const NAT_W = 3840, NAT_H = 2160;
  const HUB_X = 2920, HUB_Y = 1333, WHEEL_BOTTOM_Y = 1601;
  const RIM_R = 220;
  const SLOT_R = (RIM_R * 340) / 322;

  // Exact easing & tables
  const WIPE_PTS = [
    [0,0],[0.03,0.03],[0.086,0.26],[0.157,0.53],[0.229,0.68],[0.3,0.77],
    [0.371,0.85],[0.443,0.895],[0.57,0.945],[0.72,0.975],[1,1],
  ];
  const COLOR_PTS = [[0,15],[0.25,64],[0.53,316]];
  const INT_PTS = [[0,9],[0.07,14],[0.15,19],[0.22,25],[0.28,29],[0.37,38],[0.43,62],[0.52,110],[0.58,200],[0.65,330]];
  const MAT_PTS = [[0,2.6],[0.15,5],[0.22,9],[0.3,14],[0.39,21],[0.45,28],[0.54,40],[0.62,57],[0.69,80],[0.77,130],[0.84,190],[0.92,260],[0.99,350]];

  function sampleLinear(pts, t) {
    if (t <= pts[0][0]) return pts[0][1];
    for (let i = 1; i < pts.length; i++) {
      if (t <= pts[i][0]) {
        const [x0, y0] = pts[i - 1], [x1, y1] = pts[i];
        return y0 + (y1 - y0) * ((t - x0) / (x1 - x0));
      }
    }
    return pts[pts.length - 1][1];
  }
  function sampleLog(pts, t) {
    if (t <= pts[0][0]) return pts[0][1];
    for (let i = 1; i < pts.length; i++) {
      if (t <= pts[i][0]) {
        const [x0, y0] = pts[i - 1], [x1, y1] = pts[i];
        const f = (t - x0) / (x1 - x0);
        return Math.exp(Math.log(y0) + (Math.log(y1) - Math.log(y0)) * f);
      }
    }
    return pts[pts.length - 1][1];
  }

  function tween(dur, onFrame, delay = 0) {
    return new Promise((resolve) => {
      const start = performance.now() + delay;
      function tick(now) {
        if (now < start) { requestAnimationFrame(tick); return; }
        const t = Math.min(1, (now - start) / dur);
        onFrame(t);
        if (t < 1) requestAnimationFrame(tick); else resolve();
      }
      requestAnimationFrame(tick);
    });
  }

  // DOM refs
  const app = document.getElementById('vr-app');
  const loader = document.getElementById('vr-loader');
  const loaderFill = document.getElementById('vr-loader-fill');
  const topbar = document.getElementById('vr-topbar');
  const nextBtn = document.getElementById('vr-next-btn');
  const bgBase = document.getElementById('vr-bg-base');
  const bgReveal = document.getElementById('vr-bg-reveal');
  const cam = document.getElementById('vr-cam');
  const carBase = document.getElementById('vr-car-base');
  const carReveal = document.getElementById('vr-car-reveal');
  const wheelSlot = document.getElementById('vr-wheel-slot');
  const rimOld = document.getElementById('vr-rim-old');
  const rimNew = document.getElementById('vr-rim-new');
  const dipDisc = document.getElementById('vr-dip-disc');
  const caliperStatic = document.getElementById('vr-caliper-static');
  const intWrap = document.getElementById('vr-interior-wrap');
  const intFrame = document.getElementById('vr-frame');
  const intBase = document.getElementById('vr-int-base');
  const intReveal = document.getElementById('vr-int-reveal');
  const ticker = document.getElementById('vr-colour-ticker');
  const tickerTrack = document.getElementById('vr-ticker-track');
  const whlPanel = document.getElementById('vr-wheel-cards');
  const matPanel = document.getElementById('vr-mat-cards');
  const summary = document.getElementById('vr-summary');
  const sumTopcar = document.getElementById('vr-sum-topcar');
  const sumCol = document.getElementById('vr-sum-col');
  const sumWhl = document.getElementById('vr-sum-whl');
  const sumInt = document.getElementById('vr-sum-int');
  const cursorEl = document.getElementById('vr-cursor');

  // State
  let step = 0; // 0 Colours, 1 Wheels, 2 Interior, 3 Finish
  let colIdx = 0, whlIdx = 0, intIdx = 0;
  let busy = false, queued = null;
  let zoom = 0, push = 0;
  const sideBlobs = [], topUrls = [], intUrls = [], swatchUrls = [], wheelAssets = [];

  function loadImg(url) {
    return new Promise((resolve, reject) => {
      const img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload = () => img.decode().then(() => resolve(img)).catch(() => resolve(img));
      img.onerror = () => resolve(null);
      img.src = url;
    });
  }

  function canvasBlob(canvas, type, q) {
    return new Promise((resolve) => canvas.toBlob((b) => resolve(b ? URL.createObjectURL(b) : ''), type, q));
  }

  async function processSide(img) {
    if (!img) return '';
    const c = document.createElement('canvas');
    c.width = img.naturalWidth; c.height = img.naturalHeight;
    const ctx = c.getContext('2d');
    ctx.drawImage(img, 0, 0);
    const id = ctx.getImageData(0, 0, c.width, c.height);
    const d = id.data;
    for (let i = 0; i < d.length; i += 4) {
      let r = ((d[i] - 10) * 255) / 245;
      let g = ((d[i+1] - 10) * 255) / 245;
      let b = ((d[i+2] - 10) * 255) / 245;
      d[i] = r < 0 ? 0 : r > 255 ? 255 : r;
      d[i+1] = g < 0 ? 0 : g > 255 ? 255 : g;
      d[i+2] = b < 0 ? 0 : b > 255 ? 255 : b;
    }
    ctx.putImageData(id, 0, 0);
    return canvasBlob(c, 'image/jpeg', 0.92);
  }

  async function extractWheels(sheetImg) {
    if (!sheetImg) return;
    const src = document.createElement('canvas');
    src.width = sheetImg.naturalWidth; src.height = sheetImg.naturalHeight;
    const sctx = src.getContext('2d');
    sctx.drawImage(sheetImg, 0, 0);

    for (const w of WHEELS) {
      const S = 680;
      const sx = Math.round(w.hub[0] - S / 2), sy = Math.round(w.hub[1] - S / 2);
      const data = sctx.getImageData(sx, sy, S, S).data;
      const red = new Float32Array(S * S);
      for (let i = 0; i < S * S; i++) {
        const R = data[i * 4], G = data[i * 4 + 1], B = data[i * 4 + 2];
        red[i] = Math.max(0, Math.min(1, (R - 1.5 * Math.max(G, B) - 25) / 40));
      }
      // 7x7 max filter weighted by 1 - 0.12*max(|dx|,|dy|)
      const grown = new Float32Array(S * S);
      for (let y = 0; y < S; y++) {
        for (let x = 0; x < S; x++) {
          let m = 0;
          for (let dy = -3; dy <= 3; dy++) {
            const yy = y + dy; if (yy < 0 || yy >= S) continue;
            for (let dx = -3; dx <= 3; dx++) {
              const xx = x + dx; if (xx < 0 || xx >= S) continue;
              const v = red[yy * S + xx] * (1 - 0.12 * Math.max(Math.abs(dx), Math.abs(dy)));
              if (v > m) m = v;
            }
          }
          grown[y * S + x] = m;
        }
      }

      const rimC = document.createElement('canvas'); rimC.width = S; rimC.height = S;
      const calC = document.createElement('canvas'); calC.width = S; calC.height = S;
      const rimCtx = rimC.getContext('2d'), calCtx = calC.getContext('2d');
      const rImg = rimCtx.createImageData(S, S), cImg = calCtx.createImageData(S, S);
      const rd = rImg.data, cd = cImg.data;
      const half = S / 2;

      for (let y = 0; y < S; y++) {
        for (let x = 0; x < S; x++) {
          const i = y * S + x, p = i * 4;
          const dist = Math.hypot(x - half, y - half);
          const roundA = Math.max(0, Math.min(1, (330 - dist) / 6));
          const g = grown[i];
          rd[p]     = Math.round(data[p] * (1 - g) + 34 * g);
          rd[p + 1] = Math.round(data[p + 1] * (1 - g) + 33 * g);
          rd[p + 2] = Math.round(data[p + 2] * (1 - g) + 34 * g);
          rd[p + 3] = Math.round(roundA * 255);

          cd[p] = data[p]; cd[p + 1] = data[p + 1]; cd[p + 2] = data[p + 2];
          cd[p + 3] = Math.round(roundA * g * 255);
        }
      }
      rimCtx.putImageData(rImg, 0, 0);
      calCtx.putImageData(cImg, 0, 0);

      // Thumbnail 780x780 -> 300x300
      const TS = 780;
      const tC = document.createElement('canvas'); tC.width = 300; tC.height = 300;
      const tCtx = tC.getContext('2d');
      tCtx.save(); tCtx.beginPath(); tCtx.arc(150, 150, 146, 0, Math.PI * 2); tCtx.clip();
      tCtx.drawImage(sheetImg, w.hub[0] - TS / 2, w.hub[1] - TS / 2, TS, TS, 0, 0, 300, 300);
      tCtx.restore();

      wheelAssets.push({
        rim: await canvasBlob(rimC, 'image/webp', 0.9),
        cal: await canvasBlob(calC, 'image/webp', 0.9),
        thumb: await canvasBlob(tC, 'image/webp', 0.9),
      });
    }
  }

  async function makeSwatch(img) {
    if (!img) return '';
    const scale = img.naturalWidth / 2688;
    const c = document.createElement('canvas'); c.width = 240; c.height = 240;
    c.getContext('2d').drawImage(img, 380 * scale, 560 * scale, 700 * scale, 700 * scale, 0, 0, 240, 240);
    return canvasBlob(c, 'image/webp', 0.88);
  }

  // Camera layout (exact 3840x2160 contain math)
  function layoutCam() {
    const vw = root.clientWidth || window.innerWidth;
    const vh = root.clientHeight || window.innerHeight;
    const k = Math.min(vw / NAT_W, vh / NAT_H);
    const left = (vw - NAT_W * k) / 2;
    const top = (vh - NAT_H * k) / 2;
    const target = vw <= 1100 ? vw * 0.5 : vw * 0.36;
    const hubScreenX = left + HUB_X * k;
    const oy = top + WHEEL_BOTTOM_Y * k;
    const ox = (2.23 * hubScreenX - target) / 1.23;
    const s = 1 + 1.23 * zoom + push;
    cam.style.transform = `translate(${ox}px, ${oy}px) scale(${s}) translate(${-ox}px, ${-oy}px)`;

    // Place wheel slot over front hub
    const slotSize = SLOT_R * 2 * k;
    wheelSlot.style.left = hubScreenX + 'px';
    wheelSlot.style.top = (top + HUB_Y * k) + 'px';
    wheelSlot.style.width = slotSize + 'px';
    wheelSlot.style.height = slotSize + 'px';

    return { vw, vh, k, left, top, hubScreenX, hubScreenY: top + HUB_Y * k };
  }
  window.addEventListener('resize', layoutCam, { passive: true });

  function renderCar(el, url) {
    el.innerHTML = url ? `<img src="${url}" alt="VANTA R">` : '';
  }

  function applySummary() {
    sumCol.textContent = COLOURS[colIdx].name;
    sumWhl.textContent = WHEELS[whlIdx].name;
    sumInt.textContent = INTERIORS[intIdx].name;
    sumTopcar.innerHTML = `<img src="${topUrls[colIdx]}" alt="VANTA R ${COLOURS[colIdx].name} top view">`;
  }

  function enqueue(fn) {
    if (busy) { queued = fn; return; }
    busy = true;
    fn().finally(() => {
      busy = false;
      if (queued) { const n = queued; queued = null; enqueue(n); }
    });
  }

  function pickColour(i) {
    if (i === colIdx || i < 0 || i >= COLOURS.length) return Promise.resolve();
    return new Promise((resolve) => {
      const target = COLOURS[i];
      const { vw, vh } = layoutCam();
      const maxR = Math.hypot(vw, vh) * 0.72;
      bgReveal.style.background = target.stage;
      renderCar(carReveal, sideBlobs[i]);
      document.querySelectorAll('.vr-col-btn').forEach((b, k) => b.classList.toggle('is-active', k === i));
      tween(530, (t) => {
        const rad = (sampleLog(COLOR_PTS, t * 0.53) / 316) * maxR;
        bgReveal.style.clipPath = `circle(${rad}px at 50% 50%)`;
        carReveal.style.clipPath = `circle(${rad}px at 50% 50%)`;
      }, 100).then(() => {
        colIdx = i;
        bgBase.style.background = target.stage;
        renderCar(carBase, sideBlobs[i]);
        bgReveal.style.clipPath = 'circle(0px at 50% 50%)';
        carReveal.style.clipPath = 'circle(0px at 50% 50%)';
        applySummary();
        resolve();
      });
    });
  }

  function pickWheel(i) {
    if (i === whlIdx || !wheelAssets[i]) return Promise.resolve();
    document.querySelectorAll('.vr-whl-card').forEach((b, k) => b.classList.toggle('is-active', k === i));
    const oldAsset = wheelAssets[whlIdx], newAsset = wheelAssets[i];
    rimOld.innerHTML = `<img src="${oldAsset.rim}" alt="">`;
    rimNew.innerHTML = `<img src="${newAsset.rim}" alt="">`;
    caliperStatic.innerHTML = `<img src="${newAsset.cal}" alt="">`;
    rimNew.style.opacity = '0';
    wheelSlot.style.opacity = '1';

    const p1 = tween(220, (t) => {
      const deg = 1400 * t * t;
      rimOld.style.transform = `rotate(${deg}deg)`;
      rimOld.style.filter = `blur(${(3.2 * t).toFixed(2)}px) brightness(${(1 - 0.7 * t).toFixed(2)})`;
    });
    const p2 = tween(360, (t) => {
      dipDisc.style.opacity = String(0.85 * Math.sin(Math.PI * t));
    });
    const p3 = tween(300, (t) => {
      rimNew.style.opacity = '1';
      const deg = 210 * (1 - t);
      rimNew.style.transform = `rotate(${deg}deg)`;
    }, 170);

    return Promise.all([p1, p2, p3]).then(() => {
      whlIdx = i;
      rimOld.innerHTML = '';
      rimOld.style.filter = 'none';
      rimNew.style.transform = 'rotate(0deg)';
      applySummary();
    });
  }

  function pickMaterial(i) {
    if (i === intIdx) return Promise.resolve();
    document.querySelectorAll('.vr-mat-card').forEach((b, k) => b.classList.toggle('is-active', k === i));
    const { vw, vh } = layoutCam();
    const maxR = Math.hypot(vw, vh) * 0.78;
    const isAlt = i % 2 === 1;
    intFrame.style.transformOrigin = isAlt ? '72% 62%' : '28% 38%';
    intFrame.style.transform = isAlt ? 'scale(1.45)' : 'scale(1.55)';
    intReveal.style.backgroundImage = `url(${intUrls[i]})`;

    return tween(990, (t) => {
      const r = (sampleLog(MAT_PTS, t * 0.99) / 350) * maxR;
      intReveal.style.clipPath = `circle(${r}px at 50% 50%)`;
    }, 360).then(() => {
      intIdx = i;
      intBase.style.backgroundImage = `url(${intUrls[i]})`;
      intReveal.style.clipPath = 'circle(0px at 50% 50%)';
      applySummary();
      return tween(420, (t) => {
        const sc = (isAlt ? 1.45 : 1.55) * (1 - t) + t;
        intFrame.style.transform = `scale(${sc})`;
      });
    });
  }

  async function goStep(target) {
    if (target === step || target < 0 || target > 3) return;
    const prev = step;
    step = target;
    document.querySelectorAll('.vr-tab[data-step]').forEach((b) => b.classList.toggle('is-active', Number(b.dataset.step) === step));
    topbar.classList.toggle('is-light', step === 3);
    ticker.classList.toggle('is-hidden', step !== 0);
    whlPanel.classList.toggle('is-on', step === 1);
    matPanel.classList.toggle('is-on', step === 2);
    nextBtn.textContent = step === 3 ? 'Done ✓' : 'Next step →';

    if (step === 3) {
      applySummary();
      summary.classList.add('is-on');
      await tween(1400, (t) => {
        const e = sampleLinear(WIPE_PTS, t);
        summary.style.clipPath = `inset(0 0 0 ${(1 - e) * 100}%)`;
      });
      return;
    }

    if (prev === 3) {
      await tween(900, (t) => {
        const e = sampleLinear(WIPE_PTS, t);
        summary.style.clipPath = `inset(0 0 0 ${e * 100}%)`;
      });
      summary.classList.remove('is-on');
    }

    if (step === 2) {
      const { vw, vh, hubScreenX, hubScreenY } = layoutCam();
      const maxR = Math.hypot(vw, vh) * 0.9;
      intBase.style.backgroundImage = `url(${intUrls[intIdx]})`;
      intWrap.classList.add('is-on');
      await tween(650, (t) => {
        const val = sampleLog(INT_PTS, t * 0.65);
        const rad = (val / 330) * maxR;
        intWrap.style.clipPath = `circle(${rad}px at ${hubScreenX}px ${hubScreenY}px)`;
        const fs = Math.max(1, Math.pow(330 / val, 0.45));
        intFrame.style.transform = `scale(${fs})`;
      }, 420);
      await tween(200, (t) => {
        intFrame.style.transform = `scale(${1.02 - 0.02 * t})`;
      });
      return;
    }

    if (prev === 2) {
      intWrap.classList.remove('is-on');
      intWrap.style.clipPath = 'circle(0px at 50% 50%)';
    }

    if (step === 1) {
      if (wheelAssets[whlIdx]) {
        rimNew.innerHTML = `<img src="${wheelAssets[whlIdx].rim}" alt="">`;
        caliperStatic.innerHTML = `<img src="${wheelAssets[whlIdx].cal}" alt="">`;
        wheelSlot.style.opacity = '1';
      }
      const pZ = tween(900, (t) => {
        zoom = sampleLinear(WIPE_PTS, t);
        layoutCam();
      });
      const pSpin = tween(3200, (tRaw) => {
        const ts = tRaw * 3.2;
        const deg = ts < 0.3 ? (95 * ts * ts) / 0.6 : 14.25 + 95 * (ts - 0.3) - (95 * Math.pow(ts - 0.3, 2)) / 5.8;
        rimNew.style.transform = `rotate(${deg}deg)`;
      });
      await Promise.all([pZ, pSpin]);
    } else if (step === 0) {
      wheelSlot.style.opacity = '0';
      await tween(750, (t) => {
        zoom = 1 - sampleLinear(WIPE_PTS, t);
        layoutCam();
      });
    }
  }

  function stepOption(delta) {
    if (step === 0) enqueue(() => pickColour(Math.max(0, Math.min(COLOURS.length - 1, colIdx + delta))));
    else if (step === 1) enqueue(() => pickWheel(Math.max(0, Math.min(WHEELS.length - 1, whlIdx + delta))));
    else if (step === 2) enqueue(() => pickMaterial(Math.max(0, Math.min(INTERIORS.length - 1, intIdx + delta))));
  }

  async function init() {
    let loaded = 0;
    const total = COLOURS.length + INTERIORS.length + 1;
    const bump = () => { loaded++; loaderFill.style.width = Math.min(100, Math.round((loaded / total) * 100)) + '%'; };

    // Build colour buttons immediately & show Crimson hero ASAP (~1s!)
    COLOURS.forEach((c, i) => {
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'vr-col-btn' + (i === 0 ? ' is-active' : '');
      btn.innerHTML = `<span class="vr-col-dot" style="background:${c.dot}"></span>${c.name}`;
      btn.addEventListener('click', () => enqueue(() => pickColour(i)));
      tickerTrack.appendChild(btn);
      topUrls.push(proxy(c.top, 1600));
    });

    const revealApp = () => {
      loader.classList.add('is-done');
      app.style.opacity = '1';
      layoutCam();
    };
    const failSafe = setTimeout(revealApp, 4500);

    // Load & reveal Crimson first so visitor sees VANTA R instantly (NO blank screen!)
    const firstUrl = proxy(COLOURS[0].side, 1920);
    const firstImg = await loadImg(firstUrl);
    bump();
    try {
      sideBlobs[0] = (firstImg ? await processSide(firstImg) : firstUrl) || firstUrl;
    } catch (e) {
      sideBlobs[0] = firstUrl;
    }
    bgBase.style.background = COLOURS[0].stage;
    renderCar(carBase, sideBlobs[0]);
    applySummary();
    revealApp();
    clearTimeout(failSafe);

    // Load remaining colours, interiors & wheel sheet in parallel in background
    const restColours = Promise.all(COLOURS.slice(1).map(async (c, k) => {
      const u = proxy(c.side, 1920);
      const im = await loadImg(u);
      bump();
      try { sideBlobs[k + 1] = (im ? await processSide(im) : u) || u; }
      catch (e) { sideBlobs[k + 1] = u; }
    }));

    const restInts = Promise.all(INTERIORS.map(async (m, i) => {
      const u = proxy(m.url, 1600);
      intUrls[i] = u;
      const im = await loadImg(u);
      bump();
      try { swatchUrls[i] = im ? await makeSwatch(im) : u; }
      catch (e) { swatchUrls[i] = u; }
    }));

    const restWheels = (async () => {
      const wsImg = await loadImg(proxy(WHEEL_SHEET, 2688));
      bump();
      try { await extractWheels(wsImg); } catch (e) {}
    })();

    // Attach controls immediately
    root.querySelectorAll('.vr-tab[data-step]').forEach((b) => {
      b.addEventListener('click', () => enqueue(() => goStep(Number(b.dataset.step))));
    });
    nextBtn.addEventListener('click', () => {
      if (step < 3) enqueue(() => goStep(step + 1));
      else window.location.href = (window.AK_VANTA_CFG && window.AK_VANTA_CFG.servicesUrl) || '/services/';
    });
    document.getElementById('vr-sum-back').addEventListener('click', () => enqueue(() => goStep(0)));

    let wLock = false;
    root.addEventListener('wheel', (e) => {
      if (wLock || step === 3 || Math.abs(e.deltaY) < 18) return;
      if (e.target.closest('.vr-menu-drawer')) return;
      stepOption(e.deltaY > 0 ? 1 : -1);
      wLock = true;
      setTimeout(() => { wLock = false; }, 380);
    }, { passive: true });

    window.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') stepOption(1);
      if (e.key === 'ArrowLeft') stepOption(-1);
    });

    root.addEventListener('pointermove', (e) => {
      const show = step === 0 && window.innerWidth > 1100 && !e.target.closest('button, a, header, .vr-colour-ticker');
      cursorEl.classList.toggle('is-on', show);
      cursorEl.style.left = e.clientX + 'px';
      cursorEl.style.top = e.clientY + 'px';
    }, { passive: true });

    const drawer = document.getElementById('vr-menu-drawer');
    const menuBtn = document.getElementById('vr-menu-btn');
    const menuClose = document.getElementById('vr-menu-close');
    if (menuBtn && drawer) menuBtn.addEventListener('click', () => drawer.classList.add('is-open'));
    if (menuClose && drawer) menuClose.addEventListener('click', () => drawer.classList.remove('is-open'));
    document.getElementById('vr-explore-btn').addEventListener('click', () => {
      const below = document.getElementById('ak-studio-sections');
      if (below) below.scrollIntoView({ behavior: 'smooth' });
      else window.scrollTo({ top: window.innerHeight, behavior: 'smooth' });
    });

    await Promise.all([restColours, restInts, restWheels]);

    WHEELS.forEach((w, i) => {
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'vr-whl-card' + (i === 0 ? ' is-active' : '');
      const th = wheelAssets[i] ? wheelAssets[i].thumb : '';
      btn.innerHTML = `<img src="${th}" alt="${w.name}"><div><strong>${w.name}</strong><span>${w.sub}</span></div>`;
      btn.addEventListener('click', () => enqueue(() => pickWheel(i)));
      whlPanel.appendChild(btn);
    });
    INTERIORS.forEach((m, i) => {
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'vr-mat-card' + (i === 0 ? ' is-active' : '');
      btn.innerHTML = `<img src="${swatchUrls[i] || intUrls[i]}" alt="${m.name}"><div><strong>${m.name}</strong><span>${m.sub}</span></div>`;
      btn.addEventListener('click', () => enqueue(() => pickMaterial(i)));
      matPanel.appendChild(btn);
    });
  }

  init();
})();
