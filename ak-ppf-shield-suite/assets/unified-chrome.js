/* AK PPF Shield — Unified Cart State (localStorage) + Mobile Nav Drawer */
(function () {
  'use strict';
  var KEY = 'ak_ppf_bag_v1';

  function readBag() {
    try {
      var raw = localStorage.getItem(KEY);
      var arr = raw ? JSON.parse(raw) : [];
      return Array.isArray(arr) ? arr : [];
    } catch (e) { return []; }
  }
  function writeBag(items) {
    try { localStorage.setItem(KEY, JSON.stringify(items || [])); } catch (e) {}
    syncBadge(items || []);
    window.dispatchEvent(new CustomEvent('ak:bag-updated', { detail: items || [] }));
  }
  function totalINR(items) {
    return (items || readBag()).reduce(function (s, it) { return s + (Number(it.price) || 0); }, 0);
  }
  function fmt(n) {
    return '₹' + Number(n || 0).toLocaleString('en-IN');
  }
  function syncBadge(items) {
    var list = items || readBag();
    var tot = totalINR(list);
    document.querySelectorAll('[data-ak-bag-cnt]').forEach(function (el) { el.textContent = String(list.length); });
    document.querySelectorAll('[data-ak-bag-tot]').forEach(function (el) { el.textContent = fmt(tot); });
  }

  window.AK_BAG = {
    get: readBag,
    set: writeBag,
    add: function (item) {
      var list = readBag();
      if (!list.some(function (x) { return x.id === item.id; })) {
        list.push({ id: item.id, name: item.name, price: Number(item.price) || 0, img: item.img || '' });
        writeBag(list);
      }
      return list;
    },
    remove: function (id) {
      var list = readBag().filter(function (x) { return x.id !== id; });
      writeBag(list);
      return list;
    },
    clear: function () { writeBag([]); },
    total: totalINR,
    fmt: fmt,
    sync: syncBadge
  };

  window.addEventListener('storage', function (e) { if (e.key === KEY) syncBadge(); });

  function init() {
    syncBadge();
    var burger = document.getElementById('ak-nav-burger');
    var drawer = document.getElementById('ak-mob-drawer');
    var closeBtn = document.getElementById('ak-mob-close');
    if (burger && drawer) {
      burger.addEventListener('click', function () { drawer.classList.add('is-open'); drawer.setAttribute('aria-hidden', 'false'); });
    }
    if (closeBtn && drawer) {
      closeBtn.addEventListener('click', function () { drawer.classList.remove('is-open'); drawer.setAttribute('aria-hidden', 'true'); });
    }
    if (drawer) {
      drawer.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () { drawer.classList.remove('is-open'); });
      });
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
