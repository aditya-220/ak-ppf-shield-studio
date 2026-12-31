/* =========================================================================
   AK PPF SHIELD v4.6.0 — CLIENT-SIDE 60FPS BEFORE/AFTER PPF VISUALIZER
   100% Private Browser Processing | 3 Finishes | Mouse/Touch/Keyboard Slider
   ========================================================================= */
(function () {
  'use strict';

  const AK_AI_RENDER_ENDPOINT = ""; // Optional Cloudflare Worker AI endpoint hook

  var stage = document.getElementById('akv-stage');
  var canvas = document.getElementById('akv-canvas');
  var line = document.getElementById('akv-line');
  var drop = document.getElementById('akv-drop');
  var fileIn = document.getElementById('akv-file');
  var tagL = document.getElementById('akv-tag-l');
  var tagR = document.getElementById('akv-tag-r');
  var ctaWa = document.getElementById('akv-cta-wa');
  if (!stage || !canvas) return;

  var ctx = canvas.getContext('2d');
  var img = new Image();
  img.crossOrigin = 'anonymous';
  var split = 0.5, mode = 'split', finish = 'gloss', mx = 0.5, my = 0.35, dragging = false;

  var FINISH_NAMES = {
    gloss: '200um Gloss Clear PPF',
    matte: 'Stealth Satin Matte PPF',
    ceramic: '9H Carbon Ceramic Shield'
  };

  function updateWaHref() {
    if (!ctaWa) return;
    var base = (ctaWa.getAttribute('href') || '').split('?')[0];
    var msg = 'Hi AK PPF Shield, I tried the PPF Visualizer (' + (FINISH_NAMES[finish] || finish) + ') and want a Free Studio AI Mockup!';
    ctaWa.setAttribute('href', base + '?text=' + encodeURIComponent(msg));
  }

  function resizeCanvas() {
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var w = Math.max(1, stage.clientWidth);
    var h = Math.max(1, stage.clientHeight);
    canvas.width = Math.round(w * dpr);
    canvas.height = Math.round(h * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    draw();
  }

  function drawCover(image, w, h) {
    var iw = image.naturalWidth || image.width || 1;
    var ih = image.naturalHeight || image.height || 1;
    var r = Math.max(w / iw, h / ih);
    var nw = iw * r, nh = ih * r;
    ctx.drawImage(image, (w - nw) / 2, (h - nh) / 2, nw, nh);
  }

  function draw() {
    var w = stage.clientWidth, h = stage.clientHeight;
    if (!w || !h || !img.complete || !(img.naturalWidth || img.width)) return;
    ctx.clearRect(0, 0, w, h);

    var cutX = mode === 'before' ? w : (mode === 'after' ? 0 : w * split);

    // Left: Original Paint
    if (cutX > 0) {
      ctx.save();
      ctx.beginPath();
      ctx.rect(0, 0, cutX, h);
      ctx.clip();
      ctx.filter = 'none';
      drawCover(img, w, h);
      ctx.restore();
    }

    // Right: PPF / Ceramic Simulated Finish
    if (cutX < w) {
      ctx.save();
      ctx.beginPath();
      ctx.rect(cutX, 0, w - cutX, h);
      ctx.clip();

      if (finish === 'gloss') {
        ctx.filter = 'contrast(1.16) saturate(1.18) brightness(1.04)';
        drawCover(img, w, h);
        ctx.filter = 'none';
        var gx = w * (0.2 + mx * 0.6);
        var sheen = ctx.createLinearGradient(gx - 140, 0, gx + 140, h);
        sheen.addColorStop(0, 'rgba(255,255,255,0)');
        sheen.addColorStop(0.5, 'rgba(255,255,255,0.22)');
        sheen.addColorStop(1, 'rgba(242,218,160,0)');
        ctx.globalCompositeOperation = 'screen';
        ctx.fillStyle = sheen;
        ctx.fillRect(cutX, 0, w - cutX, h);
      } else if (finish === 'matte') {
        ctx.filter = 'contrast(0.88) saturate(0.82) brightness(1.06)';
        drawCover(img, w, h);
        ctx.filter = 'none';
        ctx.fillStyle = 'rgba(218, 224, 234, 0.14)';
        ctx.fillRect(cutX, 0, w - cutX, h);
        var pearl = ctx.createRadialGradient(w * mx, h * my, 20, w * mx, h * my, w * 0.55);
        pearl.addColorStop(0, 'rgba(255,255,255,0.16)');
        pearl.addColorStop(1, 'rgba(255,255,255,0)');
        ctx.globalCompositeOperation = 'screen';
        ctx.fillStyle = pearl;
        ctx.fillRect(cutX, 0, w - cutX, h);
      } else {
        ctx.filter = 'contrast(1.22) saturate(1.12) brightness(0.98)';
        drawCover(img, w, h);
        ctx.filter = 'none';
        var fres = ctx.createRadialGradient(w * mx, h * my, 10, w * mx, h * my, w * 0.45);
        fres.addColorStop(0, 'rgba(223,192,125,0.24)');
        fres.addColorStop(0.5, 'rgba(255,255,255,0.1)');
        fres.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.globalCompositeOperation = 'screen';
        ctx.fillStyle = fres;
        ctx.fillRect(cutX, 0, w - cutX, h);
      }
      ctx.restore();
    }

    if (line) {
      line.style.display = mode === 'split' ? 'block' : 'none';
      line.style.left = (split * 100).toFixed(2) + '%';
    }
    if (tagL) tagL.style.opacity = mode === 'after' ? '0' : '1';
    if (tagR) {
      tagR.style.opacity = mode === 'before' ? '0' : '1';
      tagR.textContent = FINISH_NAMES[finish] || 'PPF Preview';
    }
  }

  function loadUrl(url) {
    img = new Image();
    img.crossOrigin = 'anonymous';
    img.onload = function () { draw(); };
    img.src = url;
  }

  function handleFile(file) {
    if (!file || !/^image\/(jpeg|png|webp)$/i.test(file.type)) {
      alert('Please upload a JPG, PNG, or WebP image.');
      return;
    }
    if (file.size > 10 * 1024 * 1024) {
      alert('Max file size is 10MB.');
      return;
    }
    var reader = new FileReader();
    reader.onload = function (ev) {
      var tmp = new Image();
      tmp.onload = function () {
        var maxW = 1400;
        if (tmp.naturalWidth > maxW) {
          var c = document.createElement('canvas');
          var sc = maxW / tmp.naturalWidth;
          c.width = maxW;
          c.height = Math.round(tmp.naturalHeight * sc);
          c.getContext('2d').drawImage(tmp, 0, 0, c.width, c.height);
          loadUrl(c.toDataURL('image/jpeg', 0.9));
        } else {
          loadUrl(ev.target.result);
        }
      };
      tmp.src = ev.target.result;
    };
    reader.readAsDataURL(file);
  }

  // Upload events
  if (drop && fileIn) {
    drop.addEventListener('click', function () { fileIn.click(); });
    drop.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileIn.click(); } });
    drop.addEventListener('dragover', function (e) { e.preventDefault(); drop.classList.add('is-over'); });
    drop.addEventListener('dragleave', function () { drop.classList.remove('is-over'); });
    drop.addEventListener('drop', function (e) {
      e.preventDefault(); drop.classList.remove('is-over');
      if (e.dataTransfer && e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
    });
    fileIn.addEventListener('change', function () { if (fileIn.files[0]) handleFile(fileIn.files[0]); });
  }
  var upNew = document.getElementById('akv-upload-new');
  if (upNew && fileIn) upNew.addEventListener('click', function () { fileIn.click(); });

  // Sample buttons
  var samps = document.querySelectorAll('[data-akv-sample]');
  samps.forEach(function (b) {
    b.addEventListener('click', function () {
      samps.forEach(function (x) { x.classList.toggle('is-on', x === b); });
      loadUrl(b.getAttribute('data-akv-sample'));
    });
  });
  if (samps.length) loadUrl(samps[0].getAttribute('data-akv-sample'));

  // Finish buttons
  var fins = document.querySelectorAll('[data-akv-fin]');
  fins.forEach(function (b) {
    b.addEventListener('click', function () {
      finish = b.getAttribute('data-akv-fin') || 'gloss';
      fins.forEach(function (x) { x.classList.toggle('is-on', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
      updateWaHref();
      draw();
    });
  });

  // Mode buttons
  var modes = document.querySelectorAll('[data-akv-mode]');
  modes.forEach(function (b) {
    b.addEventListener('click', function () {
      mode = b.getAttribute('data-akv-mode') || 'split';
      modes.forEach(function (x) { x.classList.toggle('is-on', x === b); });
      draw();
    });
  });

  // Slider drag + mouse reflection + keyboard arrows
  function setFromPointer(e) {
    var r = stage.getBoundingClientRect();
    mx = Math.max(0, Math.min(1, (e.clientX - r.left) / r.width));
    my = Math.max(0, Math.min(1, (e.clientY - r.top) / r.height));
    if (dragging && mode === 'split') split = Math.max(0.04, Math.min(0.96, mx));
    draw();
  }
  stage.addEventListener('pointerdown', function (e) { dragging = true; setFromPointer(e); });
  window.addEventListener('pointermove', function (e) { if (dragging || e.target === canvas) setFromPointer(e); }, { passive: true });
  window.addEventListener('pointerup', function () { dragging = false; });
  stage.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') { split = Math.max(0.04, split - 0.04); draw(); }
    if (e.key === 'ArrowRight') { split = Math.min(0.96, split + 0.04); draw(); }
  });

  window.addEventListener('resize', resizeCanvas, { passive: true });
  resizeCanvas();
})();
