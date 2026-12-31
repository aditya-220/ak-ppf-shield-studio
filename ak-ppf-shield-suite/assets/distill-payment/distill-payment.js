/* =========================================================================
   DISTILL PAYMENT SCANNER ENGINE — AK PPF SHIELD
   Continuous conveyor belt (hover slows to 35%, pointer drag + inertia),
   glowing orange laser scanner at 50%, synchronized 2D canvas haze + 3px
   dithered orange pixel dissolve (9Hz twinkle, white-hot edge) + embers,
   live bag payload from window.AK_BAG, and REST booking checkout drawer.
   ========================================================================= */
(function () {
  'use strict';

  var root = document.getElementById('ak-distill-root');
  if (!root || !window.AK_DISTILL_DATA) return;
  var CFG = window.AK_DISTILL_DATA;
  var METHODS = CFG.methods || [];
  var CONSULTS = CFG.consultations || [];

  var stage = document.getElementById('dp-stage');
  var beltCode = document.getElementById('dp-belt-code');
  var beltCards = document.getElementById('dp-belt-cards');
  var fxCanvas = document.getElementById('dp-fx');
  var counterPill = document.getElementById('dp-pill-counter');
  var bagPill = document.getElementById('dp-bag-pill');
  var drawer = document.getElementById('dp-drawer');
  var sumBox = document.getElementById('dp-summary');
  var receipt = document.getElementById('dp-receipt');
  var form = document.getElementById('dp-form');
  var methodSel = document.getElementById('dp-method-sel');
  var consultSel = document.getElementById('dp-consult-sel');
  var dl = document.getElementById('dp-india-cities');

  var INDIA_CITIES = [
    'Jaipur, Rajasthan', 'Jodhpur, Rajasthan', 'Udaipur, Rajasthan', 'Kota, Rajasthan',
    'New Delhi, Delhi', 'Gurugram, Haryana', 'Noida, Uttar Pradesh',
    'Mumbai, Maharashtra', 'Pune, Maharashtra', 'Bengaluru, Karnataka',
    'Hyderabad, Telangana', 'Chennai, Tamil Nadu', 'Kolkata, West Bengal',
    'Ahmedabad, Gujarat', 'Surat, Gujarat', 'Chandigarh, Chandigarh', 'Lucknow, Uttar Pradesh',
    'Indore, Madhya Pradesh', 'Kochi, Kerala', 'Goa, Goa'
  ];
  if (dl) INDIA_CITIES.forEach(function (c) { var o = document.createElement('option'); o.value = c; dl.appendChild(o); });

  var cityIn = document.getElementById('dp-c-city');
  if (cityIn) cityIn.value = CFG.defaultCity || 'Jaipur, Rajasthan';

  function getBag() { return (window.AK_BAG && window.AK_BAG.get) ? window.AK_BAG.get() : []; }
  function bagTotal() { return getBag().reduce(function (s, i) { return s + (Number(i.price) || 0); }, 0); }
  function fmt(n) { return '₹' + Number(n || 0).toLocaleString('en-IN'); }

  function updateBagHUD() {
    var list = getBag();
    var tot = bagTotal();
    if (bagPill) bagPill.textContent = list.length + ' service(s) • ' + fmt(tot);
  }
  updateBagHUD();
  window.addEventListener('ak:bag-updated', updateBagHUD);

  // Build Code Twin & Card Markup (2 loops for seamless infinite conveyor)
  function cardHTML(m) {
    return (
      '<div class="dp-item" data-method="' + m.id + '">' +
        '<div class="dp-card" role="button" tabindex="0" aria-label="Pay via ' + m.name + '">' +
          '<div class="dp-c-top"><span class="dp-c-num">' + m.num + ' // VERIFIED</span><span class="dp-c-badge">' + m.badge + '</span></div>' +
          '<div class="dp-c-mid"><h3>' + m.name + '</h3><p>' + m.desc + '</p></div>' +
          '<div class="dp-c-foot"><span>' + m.meta + '</span><span class="dp-c-cta">Select →</span></div>' +
        '</div>' +
      '</div>'
    );
  }
  function codeHTML(m) {
    var tot = fmt(bagTotal());
    return (
      '<div class="dp-item">' +
        '<div class="dp-code">' +
          '<span class="c">// TLS-1.3 • AK PPF SHIELD</span>' +
          '<span><em class="k">method:</em> <em class="v">"' + m.id + '"</em></span>' +
          '<span><em class="k">fee:</em> <em class="v">"' + m.badge + '"</em></span>' +
          '<span><em class="k">amount_inr:</em> <em class="v">"' + tot + '"</em></span>' +
          '<span><em class="k">verify:</em> <em class="v">"' + m.meta + '"</em></span>' +
          '<span><em class="k">sync:</em> <em class="v">["Email","Sheet","WA"]</em></span>' +
        '</div>' +
      '</div>'
    );
  }

  var loopHTMLCards = '', loopHTMLCode = '';
  for (var rep = 0; rep < 3; rep++) {
    METHODS.forEach(function (m) {
      loopHTMLCards += cardHTML(m);
      loopHTMLCode += codeHTML(m);
    });
  }
  beltCards.innerHTML = loopHTMLCards;
  beltCode.innerHTML = loopHTMLCode;

  // Populate drawer dropdowns
  METHODS.forEach(function (m) {
    var o = document.createElement('option');
    o.value = m.name; o.textContent = m.name + ' (' + m.badge + ')';
    methodSel.appendChild(o);
  });
  var noneOpt = document.createElement('option');
  noneOpt.value = ''; noneOpt.textContent = 'No consultation add-on (₹0)';
  consultSel.appendChild(noneOpt);
  CONSULTS.forEach(function (c) {
    var o = document.createElement('option');
    o.value = c.price + '|' + c.name;
    o.textContent = c.name + ' — ' + fmt(c.price);
    consultSel.appendChild(o);
  });

  function renderSummary() {
    var list = getBag();
    var cVal = consultSel.value;
    var cFee = 0, cLbl = 'None';
    if (cVal) { var sp = cVal.split('|'); cFee = Number(sp[0]) || 0; cLbl = sp[1] || ''; }
    var tot = bagTotal() + cFee;
    var lines = list.length
      ? list.map(function (b) { return '<div>' + b.name + ' — <strong>' + fmt(b.price) + '</strong></div>'; }).join('')
      : '<div>General Studio Quote / Consultation</div>';
    if (cFee) lines += '<div>Consultation: ' + cLbl + ' — <strong>' + fmt(cFee) + '</strong></div>';
    sumBox.innerHTML = lines + '<div style="margin-top:8px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.12);">Method: <strong>' + methodSel.value + '</strong> | Total: <strong style="color:#FF5A1F;">' + fmt(tot) + '</strong></div>';
  }

  function openCheckout(methodName) {
    if (methodName) methodSel.value = methodName;
    renderSummary();
    receipt.hidden = true;
    form.hidden = false;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
  }

  consultSel.addEventListener('change', renderSummary);
  methodSel.addEventListener('change', renderSummary);

  document.querySelectorAll('[data-dp-open]').forEach(function (el) {
    el.addEventListener('click', function () {
      var id = el.getAttribute('data-dp-method');
      var m = id ? METHODS.find(function (x) { return x.id === id; }) : null;
      openCheckout(m ? m.name : '');
    });
  });
  document.querySelectorAll('[data-dp-close]').forEach(function (el) {
    el.addEventListener('click', function () {
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
    });
  });

  var dragMoved = 0;
  beltCards.addEventListener('click', function (e) {
    if (dragMoved > 8) return;
    var item = e.target.closest('[data-method]');
    if (!item) return;
    var m = METHODS.find(function (x) { return x.id === item.getAttribute('data-method'); });
    if (m) openCheckout(m.name);
  });

  // Checkout submit -> /wp-json/ak-ppf/v1/create-booking
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    var btn = document.getElementById('dp-submit-btn');
    var cVal = consultSel.value;
    var cFee = 0, cLbl = 'None';
    if (cVal) { var sp = cVal.split('|'); cFee = Number(sp[0]) || 0; cLbl = sp[1] + ' (' + fmt(cFee) + ')'; }
    var list = getBag();
    var tot = bagTotal() + cFee;
    var payload = {
      name: document.getElementById('dp-c-name').value.trim(),
      phone: document.getElementById('dp-c-phone').value.trim(),
      address: document.getElementById('dp-c-addr').value.trim(),
      state_city: document.getElementById('dp-c-city').value.trim(),
      services: list.map(function (b) { return b.name; }),
      consultation: cLbl,
      payment_method: methodSel.value,
      total_inr: tot
    };
    if (!payload.name || !payload.phone) {
      receipt.hidden = false; receipt.textContent = 'Please enter your name and +91 phone number.'; return;
    }
    btn.disabled = true; btn.textContent = 'Confirming...';
    try {
      var res = await fetch(CFG.bookingUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': CFG.nonce || '' },
        body: JSON.stringify(payload)
      });
      var d = await res.json();
      receipt.hidden = false;
      if (res.ok && d.ok) {
        form.hidden = true;
        receipt.innerHTML = '<strong>' + d.message + '</strong><br>Booking ID: ' + d.booking_id + '<br>UPI ID: ' + d.upi_id + '<br><a href="' + d.whatsapp_url + '" target="_blank" rel="noopener">Open WhatsApp Confirmation</a>';
        if (window.AK_BAG) window.AK_BAG.clear();
      } else {
        receipt.textContent = (d && d.message) || 'Could not confirm booking.';
      }
    } catch (err) {
      receipt.hidden = false; receipt.textContent = 'Network error. Please try again.';
    } finally {
      btn.disabled = false; btn.textContent = 'Confirm & Pay';
    }
  });

  // Conveyor + 2D Canvas Laser Particle Dissolve Engine
  var ctx = fxCanvas.getContext('2d');
  var x = 0, vel = -46, baseSpeed = -46, hover = false, dragging = false, lastX = 0, lastT = performance.now();
  var sparks = [];

  function spawnSpark(H, scanX) {
    sparks.push({
      x: scanX + (Math.random() - 0.5) * 14,
      y: Math.random() * H,
      vx: -30 - Math.random() * 95,
      vy: (Math.random() - 0.5) * 48,
      life: 0.7 + Math.random() * 1.1,
      age: 0,
      sz: 1.5 + Math.random() * 2.5
    });
  }

  function resizeFX() {
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    fxCanvas.width = stage.clientWidth * dpr;
    fxCanvas.height = stage.clientHeight * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }
  resizeFX();
  window.addEventListener('resize', resizeFX, { passive: true });

  stage.addEventListener('pointerenter', function () { hover = true; });
  stage.addEventListener('pointerleave', function () { hover = false; dragging = false; stage.classList.remove('is-drag'); });
  stage.addEventListener('pointerdown', function (e) {
    dragging = true; dragMoved = 0; lastX = e.clientX; stage.classList.add('is-drag');
  });
  window.addEventListener('pointermove', function (e) {
    if (!dragging) return;
    var dx = e.clientX - lastX; lastX = e.clientX;
    dragMoved += Math.abs(dx);
    x += dx; vel = dx * 24;
  });
  window.addEventListener('pointerup', function () { dragging = false; stage.classList.remove('is-drag'); });

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var activeCounter = 0;

  function tick(now) {
    var dt = Math.min(0.05, (now - lastT) / 1000); lastT = now;
    var W = stage.clientWidth, H = stage.clientHeight, scanX = W / 2;
    var singleLoopW = beltCards.scrollWidth / 3 || 1200;

    if (!dragging && !reduce) {
      var target = hover ? baseSpeed * 0.35 : baseSpeed;
      vel += (target - vel) * Math.min(1, dt * 4);
      x += vel * dt;
    }
    if (x <= -singleLoopW) x += singleLoopW;
    if (x > 0) x -= singleLoopW;

    beltCards.style.transform = 'translate3d(' + x.toFixed(2) + 'px,0,0)';
    beltCode.style.transform = 'translate3d(' + x.toFixed(2) + 'px,0,0)';

    // Update counter pill based on card crossing center scanner
    var idxApprox = Math.abs(Math.round((scanX - x) / (singleLoopW / METHODS.length))) % METHODS.length;
    if (idxApprox !== activeCounter && counterPill && METHODS[idxApprox]) {
      activeCounter = idxApprox;
      counterPill.textContent = METHODS[idxApprox].name + ' • ' + METHODS[idxApprox].badge + ' • ' + METHODS[idxApprox].meta;
    }

    // 2D Canvas Particle Dissolve + Atmospheric Haze + Drifting Embers
    ctx.clearRect(0, 0, W, H);
    var haze = ctx.createRadialGradient(scanX, H / 2, 4, scanX, H / 2, 170);
    haze.addColorStop(0, 'rgba(255,90,31,0.22)');
    haze.addColorStop(0.5, 'rgba(225,29,46,0.08)');
    haze.addColorStop(1, 'transparent');
    ctx.fillStyle = haze;
    ctx.fillRect(scanX - 180, 0, 360, H);

    // 3px card-local dithered orange pixel dissolve (9Hz twinkle, white-hot edge)
    var step = 5;
    var tick9 = Math.floor(now / 111);
    for (var py = H * 0.16; py < H * 0.84; py += step) {
      for (var px = -46; px < 42; px += step) {
        var dist = Math.abs(px) / 46;
        var hash = Math.sin((px * 12.9898 + py * 78.233 + tick9 * 3.17)) * 43758.5453;
        var rnd = hash - Math.floor(hash);
        if (rnd < (1 - dist) * 0.42) {
          ctx.fillStyle = Math.abs(px) < 6
            ? 'rgba(255,247,237,' + (0.55 + rnd * 0.4).toFixed(2) + ')'
            : 'rgba(255,90,31,' + ((1 - dist) * 0.72).toFixed(2) + ')';
          ctx.fillRect(scanX + px, py, 3, 3);
        }
      }
    }

    if (!reduce && sparks.length < 48 && Math.random() < 0.7) spawnSpark(H, scanX);
    for (var i = sparks.length - 1; i >= 0; i--) {
      var sp = sparks[i];
      sp.age += dt;
      sp.x += sp.vx * dt;
      sp.y += sp.vy * dt;
      var a = 1 - sp.age / sp.life;
      if (a <= 0) { sparks.splice(i, 1); continue; }
      ctx.fillStyle = 'rgba(255,140,66,' + a.toFixed(2) + ')';
      ctx.fillRect(sp.x, sp.y, sp.sz, sp.sz);
    }

    requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
})();
