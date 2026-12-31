/* =========================================================================
   AK PPF SHIELD v4.0.0 — GLOBAL LENIS + GSAP SCROLLTRIGGER MOTION ENGINE
   Liquid-Gold Scroll Laser | Curtain Transitions | Odometer Counters
   Cursor Spotlight Borders | Magnetic Pull | Footer Gold Spotlight
   ========================================================================= */
(function () {
  'use strict';

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Fixed 2px Liquid-Gold Scroll Progress Laser Bar + Hide WA inside BMW M4 cinema track
  var laser = document.getElementById('ak-scroll-laser');
  var cinemaTrack = document.getElementById('cinema-scroll-track');
  function updateLaser() {
    var doc = document.documentElement;
    var max = Math.max(1, doc.scrollHeight - window.innerHeight);
    var pct = Math.max(0, Math.min(100, (window.scrollY / max) * 100));
    if (laser) laser.style.width = pct.toFixed(2) + '%';
    var rb = document.getElementById('ak-blog-progress');
    if (rb) rb.style.width = pct.toFixed(2) + '%';
    if (cinemaTrack) {
      var inC = window.scrollY < (cinemaTrack.offsetTop + cinemaTrack.offsetHeight - window.innerHeight - 40);
      document.body.classList.toggle('ak-in-cinema', inC);
    }
  }
  window.addEventListener('scroll', updateLaser, { passive: true });
  updateLaser();

  // 2. Lenis Smooth Scroll synced with GSAP ScrollTrigger
  var lenis = null;
  if (!reduce && typeof window.Lenis === 'function') {
    try {
      lenis = new window.Lenis({ smoothWheel: true, lerp: 0.085, wheelMultiplier: 1.0 });
      window.AK_LENIS = lenis;
      lenis.on('scroll', function () {
        updateLaser();
        if (window.ScrollTrigger) window.ScrollTrigger.update();
      });
      if (window.gsap) {
        window.gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
        window.gsap.ticker.lagSmoothing(0);
      } else {
        var rafLenis = function (t) { lenis.raf(t); requestAnimationFrame(rafLenis); };
        requestAnimationFrame(rafLenis);
      }
    } catch (e) {}
  }

  // 3. GSAP ScrollTrigger Reveals, Scrubbed Parallax & Staggered 3D Grids
  if (!reduce && window.gsap && window.ScrollTrigger) {
    var gsap = window.gsap;
    var ST = window.ScrollTrigger;
    gsap.registerPlugin(ST);

    // Masked headline slide-ups
    gsap.utils.toArray('[data-ak-reveal="up"]').forEach(function (el) {
      gsap.from(el, {
        y: 44, opacity: 0, duration: 0.85, ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 88%', once: true }
      });
    });

    // Staggered card grids
    gsap.utils.toArray('[data-ak-stagger]').forEach(function (grid) {
      var kids = grid.children;
      if (!kids || !kids.length) return;
      gsap.from(kids, {
        y: 36, rotationX: 8, opacity: 0, duration: 0.78, stagger: 0.09, ease: 'power3.out',
        transformOrigin: '50% 100%',
        scrollTrigger: { trigger: grid, start: 'top 86%', once: true }
      });
    });

    // Scrubbed subtle image parallax + scale settle
    gsap.utils.toArray('[data-ak-parallax]').forEach(function (wrap) {
      var im = wrap.querySelector('img') || wrap;
      gsap.fromTo(im,
        { yPercent: -7, scale: 1.08 },
        {
          yPercent: 7, scale: 1.0, ease: 'none',
          scrollTrigger: { trigger: wrap, start: 'top bottom', end: 'bottom top', scrub: true }
        }
      );
    });

    // 4-Step Studio Process Scroll-Drawn 24K Gold Line
    var pLine = document.getElementById('ak-proc-line-fill');
    var pGrid = document.getElementById('ak-proc-grid');
    if (pLine && pGrid) {
      gsap.fromTo(pLine, { scaleX: 0 }, {
        scaleX: 1, ease: 'none',
        scrollTrigger: { trigger: pGrid, start: 'top 78%', end: 'bottom 58%', scrub: true }
      });
    }

    // Footer Giant Watermark Upward Parallax
    var fw = document.getElementById('ak-foot-watermark');
    var ft = document.getElementById('ak-cinema-footer');
    if (fw && ft) {
      gsap.fromTo(fw, { yPercent: 24 }, {
        yPercent: -6, ease: 'none',
        scrollTrigger: { trigger: ft, start: 'top bottom', end: 'bottom bottom', scrub: true }
      });
    }
  }

  // 4. Odometer Roll-Up Counters ([data-ak-count])
  var counters = document.querySelectorAll('[data-ak-count]');
  if (counters.length) {
    var animateCount = function (el) {
      if (el.getAttribute('data-ak-counted')) return;
      el.setAttribute('data-ak-counted', '1');
      var target = parseFloat(el.getAttribute('data-ak-count')) || 0;
      var suffix = el.getAttribute('data-ak-suffix') || '';
      var prefix = el.getAttribute('data-ak-prefix') || '';
      var start = performance.now();
      var dur = 1200;
      function step(now) {
        var t = Math.min(1, (now - start) / dur);
        var e = 1 - Math.pow(1 - t, 3);
        el.textContent = prefix + Math.round(target * e).toLocaleString('en-IN') + suffix;
        if (t < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    };
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { animateCount(en.target); io.unobserve(en.target); }
        });
      }, { threshold: 0.35 });
      counters.forEach(function (c) { io.observe(c); });
    } else counters.forEach(animateCount);
  }

  // 5. Cursor-Tracking Gold Spotlight Borders ([data-ak-spot])
  if (!reduce && window.matchMedia('(pointer: fine)').matches) {
    document.querySelectorAll('[data-ak-spot]').forEach(function (card) {
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--sx', (e.clientX - r.left).toFixed(1) + 'px');
        card.style.setProperty('--sy', (e.clientY - r.top).toFixed(1) + 'px');
      }, { passive: true });
    });

    // Magnetic Pull on buttons ([data-ak-mag])
    document.querySelectorAll('[data-ak-mag]').forEach(function (btn) {
      btn.addEventListener('pointermove', function (e) {
        var r = btn.getBoundingClientRect();
        var dx = ((e.clientX - (r.left + r.width / 2)) / (r.width / 2)) * 5;
        var dy = ((e.clientY - (r.top + r.height / 2)) / (r.height / 2)) * 4;
        btn.style.transform = 'translate3d(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px,0)';
      }, { passive: true });
      btn.addEventListener('pointerleave', function () { btn.style.transform = ''; });
    });

    // Cinema Footer 24K Gold Cursor-Spotlight Mask
    var ftEl = document.getElementById('ak-cinema-footer');
    if (ftEl) {
      ftEl.addEventListener('pointermove', function (e) {
        var r = ftEl.getBoundingClientRect();
        ftEl.style.setProperty('--fx', (e.clientX - r.left).toFixed(0) + 'px');
        ftEl.style.setProperty('--fy', (e.clientY - r.top).toFixed(0) + 'px');
      }, { passive: true });
    }
  }

  // 6. Smooth 0.35s Curtain Fade Page Transitions on internal nav clicks
  var curtain = document.getElementById('ak-curtain');
  if (curtain && !reduce) {
    document.addEventListener('click', function (e) {
      var a = e.target.closest('a');
      if (!a) return;
      var href = a.getAttribute('href') || '';
      if (!href || href.startsWith('#') || href.startsWith('tel:') || href.startsWith('mailto:') || a.target === '_blank' || e.metaKey || e.ctrlKey || e.shiftKey) return;
      try {
        var url = new URL(href, window.location.href);
        if (url.origin === window.location.origin && url.pathname !== window.location.pathname && url.pathname.indexOf('/wp-admin') === -1) {
          e.preventDefault();
          curtain.classList.add('is-in');
          setTimeout(function () { window.location.href = url.href; }, 280);
        }
      } catch (err) {}
    });
    window.addEventListener('pageshow', function () { curtain.classList.remove('is-in'); });
  }
})();
