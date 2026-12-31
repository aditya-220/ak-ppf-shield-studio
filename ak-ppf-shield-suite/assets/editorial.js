/* =========================================================================
   AK PPF SHIELD v4.1.0 — MOTIONSITES EDITORIAL JS
   Blog: Curtain Reveal + Filters + Zoom-Settle + Cursor Preview
   About: Pinned Horizontal Timeline + SVG Shield Draw + Velocity Marquee + 3D Tilt
   Contact: Live IST Hours + Quick Car Chips + SVG Shield-Verified Submit
   ========================================================================= */
(function () {
  'use strict';

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasGSAP = !reduce && window.gsap && window.ScrollTrigger;
  if (hasGSAP) window.gsap.registerPlugin(window.ScrollTrigger);

  /* ---------------- BLOG ---------------- */
  var blogRoot = document.getElementById('ak-blog-v4');
  if (blogRoot) {
    // Featured hero curtain reveal
    var curtain = document.getElementById('akb-feat-curtain');
    if (curtain && hasGSAP) {
      window.gsap.fromTo(curtain,
        { clipPath: 'inset(100% 0 0 0)' },
        { clipPath: 'inset(0% 0 0 0)', duration: 1.05, ease: 'power3.out', delay: 0.1 }
      );
    }

    // Scrubbed image parallax zoom-settle
    if (hasGSAP) {
      window.gsap.utils.toArray('[data-akb-zoom] img').forEach(function (img) {
        window.gsap.fromTo(img,
          { scale: 1.12 },
          {
            scale: 1.0, ease: 'none',
            scrollTrigger: { trigger: img, start: 'top bottom', end: 'bottom top', scrub: true }
          }
        );
      });
    }

    // Category filter pills
    var pills = blogRoot.querySelectorAll('[data-akb-filter]');
    var articles = blogRoot.querySelectorAll('[data-akb-cat]');
    pills.forEach(function (p) {
      p.addEventListener('click', function () {
        var f = (p.getAttribute('data-akb-filter') || 'all').toLowerCase();
        pills.forEach(function (x) { x.classList.toggle('is-on', x === p); });
        var shown = [];
        articles.forEach(function (a) {
          var cat = (a.getAttribute('data-category') || a.getAttribute('data-akb-cat') || '').toLowerCase();
          var hide = (f !== 'all' && cat !== f);
          a.hidden = hide;
          if (!hide) shown.push(a);
        });
        if (shown.length) {
          if (window.gsap) {
            window.gsap.killTweensOf(shown);
            window.gsap.set(shown, { opacity: 1, y: 0, rotationX: 0, clearProps: 'transform,opacity' });
            if (window.ScrollTrigger) window.ScrollTrigger.refresh();
          } else {
            shown.forEach(function (el) { el.style.opacity = '1'; el.style.transform = 'none'; });
          }
        }
      });
    });

    // Desktop cursor-follow floating preview thumbnail (gsap.quickTo)
    var prev = document.getElementById('akb-preview');
    var prevImg = document.getElementById('akb-preview-img');
    if (prev && prevImg && hasGSAP && window.matchMedia('(pointer: fine)').matches) {
      var qx = window.gsap.quickTo(prev, 'x', { duration: 0.25, ease: 'power3.out' });
      var qy = window.gsap.quickTo(prev, 'y', { duration: 0.25, ease: 'power3.out' });
      blogRoot.addEventListener('pointermove', function (e) {
        qx(e.clientX + 20);
        qy(e.clientY - 60);
      }, { passive: true });
      articles.forEach(function (a) {
        a.addEventListener('pointerenter', function () {
          var src = a.getAttribute('data-akb-thumb');
          if (src) prevImg.src = src;
          prev.classList.add('is-show');
        });
        a.addEventListener('pointerleave', function () { prev.classList.remove('is-show'); });
      });
    }
  }

  /* ---------------- ABOUT US ---------------- */
  var aboutRoot = document.getElementById('ak-about-v4');
  if (aboutRoot) {
    // Scroll-scrubbed SVG stroke-dashoffset wireframe draw
    var paths = aboutRoot.querySelectorAll('.aka-wire-path');
    if (paths.length) {
      paths.forEach(function (pt) {
        var len = pt.getTotalLength ? pt.getTotalLength() : 600;
        pt.style.strokeDasharray = String(len);
        pt.style.strokeDashoffset = String(len);
      });
      if (hasGSAP) {
        window.gsap.to(paths, {
          strokeDashoffset: 0, ease: 'none',
          scrollTrigger: { trigger: '.aka-hero', start: 'top 68px', end: 'bottom 20%', scrub: true }
        });
      } else {
        paths.forEach(function (pt) { pt.style.strokeDashoffset = '0'; });
      }
    }

    // Scroll-velocity-reactive horizontal marquee
    var velTrack = document.getElementById('aka-vel-track');
    if (velTrack && !reduce) {
      var mx = 0, baseV = -40, boost = 0, lastY = window.scrollY;
      window.addEventListener('scroll', function () {
        var dy = window.scrollY - lastY; lastY = window.scrollY;
        boost = Math.max(-220, Math.min(220, dy * 6));
      }, { passive: true });
      var lt = performance.now();
      (function loop(now) {
        var dt = Math.min(0.05, (now - lt) / 1000); lt = now;
        boost *= 0.9;
        mx += (baseV - Math.abs(boost)) * dt;
        var half = (velTrack.scrollWidth || 1000) / 2;
        if (mx <= -half) mx += half;
        velTrack.style.transform = 'translate3d(' + mx.toFixed(1) + 'px,0,0)';
        requestAnimationFrame(loop);
      })(performance.now());
    }

    // 3D mouse-tilt pillar cards
    if (!reduce && window.matchMedia('(pointer: fine)').matches) {
      aboutRoot.querySelectorAll('[data-aka-tilt]').forEach(function (card) {
        card.addEventListener('pointermove', function (e) {
          var r = card.getBoundingClientRect();
          var nx = (e.clientX - r.left) / r.width - 0.5;
          var ny = (e.clientY - r.top) / r.height - 0.5;
          card.style.transform = 'rotateY(' + (nx * 10).toFixed(1) + 'deg) rotateX(' + (-ny * 10).toFixed(1) + 'deg) translateY(-4px)';
        });
        card.addEventListener('pointerleave', function () { card.style.transform = ''; });
      });
    }

    // Pinned horizontal scroll timeline for Jaipur studio milestones
    var hSec = document.getElementById('aka-htl-sec');
    var hTrack = document.getElementById('aka-htl-track');
    if (hSec && hTrack && hasGSAP && window.innerWidth >= 768) {
      var dist = Math.max(0, hTrack.scrollWidth - window.innerWidth + 80);
      if (dist > 0) {
        window.gsap.to(hTrack, {
          x: -dist,
          ease: 'none',
          scrollTrigger: {
            trigger: hSec,
            start: 'top 68px',
            end: '+=' + dist,
            pin: true,
            scrub: 0.6,
            invalidateOnRefresh: true
          }
        });
      }
    }
  }

  /* ---------------- CONTACT US ---------------- */
  var contactRoot = document.getElementById('ak-contact-v4');
  if (contactRoot) {
    // Live JS IST hours indicator (9:30 AM - 8:30 PM IST)
    var badge = document.getElementById('akc-ist-status');
    var txt = document.getElementById('akc-ist-text');
    if (badge && txt) {
      try {
        var nowUtc = new Date();
        var istMins = ((nowUtc.getUTCHours() * 60 + nowUtc.getUTCMinutes()) + 330) % 1440;
        var open = istMins >= (9 * 60 + 30) && istMins < (20 * 60 + 30);
        badge.classList.toggle('is-closed', !open);
        txt.textContent = open ? 'Studio Open Now \u2022 Jaipur' : 'Opens 9:30 AM IST \u2022 Leave Inquiry';
      } catch (e) {}
    }

    // Quick car-brand chips auto-fill Car Model
    var carIn = document.getElementById('akc-car');
    var chips = contactRoot.querySelectorAll('[data-akc-brand]');
    chips.forEach(function (ch) {
      ch.addEventListener('click', function () {
        var brand = ch.getAttribute('data-akc-brand') || '';
        chips.forEach(function (x) { x.classList.toggle('is-on', x === ch); });
        if (carIn) {
          carIn.value = brand + ' ';
          carIn.focus();
        }
      });
    });

    // Submit -> /wp-json/ak-ppf/v1/quick-callback
    var form = document.getElementById('ake-cb-form');
    if (form) {
      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (!form.name.value.trim() || !form.phone.value.trim()) {
          alert('Please enter your name and +91 phone number.');
          return;
        }
        var btn = form.querySelector('button[type="submit"]');
        btn.disabled = true; btn.textContent = 'Sending...';
        try {
          var r = await fetch(form.getAttribute('data-cb-url') || '/wp-json/ak-ppf/v1/quick-callback', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              name: form.name.value.trim(),
              phone: form.phone.value.trim(),
              email: form.email.value.trim(),
              car_model: form.car_model.value.trim(),
              service: form.service.value,
              message: form.message.value.trim()
            })
          });
          var d = await r.json();
          form.hidden = true;
          document.getElementById('akc-ok').hidden = false;
          document.getElementById('ake-cb-msg').textContent = (d && d.message) || 'Callback requested successfully!';
        } catch (err) {
          alert('Error sending request. Please call or WhatsApp us directly.');
        } finally {
          btn.disabled = false; btn.textContent = 'Send Inquiry & Request Callback';
        }
      });
    }
  }
})();
