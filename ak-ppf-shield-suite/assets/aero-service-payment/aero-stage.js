/* =========================================================================
   EXACT AERO DRIFT ENGINE — AK PPF SHIELD SERVICE & PAYMENT STAGE
   Mode 1: 8 Direct Services | Mode 2: 6 Animated Payment Methods
   17-Keyframe Quadratic Bezier Flyer, WAAPI Select Pill, 3D Hover Tilt,
   4.2s Idle Float, Paid Consultation Modal, Quick Checkout Drawer + Sync.
   ========================================================================= */

(function () {
  'use strict';

  const root = document.getElementById('ak-aero-root');
  if (!root || !window.AK_AERO_DATA) return;

  const CFG = window.AK_AERO_DATA;
  const SERVICES = CFG.services || [];
  const PAYMENTS = CFG.payments || [];
  const CONSULTS = CFG.consultations || [];
  const MILESTONE = Number(CFG.milestone || 25000);
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const INDIA_CITIES = [
    'Jaipur, Rajasthan', 'Jodhpur, Rajasthan', 'Udaipur, Rajasthan', 'Kota, Rajasthan', 'Ajmer, Rajasthan',
    'New Delhi, Delhi', 'Gurugram, Haryana', 'Noida, Uttar Pradesh', 'Faridabad, Haryana',
    'Mumbai, Maharashtra', 'Pune, Maharashtra', 'Nagpur, Maharashtra', 'Thane, Maharashtra',
    'Bengaluru, Karnataka', 'Mysuru, Karnataka', 'Hyderabad, Telangana', 'Chennai, Tamil Nadu',
    'Kolkata, West Bengal', 'Ahmedabad, Gujarat', 'Surat, Gujarat', 'Vadodara, Gujarat',
    'Chandigarh, Chandigarh', 'Ludhiana, Punjab', 'Lucknow, Uttar Pradesh', 'Indore, Madhya Pradesh',
    'Bhopal, Madhya Pradesh', 'Kochi, Kerala', 'Coimbatore, Tamil Nadu', 'Goa, Goa', 'Guwahati, Assam',
  ];

  const dl = document.getElementById('ae-india-cities');
  if (dl) INDIA_CITIES.forEach((c) => { const o = document.createElement('option'); o.value = c; dl.appendChild(o); });
  const cityIn = document.getElementById('ae-c-city');
  if (cityIn) cityIn.value = CFG.defaultCity || 'Jaipur, Rajasthan';

  const modeWord = document.getElementById('ae-mode-word');
  const numEl = document.getElementById('ae-item-num');
  const titleEl = document.getElementById('ae-item-title');
  const subEl = document.getElementById('ae-item-sub');
  const f1El = document.getElementById('ae-f1');
  const f2El = document.getElementById('ae-f2');
  const f3El = document.getElementById('ae-f3');
  const giant = document.getElementById('ae-giant');
  const visCur = document.getElementById('ae-visual-cur');
  const visOld = document.getElementById('ae-visual-old');
  const shoeFloat = document.getElementById('ae-shoeFloat');
  const shadow = document.getElementById('ae-shadow');
  const descEl = document.getElementById('ae-desc-txt');
  const priceEl = document.getElementById('ae-price-tag');
  const rail = document.getElementById('ae-rail');
  const pill = document.getElementById('ae-pill');
  const barFill = document.getElementById('ae-bar-fill');
  const shipLbl = document.getElementById('ae-ship-lbl');
  const yLbl = document.getElementById('ae-y-lbl');
  const bLbl = document.getElementById('ae-b-lbl');
  const badge = document.getElementById('ae-bag-badge');
  const keyB = document.getElementById('ae-key-b');

  let mode = 'services';
  let idx = 0;
  let bag = (window.AK_BAG && typeof window.AK_BAG.get === 'function') ? window.AK_BAG.get() : [];
  let selectedConsult = null;
  let autoplayTimer = null;
  let interacted = false;

  if (CFG.preselect) {
    const found = SERVICES.findIndex((s) => s.id === CFG.preselect);
    if (found >= 0) idx = found;
  }

  function list() { return mode === 'services' ? SERVICES : PAYMENTS; }
  function totalINR() {
    const sv = bag.reduce((sum, item) => sum + Number(item.price || 0), 0);
    return sv + (selectedConsult ? Number(selectedConsult.price || 0) : 0);
  }
  function fmt(n) { return '₹' + Number(n || 0).toLocaleString('en-IN'); }

  function renderGiant(word, dir) {
    const oldChars = Array.from(giant.querySelectorAll('.ae-ch'));
    if (oldChars.length && !reduceMotion) {
      oldChars.forEach((ch, i) => ch.animate(
        [{ transform: 'translateY(0%)' }, { transform: `translateY(${dir >= 0 ? -105 : 105}%)` }],
        { duration: 220, delay: i * 16, fill: 'forwards', easing: 'ease-in' }
      ));
    }
    setTimeout(() => {
      giant.innerHTML = '';
      Array.from(word).forEach((c, i) => {
        const sp = document.createElement('span');
        sp.className = 'ae-ch';
        sp.innerHTML = c === ' ' ? '&nbsp;' : c;
        giant.appendChild(sp);
        if (!reduceMotion) {
          sp.animate(
            [{ transform: `translateY(${dir >= 0 ? 105 : -105}%)` }, { transform: 'translateY(0%)' }],
            { duration: 540, delay: i * 34, fill: 'both', easing: 'cubic-bezier(.22,1,.36,1)' }
          );
        }
      });
    }, oldChars.length && !reduceMotion ? 160 : 0);
  }

  function renderVisualHTML(item) {
    if (mode === 'services') return `<img src="${item.img}" alt="${item.name}">`;
    return `
      <div class="ae-pay-card">
        <div class="ae-pay-card-top">
          <div class="ae-pay-chip"></div>
          <span class="ae-pay-badge">${item.badge || 'PAY'}</span>
        </div>
        <div class="ae-pay-num">${item.id === 'upi' ? (CFG.upiId || 'akppfshield@upi') : 'AK 2026 SHIELD'}</div>
        <div class="ae-pay-foot"><span>${item.name}</span><span>${item.subtitle}</span></div>
      </div>`;
  }

  function movePill(animate) {
    const activeBtn = rail.children[idx];
    if (!activeBtn) return;
    const left = activeBtn.offsetLeft + activeBtn.offsetWidth / 2 - pill.offsetWidth / 2 + 8;
    if (animate && !reduceMotion) {
      pill.animate(
        [{ transform: getComputedStyle(pill).transform }, { transform: `translate(${left}px, -50%)` }],
        { duration: 750, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'forwards' }
      );
    } else {
      pill.style.transform = `translate(${left}px, -50%)`;
    }
  }

  function buildRail() {
    rail.innerHTML = '';
    list().forEach((item, i) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'ae-disc' + (i === idx ? ' is-active' : '');
      btn.setAttribute('aria-label', item.name);
      btn.innerHTML = mode === 'services'
        ? `<img src="${item.img}" alt="">` + (item.badge ? '<span class="ae-dot-new"></span>' : '')
        : `<span>${item.num}</span>` + (item.badge ? '<span class="ae-dot-new"></span>' : '');
      btn.addEventListener('click', () => { stopAuto(); go(i); });
      rail.appendChild(btn);
    });
    requestAnimationFrame(() => movePill(false));
  }

  function updateHUD() {
    const tot = totalINR();
    const pct = Math.min(100, Math.round((tot / MILESTONE) * 100));
    barFill.style.width = pct + '%';
    shipLbl.textContent = pct >= 100
      ? `FREE STUDIO PICKUP UNLOCKED (${fmt(tot)})`
      : `FREE STUDIO PICKUP: ${fmt(tot)} / ${fmt(MILESTONE)}`;
    yLbl.textContent = mode === 'services' ? `Payment (${bag.length})` : 'Services';
    bLbl.textContent = mode === 'services'
      ? `Add ${fmt(list()[idx].price)}`
      : `Pay ${fmt(tot)}`;
    badge.textContent = String(bag.length + (selectedConsult ? 1 : 0));
    badge.classList.toggle('is-on', bag.length > 0 || !!selectedConsult);
  }

  function go(nextIdx) {
    const arr = list();
    const clamped = ((nextIdx % arr.length) + arr.length) % arr.length;
    const dir = clamped >= idx ? 1 : -1;
    const prevHtml = visCur.innerHTML;
    idx = clamped;
    const item = arr[idx];

    root.setAttribute('data-theme', item.theme || 'volt');
    modeWord.textContent = mode === 'services' ? 'SERVICES' : 'PAYMENT';
    numEl.textContent = item.num;
    titleEl.textContent = item.name;
    subEl.textContent = item.subtitle;
    f1El.textContent = item.f1 || '';
    f2El.textContent = item.f2 || '';
    f3El.textContent = item.f3 || '';
    descEl.textContent = item.desc;
    priceEl.textContent = mode === 'services' ? fmt(item.price) : `${item.badge} / ${fmt(totalINR())}`;

    Array.from(rail.children).forEach((el, i) => el.classList.toggle('is-active', i === idx));
    movePill(true);
    renderGiant(item.name, dir);

    if (prevHtml && !reduceMotion) {
      visOld.innerHTML = prevHtml;
      visOld.style.opacity = '1';
      visOld.animate(
        [{ transform: 'translateX(0) rotate(0deg)', opacity: 1 }, { transform: `translateX(${-dir * 34}%) rotate(${-dir * 7}deg)`, opacity: 0 }],
        { duration: 380, easing: 'cubic-bezier(.4,0,1,1)', fill: 'forwards' }
      );
    }
    visCur.innerHTML = renderVisualHTML(item);
    if (!reduceMotion) {
      visCur.animate(
        [{ transform: `translateX(${dir * 38}%) rotate(${dir * 7}deg)`, opacity: 0 }, { transform: 'translateX(0) rotate(0deg)', opacity: 1 }],
        { duration: 820, delay: prevHtml ? 260 : 0, easing: 'cubic-bezier(.22,1,.36,1)', fill: 'both' }
      );
    }
    updateHUD();
  }

  function flyToBag(imgUrl) {
    if (reduceMotion) return;
    const sr = visCur.getBoundingClientRect();
    const tr = keyB.getBoundingClientRect();
    const x0 = sr.left + sr.width / 2 - 32, y0 = sr.top + sr.height / 2 - 21;
    const x2 = tr.left + tr.width / 2 - 32, y2 = tr.top + tr.height / 2 - 21;
    const x1 = (x0 + x2) / 2 + 80, y1 = Math.min(y0, y2) - 180;

    const el = document.createElement(imgUrl ? 'img' : 'div');
    el.className = 'ae-flyer';
    if (imgUrl) el.src = imgUrl; else el.style.background = '#fff';
    document.body.appendChild(el);

    const kfs = [];
    for (let i = 0; i <= 16; i++) {
      const t = i / 16;
      const x = (1 - t) * (1 - t) * x0 + 2 * (1 - t) * t * x1 + t * t * x2;
      const y = (1 - t) * (1 - t) * y0 + 2 * (1 - t) * t * y1 + t * t * y2;
      kfs.push({ transform: `translate(${x}px, ${y}px) scale(${1 - 0.65 * t}) rotate(${t * 18}deg)`, opacity: t > 0.92 ? 0.3 : 1 });
    }
    const anim = el.animate(kfs, { duration: 720, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'forwards' });
    anim.onfinish = () => {
      el.remove();
      keyB.animate(
        [{ transform: 'scale(1,1)' }, { transform: 'scale(1.28,0.8)' }, { transform: 'scale(0.9,1.1)' }, { transform: 'scale(1,1)' }],
        { duration: 360, easing: 'ease-out' }
      );
      badge.animate([{ transform: 'scale(0)' }, { transform: 'scale(1.35)' }, { transform: 'scale(1)' }], { duration: 340, easing: 'ease-out' });
    };
  }

  function addCurrentService() {
    const item = SERVICES[idx];
    if (!bag.some((b) => b.id === item.id)) {
      bag.push(item);
      if (window.AK_BAG && typeof window.AK_BAG.set === 'function') {
        window.AK_BAG.set(bag);
      }
    }
    flyToBag(item.img);
    updateHUD();
  }

  function toggleMode() {
    stopAuto();
    // Persist bag to localStorage & navigate straight to the Distill Payment page
    if (window.AK_BAG && typeof window.AK_BAG.set === 'function') {
      window.AK_BAG.set(bag);
    }
    if (CFG.paymentUrl) {
      window.location.href = CFG.paymentUrl;
      return;
    }
    mode = mode === 'services' ? 'payments' : 'services';
    root.setAttribute('data-mode', mode);
    idx = 0;
    buildRail();
    go(0);
  }

  const cModal = document.getElementById('ae-consult-modal');
  const cList = document.getElementById('ae-consult-list');
  CONSULTS.forEach((tier) => {
    const btn = document.createElement('button');
    btn.type = 'button'; btn.className = 'ae-c-tier';
    btn.innerHTML = `<div><strong>${tier.name}</strong><span>${tier.desc}</span></div><em>${fmt(tier.price)}</em>`;
    btn.addEventListener('click', () => {
      selectedConsult = tier;
      cModal.classList.remove('is-open');
      updateHUD();
    });
    cList.appendChild(btn);
  });

  const drawer = document.getElementById('ae-drawer');
  const bagSummary = document.getElementById('ae-bag-summary');
  const receipt = document.getElementById('ae-receipt');
  const form = document.getElementById('ae-checkout-form');

  function openCheckout() {
    const pm = PAYMENTS[idx] || PAYMENTS[0];
    const items = bag.map((b) => `<div>${b.name} — <strong>${fmt(b.price)}</strong></div>`).join('') || '<div>Studio Consultation / Quote</div>';
    const cons = selectedConsult ? `<div>Consultation: ${selectedConsult.name} — <strong>${fmt(selectedConsult.price)}</strong></div>` : '';
    bagSummary.innerHTML = `${items}${cons}<div style="margin-top:8px;padding-top:8px;border-top:1px solid #2b3040;">Payment: <strong>${pm.name}</strong> | Total: <strong style="color:#fbbf24;">${fmt(totalINR())}</strong></div>`;
    receipt.hidden = true;
    form.hidden = false;
    drawer.classList.add('is-open');
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('ae-confirm-btn');
    const pm = mode === 'payments' ? PAYMENTS[idx] : PAYMENTS[0];
    const payload = {
      name: document.getElementById('ae-c-name').value.trim(),
      phone: document.getElementById('ae-c-phone').value.trim(),
      address: document.getElementById('ae-c-addr').value.trim(),
      state_city: document.getElementById('ae-c-city').value.trim(),
      services: bag.map((b) => b.name),
      consultation: selectedConsult ? `${selectedConsult.name} (${fmt(selectedConsult.price)})` : 'None',
      payment_method: pm.name,
      total_inr: totalINR(),
    };
    if (!payload.name || !payload.phone) {
      receipt.hidden = false;
      receipt.textContent = 'Please enter both your name and phone number.';
      return;
    }
    btn.disabled = true; btn.textContent = 'Confirming...';
    try {
      const res = await fetch(CFG.bookingUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': CFG.nonce || '' },
        body: JSON.stringify(payload),
      });
      const data = await res.json();
      receipt.hidden = false;
      if (res.ok && data.ok) {
        form.hidden = true;
        receipt.innerHTML = `<strong>${data.message}</strong><br>ID: ${data.booking_id}<br>UPI: ${data.upi_id}<br><a href="${data.whatsapp_url}" target="_blank" rel="noopener">Open WhatsApp Confirmation</a>`;
      } else {
        receipt.textContent = (data && data.message) || 'Could not confirm booking.';
      }
    } catch (err) {
      receipt.hidden = false;
      receipt.textContent = 'Network error. Please try again.';
    } finally {
      btn.disabled = false; btn.textContent = 'Confirm & Pay';
    }
  });

  document.getElementById('ae-prev').addEventListener('click', () => { stopAuto(); go(idx - 1); });
  document.getElementById('ae-next').addEventListener('click', () => { stopAuto(); go(idx + 1); });
  document.getElementById('ae-key-x').addEventListener('click', () => { stopAuto(); cModal.classList.add('is-open'); });
  document.getElementById('ae-key-y').addEventListener('click', toggleMode);
  keyB.addEventListener('click', () => {
    stopAuto();
    if (mode === 'services') addCurrentService();
    else openCheckout();
  });
  document.querySelectorAll('[data-ae-close]').forEach((el) => el.addEventListener('click', () => {
    cModal.classList.remove('is-open');
    drawer.classList.remove('is-open');
  }));

  let wheelLock = false;
  root.addEventListener('wheel', (e) => {
    if (wheelLock || cModal.classList.contains('is-open') || drawer.classList.contains('is-open')) return;
    stopAuto();
    go(idx + (e.deltaY > 0 ? 1 : -1));
    wheelLock = true;
    setTimeout(() => { wheelLock = false; }, 1200);
  }, { passive: true });

  window.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { stopAuto(); go(idx + 1); }
    if (e.key === 'ArrowLeft')  { stopAuto(); go(idx - 1); }
    if (e.key.toLowerCase() === 'x') cModal.classList.add('is-open');
    if (e.key.toLowerCase() === 'y') toggleMode();
    if (e.key.toLowerCase() === 'b') { if (mode === 'services') addCurrentService(); else openCheckout(); }
    if (e.key === 'Escape') { cModal.classList.remove('is-open'); drawer.classList.remove('is-open'); }
  });

  let hoverX = 0, hoverY = 0;
  root.addEventListener('pointermove', (e) => {
    hoverX = (e.clientX / window.innerWidth - 0.5) * 2;
    hoverY = (e.clientY / window.innerHeight - 0.5) * 2;
  }, { passive: true });

  function floatLoop(now) {
    if (!reduceMotion) {
      const fy = Math.sin((now / 4200) * Math.PI * 2) * 10;
      shoeFloat.style.transform = `translateY(${fy.toFixed(2)}px) rotateY(${(hoverX * 9).toFixed(2)}deg) rotateX(${(-hoverY * 5).toFixed(2)}deg)`;
      shadow.style.transform = `translate(-50%, -50%) scale(${(1 - fy * 0.008).toFixed(3)})`;
    }
    requestAnimationFrame(floatLoop);
  }
  requestAnimationFrame(floatLoop);

  function stopAuto() {
    if (!interacted) {
      interacted = true;
      clearInterval(autoplayTimer);
      autoplayTimer = null;
    }
  }
  if (!reduceMotion) {
    autoplayTimer = setInterval(() => {
      if (!interacted && mode === 'services') go(idx + 1);
    }, 4200);
  }

  buildRail();
  go(idx);
})();
