/* =========================================================================
   EXACT FALCON VIDEO SIGN-IN ENGINE (3-mode responsive, WAAPI entrance,
   real WP Auth + Instant Owner Email & Google Sheet Alert webhook)
   ========================================================================= */

(function () {
  'use strict';

  const wrap = document.getElementById('fl-wrap');
  if (!wrap) return;

  const card = document.getElementById('fl-card');
  const form = document.getElementById('fl-form');
  const h1 = document.getElementById('fl-h1');
  const sub = document.getElementById('fl-sub');
  const btn = document.getElementById('loginBtn');
  const btnLbl = document.getElementById('fl-btn-lbl');
  const gBtn = document.getElementById('gBtn');
  const toggleLink = document.getElementById('fl-toggle-mode');
  const bottomTxt = document.getElementById('fl-bottom-txt');
  const msg = document.getElementById('fl-msg');

  let mode = 'signin';

  // 3-Mode Responsive Engine (land, tabport, phone) with clearInline()
  let lastLayout = '';
  function clearInline() {
    [card, wrap].forEach((el) => { if (el) el.removeAttribute('style'); });
  }
  function applyMode() {
    const vw = window.innerWidth, vh = window.innerHeight;
    let next = 'land';
    if (vw <= 640) next = 'phone';
    else if (vw < vh || vw <= 980) next = 'tabport';
    if (next !== lastLayout) {
      clearInline();
      wrap.classList.remove('mode-land', 'mode-tabport', 'mode-phone');
      wrap.classList.add('mode-' + next);
      lastLayout = next;
    }
  }
  applyMode();
  window.addEventListener('resize', applyMode, { passive: true });

  // MotionSites Staggered Spring Reveal (WAAPI, 65ms stagger, rotateX + blur -> sharp)
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const animTargets = Array.from(wrap.querySelectorAll('[data-fl-anim]'));
  const fallbackTimer = setTimeout(() => wrap.classList.remove('entry-pending'), 3500);
  if (animTargets.length && !reduceMotion) {
    const anims = animTargets.map((el, i) => el.animate(
      [
        { opacity: 0, transform: 'translateY(18px) rotateX(8deg)', filter: 'blur(4px)' },
        { opacity: 1, transform: 'translateY(0px) rotateX(0deg)', filter: 'blur(0px)' },
      ],
      { duration: 680, delay: 75 + i * 65, easing: 'cubic-bezier(0.22, 1, 0.36, 1)', fill: 'both' }
    ));
    Promise.allSettled(anims.map((a) => a.finished)).then(() => {
      clearTimeout(fallbackTimer);
      wrap.classList.remove('entry-pending');
      anims.forEach((a) => { try { a.cancel(); } catch (e) {} });
    });
  } else {
    clearTimeout(fallbackTimer);
    wrap.classList.remove('entry-pending');
  }

  // Interactive 3D Layered AK Shield Emblem — smooth rAF lerp-tilt (+/-18deg) + specular cursor tracking
  const emblem = document.getElementById('fl-emblem-3d');
  const glare = document.getElementById('fl-em-glare');
  if (emblem && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
    let tx = 0, ty = 0, cx = 0, cy = 0, raf = 0, active = false;
    const renderTilt = () => {
      cx += (tx - cx) * 0.14;
      cy += (ty - cy) * 0.14;
      emblem.style.transform = `rotateX(${cx.toFixed(2)}deg) rotateY(${cy.toFixed(2)}deg)`;
      if (active || Math.abs(tx - cx) > 0.05 || Math.abs(ty - cy) > 0.05) {
        raf = requestAnimationFrame(renderTilt);
      } else {
        raf = 0;
        emblem.classList.remove('is-tracking');
        emblem.style.transform = '';
      }
    };
    const pane = wrap.querySelector('.fl-pane') || wrap;
    pane.addEventListener('pointermove', (e) => {
      const r = emblem.getBoundingClientRect();
      const dx = Math.max(-1, Math.min(1, (e.clientX - (r.left + r.width / 2)) / 220));
      const dy = Math.max(-1, Math.min(1, (e.clientY - (r.top + r.height / 2)) / 220));
      tx = -dy * 18;
      ty = dx * 18;
      if (glare) {
        glare.style.setProperty('--mx', (50 + dx * 42).toFixed(1) + '%');
        glare.style.setProperty('--my', (50 + dy * 42).toFixed(1) + '%');
      }
      if (!active) {
        active = true;
        emblem.classList.add('is-tracking');
      }
      if (!raf) raf = requestAnimationFrame(renderTilt);
    }, { passive: true });
    pane.addEventListener('pointerleave', () => {
      active = false;
      tx = 0; ty = 0;
      if (glare) { glare.style.setProperty('--mx', '30%'); glare.style.setProperty('--my', '24%'); }
      if (!raf) raf = requestAnimationFrame(renderTilt);
    });
  }

  // Magnetic 3D Button Pull (+/-4px) for primary & Google buttons
  if (!reduceMotion && window.matchMedia('(pointer: fine)').matches) {
    [btn, gBtn].forEach((b) => {
      if (!b) return;
      b.addEventListener('pointermove', (e) => {
        const r = b.getBoundingClientRect();
        const px = Math.max(-1, Math.min(1, (e.clientX - (r.left + r.width / 2)) / (r.width / 2)));
        const py = Math.max(-1, Math.min(1, (e.clientY - (r.top + r.height / 2)) / (r.height / 2)));
        b.style.transform = `translate3d(${(px * 4).toFixed(2)}px, ${(py * 4).toFixed(2)}px, 0)`;
      }, { passive: true });
      b.addEventListener('pointerleave', () => {
        b.style.transform = '';
      });
    });
  }

  // Toggle Sign In <-> Quick Sign Up
  toggleLink.addEventListener('click', (e) => {
    e.preventDefault();
    mode = mode === 'signin' ? 'signup' : 'signin';
    card.classList.toggle('is-signup', mode === 'signup');
    if (mode === 'signup') {
      h1.textContent = 'Create Your Studio Pass';
      sub.textContent = 'Register once for PPF warranty tracking, quotes & instant booking.';
      btnLbl.textContent = 'Create Account';
      bottomTxt.textContent = 'Already have an account?';
      toggleLink.textContent = 'Sign In';
    } else {
      h1.textContent = 'Welcome Back';
      sub.textContent = 'Sign in to access your AK PPF Shield garage, warranty & bookings.';
      btnLbl.textContent = 'Log In';
      bottomTxt.textContent = 'New to AK PPF Shield?';
      toggleLink.textContent = 'Start Free';
    }
    msg.textContent = '';
    msg.classList.remove('is-ok');
  });

  // Real WP Auth + Instant Owner Email & Google Sheet Webhook
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const cfg = window.AK_FALCON_CFG || {};
    const email = document.getElementById('fl-email').value.trim();
    const password = document.getElementById('fl-password').value;
    const name = document.getElementById('fl-name').value.trim();

    if (!email || !password) {
      msg.textContent = 'Please enter both email and password.';
      msg.classList.remove('is-ok');
      return;
    }

    btn.disabled = true;
    btnLbl.textContent = mode === 'signup' ? 'Creating...' : 'Signing in...';
    msg.textContent = '';

    try {
      const res = await fetch(cfg.restUrl || '/wp-json/ak-ppf/v1/auth-event', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': cfg.nonce || '',
        },
        body: JSON.stringify({ mode, email, password, name }),
      });
      const data = await res.json();
      if (res.ok && data.ok) {
        msg.textContent = data.message || 'Signed in!';
        msg.classList.add('is-ok');
        let nextUrl = cfg.homeUrl || '/';
        try {
          const sp = new URLSearchParams(window.location.search);
          const rt = sp.get('redirect_to');
          if (rt && rt.startsWith('/') && !rt.startsWith('//')) nextUrl = rt;
        } catch (e2) {}
        setTimeout(() => { window.location.href = nextUrl; }, 650);
      } else {
        msg.textContent = (data && data.message) || 'Authentication failed.';
        msg.classList.remove('is-ok');
      }
    } catch (err) {
      msg.textContent = 'Network error. Please try again.';
      msg.classList.remove('is-ok');
    } finally {
      btn.disabled = false;
      btnLbl.textContent = mode === 'signup' ? 'Create Account' : 'Log In';
    }
  });

  // Continue with Google -> Live OAuth if configured, else sleek inline Gmail quick-access
  const gmailPanel = document.getElementById('fl-gmail-panel');
  const gmailCancel = document.getElementById('fl-gmail-cancel');
  const gmailBtn = document.getElementById('fl-gmail-btn');
  const gmailLbl = document.getElementById('fl-gmail-lbl');
  const gmailEmail = document.getElementById('fl-gmail-email');
  const gmailName = document.getElementById('fl-gmail-name');

  gBtn.addEventListener('click', () => {
    const cfg = window.AK_FALCON_CFG || {};
    msg.textContent = '';
    msg.classList.remove('is-ok');
    if (cfg.googleOAuthReady && cfg.googleOAuthUrl) {
      window.location.href = cfg.googleOAuthUrl;
      return;
    }
    if (gmailPanel) {
      gmailPanel.hidden = false;
      if (gmailEmail) gmailEmail.focus();
    }
  });

  if (gmailCancel && gmailPanel) {
    gmailCancel.addEventListener('click', () => {
      gmailPanel.hidden = true;
      msg.textContent = '';
    });
  }

  if (gmailPanel) {
    gmailPanel.addEventListener('submit', async (e) => {
      e.preventDefault();
      const cfg = window.AK_FALCON_CFG || {};
      const emailVal = (gmailEmail ? gmailEmail.value : '').trim();
      const nameVal = (gmailName ? gmailName.value : '').trim();
      if (!emailVal || emailVal.indexOf('@') === -1) {
        msg.textContent = 'Please enter a valid Gmail or email address.';
        msg.classList.remove('is-ok');
        return;
      }
      if (gmailBtn) gmailBtn.disabled = true;
      if (gmailLbl) gmailLbl.textContent = 'Continuing...';
      msg.textContent = '';
      try {
        const res = await fetch(cfg.restUrl || '/wp-json/ak-ppf/v1/auth-event', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': cfg.nonce || '',
          },
          body: JSON.stringify({ mode: 'gmail', email: emailVal, name: nameVal }),
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          msg.textContent = data.message || 'Signed in!';
          msg.classList.add('is-ok');
          let nextUrl = cfg.homeUrl || '/';
          try {
            const sp = new URLSearchParams(window.location.search);
            const rt = sp.get('redirect_to');
            if (rt && rt.startsWith('/') && !rt.startsWith('//')) nextUrl = rt;
          } catch (e2) {}
          setTimeout(() => { window.location.href = nextUrl; }, 550);
        } else {
          msg.textContent = (data && data.message) || 'Could not sign in right now. Please try again.';
          msg.classList.remove('is-ok');
        }
      } catch (err) {
        msg.textContent = 'Connection error. Please try again.';
        msg.classList.remove('is-ok');
      } finally {
        if (gmailBtn) gmailBtn.disabled = false;
        if (gmailLbl) gmailLbl.textContent = 'Continue to Studio';
      }
    });
  }
})();
