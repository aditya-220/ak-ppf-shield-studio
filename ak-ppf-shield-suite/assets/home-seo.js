/* =========================================================================
   AK PPF Shield — Fast Before/After Sliders + Lazy-Loaded 2D Canvas
   BMW M4 Interactive Shield Lab (Key, Gravel, 60C Heat Gun, Reset)
   + GA4 Tracking Events (whatsapp_click, phone_click, form_submit, scroll_90)
   ========================================================================= */
(function () {
  'use strict';

  // 1. All Before/After Comparison Sliders
  document.querySelectorAll('[data-aks-ba]').forEach(function (box) {
    var down = false;
    function set(clientX) {
      var r = box.getBoundingClientRect();
      var pct = Math.max(4, Math.min(96, ((clientX - r.left) / r.width) * 100));
      box.style.setProperty('--sp', pct.toFixed(2) + '%');
    }
    box.addEventListener('pointerdown', function (e) { down = true; set(e.clientX); });
    window.addEventListener('pointermove', function (e) { if (down) set(e.clientX); }, { passive: true });
    window.addEventListener('pointerup', function () { down = false; });
  });

  // 2. BMW M4 Interactive Shield Lab (Lazy-initialized on scroll)
  var cv = document.getElementById('aks-m4-canvas');
  if (cv) {
    var ctx = cv.getContext('2d');
    var tool = 'key';
    var marks = []; // {type, x, y, x2, y2, r, side, alpha}
    var drawing = false;
    var lastPt = null;
    var healing = false;
    var healT = 0;
    var tempEl = document.getElementById('aks-m4-temp');
    var statusEl = document.getElementById('aks-m4-status');
    var img = new Image();
    var imgLoaded = false;

    function loadM4() {
      if (imgLoaded) return;
      imgLoaded = true;
      img.onload = function () { render(); };
      img.src = cv.getAttribute('data-bg') || '';
    }

    function resize() {
      var rect = cv.getBoundingClientRect();
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      var w = Math.max(320, Math.round(rect.width || 960));
      var h = Math.max(180, Math.round(rect.height || 540));
      if (cv.width !== w * dpr || cv.height !== h * dpr) {
        cv.width = w * dpr;
        cv.height = h * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }
      render();
    }

    function render() {
      var dpr = Math.min(window.devicePixelRatio || 1, 2);
      var W = cv.width / dpr, H = cv.height / dpr;
      ctx.clearRect(0, 0, W, H);

      // Base BMW M4 studio image (or sleek studio dark metallic fallback)
      if (img.complete && img.naturalWidth > 0) {
        var scale = Math.max(W / img.naturalWidth, H / img.naturalHeight);
        var dw = img.naturalWidth * scale, dh = img.naturalHeight * scale;
        ctx.drawImage(img, (W - dw) / 2, (H - dh) / 2, dw, dh);
      } else {
        var g = ctx.createLinearGradient(0, 0, W, H);
        g.addColorStop(0, '#1e2028'); g.addColorStop(0.5, '#0b0c10'); g.addColorStop(1, '#262934');
        ctx.fillStyle = g; ctx.fillRect(0, 0, W, H);
      }

      // Subtle dark tint & PPF split line
      ctx.fillStyle = 'rgba(0,0,0,0.16)';
      ctx.fillRect(0, 0, W / 2, H);
      ctx.fillStyle = 'rgba(212,168,67,0.06)';
      ctx.fillRect(W / 2, 0, W / 2, H);

      // Center Divider
      ctx.strokeStyle = 'rgba(212,168,67,0.85)';
      ctx.lineWidth = 2;
      ctx.beginPath(); ctx.moveTo(W / 2, 0); ctx.lineTo(W / 2, H); ctx.stroke();

      // Marks (Key Scratches & Gravel Chips)
      for (var i = 0; i < marks.length; i++) {
        var m = marks[i];
        if (m.alpha <= 0.02) continue;
        if (m.type === 'key') {
          ctx.strokeStyle = m.side === 'ppf'
            ? 'rgba(255,255,255,' + (m.alpha * 0.52).toFixed(2) + ')'
            : 'rgba(240,244,248,' + m.alpha.toFixed(2) + ')';
          ctx.lineWidth = m.side === 'ppf' ? 1.4 : 2.1;
          ctx.lineCap = 'round';
          ctx.beginPath(); ctx.moveTo(m.x, m.y); ctx.lineTo(m.x2, m.y2); ctx.stroke();
        } else {
          ctx.fillStyle = m.side === 'ppf'
            ? 'rgba(255,255,255,' + (m.alpha * 0.45).toFixed(2) + ')'
            : 'rgba(235,235,240,' + (m.alpha * 0.92).toFixed(2) + ')';
          ctx.beginPath(); ctx.arc(m.x, m.y, m.r, 0, Math.PI * 2); ctx.fill();
        }
      }

      // Thermal Heat Gun Wave (Self-heals PPF side ONLY!)
      if (healing) {
        var hx = W / 2 + healT * (W / 2 + 120) - 60;
        var hg = ctx.createLinearGradient(hx - 70, 0, hx + 70, 0);
        hg.addColorStop(0, 'transparent');
        hg.addColorStop(0.5, 'rgba(225,29,46,0.58)');
        hg.addColorStop(1, 'transparent');
        ctx.fillStyle = hg;
        ctx.fillRect(W / 2, 0, W / 2, H);
      }
    }

    function pt(e) {
      var r = cv.getBoundingClientRect();
      return { x: e.clientX - r.left, y: e.clientY - r.top, w: r.width };
    }

    function addMark(a, b) {
      var side = b.x >= b.w / 2 ? 'ppf' : 'raw';
      if (tool === 'key') {
        marks.push({ type: 'key', x: a.x, y: a.y, x2: b.x, y2: b.y, side: side, alpha: 0.92 });
      } else if (tool === 'gravel') {
        for (var i = 0; i < 4; i++) {
          marks.push({
            type: 'gravel',
            x: b.x + (Math.random() - 0.5) * 24,
            y: b.y + (Math.random() - 0.5) * 24,
            r: 1.4 + Math.random() * 2.6,
            side: side,
            alpha: 0.95
          });
        }
      }
      if (statusEl) statusEl.textContent = side === 'ppf' ? 'PPF ABSORBING IMPACT' : 'UNPROTECTED PAINT DAMAGED';
      render();
    }

    cv.addEventListener('pointerdown', function (e) {
      if (healing) return;
      drawing = true; lastPt = pt(e);
      if (tool === 'gravel') addMark(lastPt, lastPt);
      if (cv.setPointerCapture) { try { cv.setPointerCapture(e.pointerId); } catch (err) {} }
    });
    cv.addEventListener('pointermove', function (e) {
      if (!drawing || healing || !lastPt) return;
      var p = pt(e); addMark(lastPt, p); lastPt = p;
    });
    window.addEventListener('pointerup', function () { drawing = false; lastPt = null; });

    document.querySelectorAll('[data-aks-tool]').forEach(function (b) {
      b.addEventListener('click', function () {
        tool = b.getAttribute('data-aks-tool');
        document.querySelectorAll('[data-aks-tool]').forEach(function (x) { x.classList.toggle('is-on', x === b); });
      });
    });

    var heatBtn = document.getElementById('aks-m4-heat');
    if (heatBtn) {
      heatBtn.addEventListener('click', function () {
        if (healing) return;
        healing = true; healT = 0;
        var t0 = performance.now();
        function step(now) {
          healT = Math.min(1, (now - t0) / 1800);
          var temp = Math.round(24 + Math.sin(healT * Math.PI * 0.5) * 36);
          if (tempEl) tempEl.textContent = temp + '°C';
          if (statusEl) statusEl.textContent = 'HEALING PPF SIDE (60°C)';
          marks.forEach(function (m) {
            if (m.side === 'ppf') m.alpha = Math.max(0, m.alpha - 0.045);
          });
          marks = marks.filter(function (m) { return m.alpha > 0.02 || m.side === 'raw'; });
          render();
          if (healT < 1) requestAnimationFrame(step);
          else {
            healing = false;
            if (statusEl) statusEl.textContent = 'PPF RESTORED — 100% GLOSS';
            setTimeout(function () { if (tempEl) tempEl.textContent = '24°C'; }, 1200);
          }
        }
        requestAnimationFrame(step);
      });
    }
    var rstBtn = document.getElementById('aks-m4-reset');
    if (rstBtn) {
      rstBtn.addEventListener('click', function () {
        marks = []; healing = false;
        if (tempEl) tempEl.textContent = '24°C';
        if (statusEl) statusEl.textContent = 'PANEL READY';
        render();
      });
    }

    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) { loadM4(); resize(); io.disconnect(); }
      }, { rootMargin: '200px' });
      io.observe(cv);
    } else { loadM4(); resize(); }
    window.addEventListener('resize', resize, { passive: true });
  }

  // 3. GA4 Event Tracking (safe no-op if gtag not yet connected)
  function track(ev, params) {
    if (typeof window.gtag === 'function') window.gtag('event', ev, params || {});
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a) return;
    var h = a.getAttribute('href') || '';
    if (h.indexOf('wa.me') !== -1) track('whatsapp_click', { link_url: h });
    else if (h.indexOf('tel:') === 0) track('phone_click', { link_url: h });
  });
  var s90 = false;
  window.addEventListener('scroll', function () {
    if (s90) return;
    var doc = document.documentElement;
    if ((window.scrollY + window.innerHeight) / doc.scrollHeight >= 0.9) {
      s90 = true; track('scroll_90');
    }
  }, { passive: true });
})();
