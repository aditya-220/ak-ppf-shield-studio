/* =========================================================================
   AK PPF SHIELD v4.0.0 — SERVICES LUXURY CONFIGURATOR INTERACTION
   Vehicle Segment Switcher + Odometer Price Morph + Quote Estimator + Submit
   ========================================================================= */
(function () {
  'use strict';

  var root = document.getElementById('ak-srv-lab');
  if (!root) return;

  var seg = 'sedan';
  var segLabels = { sedan: 'Sedan', suv: 'SUV', super: 'Luxury Supercar' };
  var segBtns = Array.prototype.slice.call(root.querySelectorAll('.aks-seg-btn'));
  var segPill = document.getElementById('aks-seg-pill');
  var cards = Array.prototype.slice.call(root.querySelectorAll('.aks-card'));
  var qPills = Array.prototype.slice.call(root.querySelectorAll('.aks-qp'));
  var estTotal = document.getElementById('aks-est-total');
  var estSeg = document.getElementById('aks-est-seg');
  var selected = {};

  function fmt(n) { return '\u20B9' + Math.round(n).toLocaleString('en-IN'); }

  function animatePrice(el, target) {
    var from = parseFloat(el.getAttribute('data-price')) || 0;
    el.setAttribute('data-price', String(target));
    var start = performance.now(), dur = 420;
    function tick(now) {
      var t = Math.min(1, (now - start) / dur);
      var e = 1 - Math.pow(1 - t, 3);
      el.textContent = fmt(from + (target - from) * e);
      if (t < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }

  function updateTotal() {
    var sum = 0;
    cards.forEach(function (c) {
      var id = c.getAttribute('data-id');
      if (selected[id]) sum += Number(c.getAttribute('data-p-' + seg)) || 0;
    });
    if (estSeg) estSeg.textContent = segLabels[seg] || 'Sedan';
    if (estTotal) estTotal.textContent = fmt(sum);
  }

  function syncSelectionUI() {
    cards.forEach(function (c) {
      var id = c.getAttribute('data-id');
      var btn = c.querySelector('[data-aks-add]');
      if (btn) {
        var on = !!selected[id];
        btn.classList.toggle('is-added', on);
        btn.textContent = on ? 'Added \u2713' : 'Add to Quote';
      }
    });
    qPills.forEach(function (p) {
      p.classList.toggle('is-on', !!selected[p.getAttribute('data-qp')]);
    });
    updateTotal();
  }

  segBtns.forEach(function (btn, idx) {
    btn.addEventListener('click', function () {
      seg = btn.getAttribute('data-seg') || 'sedan';
      segBtns.forEach(function (b) {
        var on = b === btn;
        b.classList.toggle('is-on', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      if (segPill) segPill.style.transform = 'translateX(' + (idx * 100) + '%)';
      cards.forEach(function (c) {
        var target = Number(c.getAttribute('data-p-' + seg)) || 0;
        var pEl = c.querySelector('.aks-price-val');
        if (pEl) animatePrice(pEl, target);
      });
      updateTotal();
    });
  });

  root.querySelectorAll('[data-aks-add]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-aks-add');
      selected[id] = !selected[id];
      syncSelectionUI();
      if (selected[id]) {
        var q = document.getElementById('aks-quote');
        if (q && window.AK_LENIS) window.AK_LENIS.scrollTo(q, { offset: -70 });
      }
    });
  });

  qPills.forEach(function (p) {
    p.addEventListener('click', function () {
      var id = p.getAttribute('data-qp');
      selected[id] = !selected[id];
      syncSelectionUI();
    });
  });

  // Pre-select first flagship item if none picked? Leave 0 or parse ?service=
  try {
    var sp = new URLSearchParams(window.location.search).get('service');
    if (sp) { selected[sp] = true; syncSelectionUI(); }
  } catch (e) {}

  // Submit -> /wp-json/ak-ppf/v1/create-booking
  var form = document.getElementById('aks-booking-form');
  var verified = document.getElementById('aks-verified');
  var vMsg = document.getElementById('aks-verified-msg');
  var vWa = document.getElementById('aks-verified-wa');
  var btnSub = document.getElementById('aks-submit-btn');

  if (form) {
    form.addEventListener('submit', async function (e) {
      e.preventDefault();
      var name = (document.getElementById('aks-name').value || '').trim();
      var phone = (document.getElementById('aks-phone').value || '').trim();
      var car = (document.getElementById('aks-car').value || '').trim();
      var city = (document.getElementById('aks-city').value || '').trim();
      if (!name || !phone) {
        alert('Please enter your name and +91 phone number.');
        return;
      }
      var pickedNames = [], tot = 0;
      cards.forEach(function (c) {
        var id = c.getAttribute('data-id');
        if (selected[id]) {
          pickedNames.push(c.getAttribute('data-name') + ' (' + segLabels[seg] + ')');
          tot += Number(c.getAttribute('data-p-' + seg)) || 0;
        }
      });
      if (!pickedNames.length) pickedNames.push('General PPF Inspection (' + segLabels[seg] + ')');

      var cfg = window.AK_SRV_DATA || {};
      btnSub.disabled = true;
      btnSub.querySelector('span').textContent = 'Locking Bay Slot...';
      try {
        var res = await fetch(cfg.bookingUrl || '/wp-json/ak-ppf/v1/create-booking', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': cfg.nonce || '' },
          body: JSON.stringify({
            name: name,
            phone: phone,
            address: car ? ('Vehicle: ' + car) : 'Jaipur Studio Inspection',
            state_city: city || 'Jaipur, Rajasthan',
            services: pickedNames,
            consultation: 'Studio Quote',
            payment_method: 'Pay at Studio',
            total_inr: tot
          })
        });
        var d = await res.json();
        form.hidden = true;
        verified.hidden = false;
        if (vMsg) vMsg.textContent = (d && d.message) ? d.message + (d.booking_id ? ' (ID: ' + d.booking_id + ')' : '') : 'Your quote and inspection slot are locked.';
        var waNum = cfg.whatsapp || '918905759381';
        var waUrl = (d && d.whatsapp_url) ? d.whatsapp_url : ('https://wa.me/' + waNum + '?text=' + encodeURIComponent('Hi AK PPF Shield, quote locked for ' + name + ' | ' + pickedNames.join(', ') + ' | Est: ' + fmt(tot)));
        if (vWa) vWa.href = waUrl;
      } catch (err) {
        alert('Network error submitting quote. Please call or WhatsApp us directly.');
      } finally {
        btnSub.disabled = false;
        btnSub.querySelector('span').textContent = 'Lock Quote & Inspection Slot';
      }
    });
  }
})();
