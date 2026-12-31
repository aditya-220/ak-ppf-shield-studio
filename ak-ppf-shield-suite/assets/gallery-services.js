/* AK PPF Shield v4.0.0 — Gallery Before/After Drag Slider, Filter Tabs & Lightbox */
(function () {
  'use strict';

  var range = document.getElementById('akg-ba-range');
  var topImg = document.getElementById('akg-ba-top');
  var handle = document.getElementById('akg-ba-handle');
  if (range && topImg && handle) {
    var syncBA = function () {
      var v = Math.max(5, Math.min(95, Number(range.value) || 50));
      topImg.style.clipPath = 'inset(0 0 0 ' + v + '%)';
      handle.style.left = v + '%';
    };
    range.addEventListener('input', syncBA);
    syncBA();
  }

  var tabs = document.querySelectorAll('[data-akg-filter]');
  var cards = document.querySelectorAll('[data-akg-cat]');
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      var f = t.getAttribute('data-akg-filter');
      tabs.forEach(function (x) { x.classList.toggle('is-on', x === t); });
      cards.forEach(function (c) {
        c.hidden = (f !== 'all' && c.getAttribute('data-akg-cat') !== f);
      });
    });
  });

  var lb = document.getElementById('akg-lb');
  var lbImg = document.getElementById('akg-lb-img');
  var lbX = document.getElementById('akg-lb-x');
  if (lb && lbImg) {
    cards.forEach(function (c) {
      c.addEventListener('click', function () {
        var im = c.querySelector('img');
        if (!im) return;
        lbImg.src = im.src;
        lbImg.alt = im.alt || '';
        lb.hidden = false;
      });
    });
    if (lbX) lbX.addEventListener('click', function () { lb.hidden = true; });
    lb.addEventListener('click', function (e) { if (e.target === lb) lb.hidden = true; });
    window.addEventListener('keydown', function (e) { if (e.key === 'Escape') lb.hidden = true; });
  }
})();
