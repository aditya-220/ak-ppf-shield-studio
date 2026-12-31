/* =========================================================================
   AK PPF SHIELD v4.2.0 — AWWWARDS WEBGL & INTERACTIVE UX LAYER
   1. Three.js 3D Gold + Carbon Ambient Particle Field (desktop, auto-pause)
   2. GSAP quickTo Magnetic Luxury Cursor (VIEW / DRAG / SCROLL pills)
   3. 0.9s Split-Curtain Preloader (once per session via sessionStorage)
   4. Masked Split-Word Headline Reveals (yPercent: 110 -> 0, power4.out)
   5. Tactile 18ms Mechanical Micro-SFX on CTAs & Switches
   ========================================================================= */
(function () {
  'use strict';

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var isFine = window.matchMedia('(pointer: fine)').matches;

  /* -----------------------------------------------------------------------
     3. ~1.2s SPLIT-CURTAIN PRELOADER (plays on every fresh Home page load)
     ----------------------------------------------------------------------- */
  var pre = document.getElementById('ak-preloader');
  if (pre) {
    var skipped = document.documentElement.classList.contains('ak-pre-skip') || reduce;
    if (skipped) {
      pre.classList.add('is-done');
    } else {
      var pctEl = document.getElementById('ak-pre-pct');
      var t0 = performance.now();
      var dur = 1050;
      (function tickPre(now) {
        var p = Math.min(1, (now - t0) / dur);
        var e = 1 - Math.pow(1 - p, 2);
        var v = Math.round(e * 100);
        if (pctEl) pctEl.textContent = (v < 10 ? '0' : '') + v + '%';
        if (p < 1) {
          requestAnimationFrame(tickPre);
        } else {
          pre.classList.add('is-split');
          setTimeout(function () {
            pre.classList.add('is-done');
            if (pre.parentNode) pre.parentNode.removeChild(pre);
          }, 520);
        }
      })(t0);
      // Hard safety cutoff so preloader can NEVER linger
      setTimeout(function () {
        if (pre && !pre.classList.contains('is-done')) {
          pre.classList.add('is-split');
          setTimeout(function () { pre.classList.add('is-done'); }, 520);
        }
      }, 1500);
    }
  }

  /* -----------------------------------------------------------------------
     5. TACTILE 18ms MECHANICAL MICRO-SFX (synced with #ak-nav-audio-toggle)
     ----------------------------------------------------------------------- */
  var sfxCtx = null;
  function getSfxCtx() {
    if (!sfxCtx) {
      var AC = window.AudioContext || window.webkitAudioContext;
      if (AC) { try { sfxCtx = new AC(); } catch (e) {} }
    }
    return sfxCtx;
  }
  function isMuted() {
    var nb = document.getElementById('ak-nav-audio-toggle');
    if (nb && nb.classList.contains('is-muted')) return true;
    return !!window.AK_AUDIO_MUTED;
  }
  function playTick() {
    if (isMuted() || reduce) return;
    var ctx = getSfxCtx();
    if (!ctx || ctx.state !== 'running') return;
    try {
      var now = ctx.currentTime;
      var osc = ctx.createOscillator();
      var gain = ctx.createGain();
      osc.type = 'triangle';
      osc.frequency.setValueAtTime(2400, now);
      osc.frequency.exponentialRampToValueAtTime(860, now + 0.018);
      gain.gain.setValueAtTime(0.001, now);
      gain.gain.exponentialRampToValueAtTime(0.042, now + 0.003);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.018);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start(now);
      osc.stop(now + 0.02);
    } catch (e) {}
  }
  window.AK_SFX = { tick: playTick };

  document.addEventListener('pointerdown', function (e) {
    var ctx = getSfxCtx();
    if (ctx && ctx.state === 'suspended') {
      var nb = e.target && e.target.closest && e.target.closest('#ak-nav-audio-toggle');
      if (!nb) ctx.resume().catch(function () {});
    }
    if (e.target && e.target.closest && e.target.closest('.ak-nav-cta, .akh-btn-gold, .aks-add-btn, .aks-submit-btn, .aks-seg-btn, .aks-qp, .akg-tab, .akb-pill, .akc-chip, .akc-submit, .dp-pay-btn, .dp-submit')) {
      playTick();
    }
  }, { passive: true });

  /* -----------------------------------------------------------------------
     1. THREE.JS 3D WEBGL AMBIENT PARTICLE FIELD (Desktop only, auto-pause)
     ----------------------------------------------------------------------- */
  var canvas = document.getElementById('ak-webgl-dust');
  var lowMem = (navigator.deviceMemory && navigator.deviceMemory <= 2);
  if (canvas && !reduce && !lowMem && window.innerWidth >= 768 && window.THREE) {
    try {
      var THREE = window.THREE;
      var scene = new THREE.Scene();
      var cam = new THREE.PerspectiveCamera(58, window.innerWidth / window.innerHeight, 0.1, 1000);
      cam.position.z = 42;
      var renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: false, powerPreference: 'low-power' });
      renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
      renderer.setSize(window.innerWidth, window.innerHeight, false);

      var count = 240;
      var pos = new Float32Array(count * 3);
      var cols = new Float32Array(count * 3);
      var cGoldHi = new THREE.Color('#F2DAA0');
      var cGold = new THREE.Color('#DFC07D');
      var cCarbon = new THREE.Color('#8A754A');
      for (var i = 0; i < count; i++) {
        pos[i * 3]     = (Math.random() - 0.5) * 90;
        pos[i * 3 + 1] = (Math.random() - 0.5) * 60;
        pos[i * 3 + 2] = (Math.random() - 0.5) * 48;
        var r = Math.random();
        var col = r < 0.45 ? cGoldHi : (r < 0.82 ? cGold : cCarbon);
        cols[i * 3]     = col.r;
        cols[i * 3 + 1] = col.g;
        cols[i * 3 + 2] = col.b;
      }
      var geo = new THREE.BufferGeometry();
      geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
      geo.setAttribute('color', new THREE.BufferAttribute(cols, 3));
      var mat = new THREE.PointsMaterial({ size: 0.58, vertexColors: true, transparent: true, opacity: 0.92, blending: THREE.AdditiveBlending, depthWrite: false });
      var pts = new THREE.Points(geo, mat);
      scene.add(pts);

      var mx = 0, my = 0, lastY = window.scrollY, vel = 0, running = true;
      window.addEventListener('pointermove', function (e) {
        mx = (e.clientX / window.innerWidth - 0.5) * 2;
        my = (e.clientY / window.innerHeight - 0.5) * 2;
      }, { passive: true });
      window.addEventListener('scroll', function () {
        var dy = window.scrollY - lastY; lastY = window.scrollY;
        vel = Math.max(-2.5, Math.min(2.5, dy * 0.04));
      }, { passive: true });
      window.addEventListener('resize', function () {
        cam.aspect = window.innerWidth / window.innerHeight;
        cam.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight, false);
      }, { passive: true });
      document.addEventListener('visibilitychange', function () {
        running = !document.hidden;
        if (running) requestAnimationFrame(renderDust);
      });

      var t = 0;
      function renderDust() {
        if (!running) return;
        t += 0.0022;
        vel *= 0.92;
        pts.rotation.y += (mx * 0.14 - pts.rotation.y) * 0.03 + 0.0005;
        pts.rotation.x += (my * 0.08 - pts.rotation.x) * 0.03;
        pts.position.y = Math.sin(t * 2.2) * 1.4 + vel * 1.8;
        pts.position.z = Math.abs(vel) * 2.2;
        renderer.render(scene, cam);
        requestAnimationFrame(renderDust);
      }
      requestAnimationFrame(renderDust);
    } catch (e) {}
  }

  /* -----------------------------------------------------------------------
     2. CUSTOM MAGNETIC LUXURY CURSOR (Desktop pointer: fine only)
     ----------------------------------------------------------------------- */
  var cur = document.getElementById('ak-lux-cursor');
  if (cur && isFine && !reduce && window.gsap) {
    var lbl = cur.querySelector('span');
    var qx = window.gsap.quickTo(cur, 'x', { duration: 0.22, ease: 'power3.out' });
    var qy = window.gsap.quickTo(cur, 'y', { duration: 0.22, ease: 'power3.out' });
    var shown = false;

    window.addEventListener('pointermove', function (e) {
      if (!shown) { shown = true; cur.classList.add('is-vis'); }
      qx(Math.max(0, Math.min(window.innerWidth - 18, e.clientX)));
      qy(Math.max(0, Math.min(window.innerHeight - 18, e.clientY)));
      var t = e.target;
      if (!t || !t.closest) return;
      var label = '';
      if (t.closest('.akg-ba, #dp-stage')) label = 'DRAG';
      else if (t.closest('.akg-card, .akb-card, .akb-featured')) label = 'VIEW';
      else if (t.closest('#ak-m4-cinema')) label = 'SCROLL';

      if (label) {
        if (lbl) lbl.textContent = label;
        cur.classList.add('is-pill');
        cur.classList.remove('is-link');
      } else if (t.closest('a, button, summary, [role="button"], input[type="submit"]')) {
        cur.classList.remove('is-pill');
        cur.classList.add('is-link');
      } else {
        cur.classList.remove('is-pill', 'is-link');
      }
    }, { passive: true });
    document.addEventListener('pointerleave', function () { cur.classList.remove('is-vis'); shown = false; });
  }

  /* -----------------------------------------------------------------------
     4. MASKED SPLIT-WORD HEADLINE REVEALS (H1 / H2 across all 7 pages)
     ----------------------------------------------------------------------- */
  if (!reduce && window.gsap && window.ScrollTrigger) {
    window.gsap.registerPlugin(window.ScrollTrigger);
    var heads = document.querySelectorAll('main h1, main h2');
    heads.forEach(function (h) {
      if (h.closest('#ak-m4-cinema') || h.closest('.modal-panel') || h.getAttribute('data-ak-sw')) return;
      if (h.querySelector('a, img, svg, em, i, br, span')) return;
      var text = (h.textContent || '').trim();
      if (!text || text.length > 90) return;
      h.setAttribute('data-ak-sw', '1');
      var words = text.split(/\s+/);
      h.innerHTML = words.map(function (w) {
        return '<span class="ak-sw-mask"><span class="ak-sw-in">' + w.replace(/</g, '&lt;') + '</span></span>';
      }).join(' ');
      var inners = h.querySelectorAll('.ak-sw-in');
      var rect = h.getBoundingClientRect();
      var aboveFold = rect.top < window.innerHeight * 0.92;
      if (aboveFold) {
        window.gsap.from(inners, {
          yPercent: 72,
          duration: 0.46,
          stagger: 0.03,
          ease: 'power3.out',
          clearProps: 'transform'
        });
      } else {
        window.gsap.from(inners, {
          yPercent: 100,
          duration: 0.68,
          stagger: 0.04,
          ease: 'power4.out',
          clearProps: 'transform',
          scrollTrigger: { trigger: h, start: 'top 90%', once: true }
        });
      }
    });
  }
})();
