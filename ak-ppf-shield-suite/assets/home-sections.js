/* =========================================================================
   AK PPF Shield Home Interactive Modules:
   1. Gloss vs Matte PPF Before/After Slider
   2. Real Three.js WebGL Curved Metallic Hood 3D Self-Healing Shield Lab
      (MeshPhysicalMaterial clearcoat:1.0, PMREM hex LED reflections,
       raycasted 1024x1024 roughnessMap/bumpMap scratches, 2.4s 60C wave,
       IntersectionObserver pause off-screen, WebGL fallback)
   ========================================================================= */
(function () {
  'use strict';

  // 1. Before / After Slider
  var ba = document.getElementById('akh-ba');
  var handle = document.getElementById('akh-ba-handle');
  if (ba && handle) {
    var down = false;
    var set = function (x) {
      var r = ba.getBoundingClientRect();
      var pct = Math.max(4, Math.min(96, ((x - r.left) / r.width) * 100));
      ba.style.setProperty('--sp', pct.toFixed(2) + '%');
    };
    ba.addEventListener('pointerdown', function (e) { down = true; set(e.clientX); });
    window.addEventListener('pointermove', function (e) { if (down) set(e.clientX); });
    window.addEventListener('pointerup', function () { down = false; });
  }

  // 2. Three.js 3D Interactive Shield Lab
  var mount = document.getElementById('akh-three-mount');
  var stage = document.getElementById('akh-lab-stage');
  var glossHud = document.getElementById('akh-gloss-hud');
  var tempHud = document.getElementById('akh-temp-hud');
  var heatBtn = document.getElementById('akh-heat-btn');
  var rstBtn = document.getElementById('akh-reset-lab');
  var waveEl = document.getElementById('akh-heat-wave');
  var fallbackCanvas = document.getElementById('akh-scratch-canvas');
  if (!mount || !stage) return;

  var scratchCount = 0;
  var healing = false;
  var healStart = 0;

  function setHUD(swirls, temp) {
    if (glossHud) {
      if (swirls <= 0.5) {
        glossHud.textContent = '100% MIRROR GLOSS';
        glossHud.classList.remove('is-warn');
      } else {
        glossHud.textContent = 'SWIRLS DETECTED';
        glossHud.classList.add('is-warn');
      }
    }
    if (tempHud && typeof temp === 'number') tempHud.textContent = Math.round(temp) + '°C';
  }

  function runFallback2D() {
    if (!fallbackCanvas) return;
    mount.hidden = true;
    fallbackCanvas.hidden = false;
    var ctx = fallbackCanvas.getContext('2d');
    var lines = [], draw = false, last = null;
    function paint() {
      var w = fallbackCanvas.width, h = fallbackCanvas.height;
      var g = ctx.createLinearGradient(0, 0, w, h);
      g.addColorStop(0, '#1e2028'); g.addColorStop(0.5, '#09090d'); g.addColorStop(1, '#292d38');
      ctx.fillStyle = g; ctx.fillRect(0, 0, w, h);
      lines.forEach(function (s) {
        ctx.strokeStyle = 'rgba(240,244,248,' + s.a + ')';
        ctx.lineWidth = s.w; ctx.lineCap = 'round';
        ctx.beginPath(); ctx.moveTo(s.x1, s.y1); ctx.lineTo(s.x2, s.y2); ctx.stroke();
      });
    }
    paint();
    function pt(e) {
      var r = fallbackCanvas.getBoundingClientRect();
      return { x: (e.clientX - r.left) / r.width * fallbackCanvas.width, y: (e.clientY - r.top) / r.height * fallbackCanvas.height };
    }
    fallbackCanvas.addEventListener('pointerdown', function (e) { draw = true; last = pt(e); });
    fallbackCanvas.addEventListener('pointermove', function (e) {
      if (!draw || !last) return;
      var p = pt(e); lines.push({ x1: last.x, y1: last.y, x2: p.x, y2: p.y, a: 0.72, w: 1.5 });
      last = p; scratchCount++; setHUD(scratchCount, 24); paint();
    });
    window.addEventListener('pointerup', function () { draw = false; last = null; });
    if (heatBtn) heatBtn.addEventListener('click', function () { lines = []; scratchCount = 0; setHUD(0, 60); paint(); setTimeout(function () { setHUD(0, 24); }, 1800); });
    if (rstBtn) rstBtn.addEventListener('click', function () { lines = []; scratchCount = 0; setHUD(0, 24); paint(); });
  }

  if (typeof window.THREE === 'undefined') {
    runFallback2D();
    return;
  }

  var THREE = window.THREE;
  var renderer;
  try {
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  } catch (e) {
    runFallback2D();
    return;
  }
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.25;
  mount.appendChild(renderer.domElement);

  var scene = new THREE.Scene();
  var camera = new THREE.PerspectiveCamera(34, 16 / 10, 0.1, 40);
  camera.position.set(0, 2.35, 4.15);
  camera.lookAt(0, -0.05, 0);

  // Build procedural studio hexagonal LED environment map via PMREMGenerator
  var envScene = new THREE.Scene();
  envScene.background = new THREE.Color(0x090a0e);
  var ledMat = new THREE.MeshBasicMaterial({ color: 0xf4f7ff });
  var accentMat = new THREE.MeshBasicMaterial({ color: 0xe11d2e });
  var ledPositions = [
    [-2.8, 3.6, -1.6], [0, 3.9, -2.0], [2.8, 3.6, -1.6],
    [-2.2, 3.8, 0.8], [2.2, 3.8, 0.8], [0, 3.7, 2.1]
  ];
  ledPositions.forEach(function (p, i) {
    var ring = new THREE.Mesh(new THREE.RingGeometry(0.46, 0.62, 6), i === 5 ? accentMat : ledMat);
    ring.position.set(p[0], p[1], p[2]);
    ring.rotation.x = Math.PI / 2;
    envScene.add(ring);
  });
  var pmrem = new THREE.PMREMGenerator(renderer);
  scene.environment = pmrem.fromScene(envScene, 0.04).texture;
  pmrem.dispose();

  // Studio Lights
  scene.add(new THREE.AmbientLight(0xffffff, 0.35));
  var keyLight = new THREE.DirectionalLight(0xffffff, 1.8);
  keyLight.position.set(2.5, 5, 3);
  scene.add(keyLight);
  var rimLight = new THREE.DirectionalLight(0xe11d2e, 1.1);
  rimLight.position.set(-4, 2.2, -2);
  scene.add(rimLight);
  var heatLight = new THREE.PointLight(0xff5a1f, 0, 8);
  heatLight.position.set(-3, 1.2, 0.6);
  scene.add(heatLight);

  // 1024x1024 Dynamic roughnessMap + bumpMap
  var MAP_SZ = 1024;
  var roughCanvas = document.createElement('canvas');
  roughCanvas.width = MAP_SZ; roughCanvas.height = MAP_SZ;
  var rCtx = roughCanvas.getContext('2d');

  var bumpCanvas = document.createElement('canvas');
  bumpCanvas.width = MAP_SZ; bumpCanvas.height = MAP_SZ;
  var bCtx = bumpCanvas.getContext('2d');

  function clearMaps() {
    rCtx.fillStyle = 'rgb(28,28,28)';
    rCtx.fillRect(0, 0, MAP_SZ, MAP_SZ);
    bCtx.fillStyle = 'rgb(128,128,128)';
    bCtx.fillRect(0, 0, MAP_SZ, MAP_SZ);
    scratchCount = 0;
    setHUD(0, 24);
  }
  clearMaps();

  var roughTex = new THREE.CanvasTexture(roughCanvas);
  var bumpTex = new THREE.CanvasTexture(bumpCanvas);
  roughTex.anisotropy = 4; bumpTex.anisotropy = 4;

  // Curved 3D Metallic Car Hood Geometry
  var hoodGeo = new THREE.PlaneGeometry(5.2, 3.3, 64, 48);
  hoodGeo.rotateX(-Math.PI / 2);
  var pos = hoodGeo.attributes.position;
  for (var i = 0; i < pos.count; i++) {
    var x = pos.getX(i), z = pos.getZ(i);
    var nx = x / 2.6, nz = z / 1.65;
    var arch = (1 - nx * nx * 0.42) * 0.34;
    var slope = -nz * 0.14;
    var powerDome = Math.exp(-Math.pow(nx * 2.1, 2)) * 0.16 * (1 - nz * nz * 0.35);
    var edgeDrop = (Math.pow(Math.abs(nx), 4) + Math.pow(Math.abs(nz), 4)) * -0.18;
    pos.setY(i, arch + slope + powerDome + edgeDrop);
  }
  hoodGeo.computeVertexNormals();

  var hoodMat = new THREE.MeshPhysicalMaterial({
    color: 0x161820,
    metalness: 0.78,
    roughness: 0.9,
    roughnessMap: roughTex,
    bumpMap: bumpTex,
    bumpScale: 0.045,
    clearcoat: 1.0,
    clearcoatRoughness: 0.04,
    reflectivity: 1.0
  });
  var hood = new THREE.Mesh(hoodGeo, hoodMat);
  scene.add(hood);

  // Subtle Crimson Edge Under-Glow Plane
  var glowPlane = new THREE.Mesh(
    new THREE.PlaneGeometry(5.3, 3.4),
    new THREE.MeshBasicMaterial({ color: 0xe11d2e, transparent: true, opacity: 0.08 })
  );
  glowPlane.rotation.x = -Math.PI / 2;
  glowPlane.position.y = -0.32;
  scene.add(glowPlane);

  // Sizing
  function resize() {
    var w = stage.clientWidth || 640;
    var h = stage.clientHeight || 400;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h, false);
  }
  resize();
  window.addEventListener('resize', resize, { passive: true });

  // Raycasted Multi-Strand Micro-Scratches
  var raycaster = new THREE.Raycaster();
  var pointer = new THREE.Vector2();
  var drawing = false;
  var prevUV = null;

  function drawStrands(uvA, uvB) {
    var ax = uvA.x * MAP_SZ, ay = (1 - uvA.y) * MAP_SZ;
    var bx = uvB.x * MAP_SZ, by = (1 - uvB.y) * MAP_SZ;
    for (var s = 0; s < 5; s++) {
      var ox = (Math.random() - 0.5) * 18;
      var oy = (Math.random() - 0.5) * 18;
      rCtx.strokeStyle = 'rgba(225,225,225,' + (0.45 + Math.random() * 0.45).toFixed(2) + ')';
      rCtx.lineWidth = 1.2 + Math.random() * 1.6;
      rCtx.lineCap = 'round';
      rCtx.beginPath(); rCtx.moveTo(ax + ox, ay + oy); rCtx.lineTo(bx + ox, by + oy); rCtx.stroke();

      bCtx.strokeStyle = 'rgba(18,18,18,0.85)';
      bCtx.lineWidth = 1.2 + Math.random() * 1.2;
      bCtx.lineCap = 'round';
      bCtx.beginPath(); bCtx.moveTo(ax + ox, ay + oy); bCtx.lineTo(bx + ox, by + oy); bCtx.stroke();
    }
    roughTex.needsUpdate = true;
    bumpTex.needsUpdate = true;
    scratchCount++;
    setHUD(scratchCount, 24);
  }

  function hitHood(e) {
    var rect = renderer.domElement.getBoundingClientRect();
    pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
    pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
    raycaster.setFromCamera(pointer, camera);
    var hits = raycaster.intersectObject(hood);
    return hits.length ? hits[0].uv : null;
  }

  var targetRotX = 0, targetRotY = 0;
  stage.addEventListener('pointerdown', function (e) {
    if (healing) return;
    drawing = true;
    prevUV = hitHood(e);
    if (stage.setPointerCapture) { try { stage.setPointerCapture(e.pointerId); } catch (err) {} }
  });
  stage.addEventListener('pointermove', function (e) {
    var rect = stage.getBoundingClientRect();
    targetRotY = ((e.clientX - rect.left) / rect.width - 0.5) * 0.24;
    targetRotX = ((e.clientY - rect.top) / rect.height - 0.5) * 0.14;
    if (drawing && !healing) {
      var uv = hitHood(e);
      if (uv && prevUV) drawStrands(prevUV, uv);
      prevUV = uv;
    }
  });
  window.addEventListener('pointerup', function () { drawing = false; prevUV = null; });

  if (heatBtn) {
    heatBtn.addEventListener('click', function () {
      if (healing) return;
      healing = true;
      healStart = performance.now();
      if (waveEl) {
        waveEl.classList.remove('is-run');
        void waveEl.offsetWidth;
        waveEl.classList.add('is-run');
      }
    });
  }
  if (rstBtn) {
    rstBtn.addEventListener('click', function () {
      healing = false;
      heatLight.intensity = 0;
      clearMaps();
      roughTex.needsUpdate = true;
      bumpTex.needsUpdate = true;
    });
  }

  // IntersectionObserver Pause When Off-Screen
  var inView = true;
  var rafId = 0;
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      inView = entries[0].isIntersecting;
      if (inView && !rafId) rafId = requestAnimationFrame(render);
    }, { threshold: 0.05 });
    io.observe(stage);
  }

  function render(now) {
    rafId = 0;
    if (!inView) return;

    hood.rotation.y += (targetRotY - hood.rotation.y) * 0.06;
    hood.rotation.x += (targetRotX - hood.rotation.x) * 0.06;

    if (healing) {
      var t = Math.min(1, (now - healStart) / 2400);
      heatLight.position.x = -3.4 + t * 6.8;
      heatLight.intensity = Math.sin(t * Math.PI) * 5.2;
      var temp = 24 + Math.sin(Math.min(1, t * 1.15) * Math.PI * 0.5) * 36;

      rCtx.fillStyle = 'rgba(28,28,28,0.08)';
      rCtx.fillRect(0, 0, MAP_SZ, MAP_SZ);
      bCtx.fillStyle = 'rgba(128,128,128,0.08)';
      bCtx.fillRect(0, 0, MAP_SZ, MAP_SZ);
      roughTex.needsUpdate = true;
      bumpTex.needsUpdate = true;
      setHUD(t < 0.88 ? 1 : 0, temp);

      if (t >= 1) {
        healing = false;
        heatLight.intensity = 0;
        clearMaps();
        roughTex.needsUpdate = true;
        bumpTex.needsUpdate = true;
        setTimeout(function () { setHUD(0, 24); }, 1400);
      }
    }

    renderer.render(scene, camera);
    rafId = requestAnimationFrame(render);
  }
  rafId = requestAnimationFrame(render);
})();
