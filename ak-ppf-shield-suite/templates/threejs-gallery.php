<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ak_st = AK_SUITE_URL . 'assets/studio/';
?>
<!-- AK PPF SHIELD — Autonomous Three.js 3D Orbital Showroom (Shortcode: [ak_threejs_gallery]) -->
<section id="ak-3d-showroom" aria-label="Autonomous 3D Luxury PPF Showroom">
  <div id="ak3d-gl-wrap"></div>
  <div class="ak3d-hud-top">
    <div class="ak3d-brand"><span class="ak3d-dot"></span>AK PPF SHOWROOM</div>
    <div class="ak3d-auto-badge"><span class="ak3d-pulse"></span>3D Autonomous Tour</div>
  </div>
  <div class="ak3d-hud-bottom">
    <div>
      <div class="ak3d-kicker" id="ak3d-brand">BMW M DIVISION</div>
      <div class="ak3d-title" id="ak3d-model">M3 Coupe</div>
      <div class="ak3d-sub" id="ak3d-finish">Yas Marina Sky Blue · 200µm PPF</div>
    </div>
    <div class="ak3d-progress-col">
      <div class="ak3d-code" id="ak3d-code">01 / 06</div>
      <div class="ak3d-bar"><div class="ak3d-bar-fill" id="ak3d-bar-fill"></div></div>
    </div>
  </div>
</section>

<style>
  #ak-3d-showroom {
    position: relative;
    width: 100%;
    height: min(86vh, 820px);
    min-height: 540px;
    overflow: hidden;
    background: #050608;
    color: #f7f5f0;
    font-family: 'Inter', -apple-system, sans-serif;
    isolation: isolate;
  }
  #ak3d-gl-wrap { position: absolute; inset: 0; z-index: 1; }
  #ak3d-gl-wrap canvas { display: block; width: 100%; height: 100%; }
  .ak3d-hud-top {
    position: absolute; top: 0; left: 0; right: 0; z-index: 5;
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px clamp(18px, 3vw, 44px); pointer-events: none;
  }
  .ak3d-brand {
    display: flex; align-items: center; gap: 10px;
    font-family: 'Inter Tight', sans-serif; font-size: 0.78rem;
    font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase;
  }
  .ak3d-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: linear-gradient(135deg, #f5dfaa, #b58d42);
    box-shadow: 0 0 14px rgba(223,192,125,0.95);
  }
  .ak3d-auto-badge {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: 'Inter Tight', sans-serif; font-size: 0.66rem; font-weight: 600;
    letter-spacing: 0.16em; text-transform: uppercase; color: #f5dfaa;
    padding: 6px 13px; border-radius: 999px;
    background: rgba(12,13,18,0.72); border: 1px solid rgba(223,192,125,0.32);
    backdrop-filter: blur(10px);
  }
  .ak3d-pulse {
    width: 6px; height: 6px; border-radius: 50%; background: #4ade80;
    box-shadow: 0 0 10px #4ade80; animation: ak3dPulse 1.6s infinite;
  }
  @keyframes ak3dPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.45; transform: scale(0.75); }
  }
  .ak3d-hud-bottom {
    position: absolute; left: 0; right: 0; bottom: 0; z-index: 5;
    display: flex; align-items: flex-end; justify-content: space-between;
    padding: 24px clamp(18px, 3vw, 44px); pointer-events: none;
    background: linear-gradient(0deg, rgba(5,6,8,0.88) 0%, transparent 100%);
  }
  .ak3d-kicker {
    font-family: 'Inter Tight', sans-serif; font-size: 0.7rem; font-weight: 600;
    letter-spacing: 0.22em; text-transform: uppercase; color: #dfc07d;
  }
  .ak3d-title {
    font-family: 'Inter Tight', sans-serif;
    font-size: clamp(1.7rem, 3.8vw, 3.1rem);
    font-weight: 800; letter-spacing: -0.035em; line-height: 1.04; margin-top: 4px;
    transition: opacity 0.4s ease, transform 0.4s ease;
  }
  .ak3d-sub {
    font-size: 0.86rem; color: #b8c0ce; margin-top: 5px;
    transition: opacity 0.4s ease;
  }
  .ak3d-swap { opacity: 0 !important; transform: translateY(10px); }
  .ak3d-progress-col { display: flex; flex-direction: column; align-items: flex-end; gap: 8px; }
  .ak3d-code {
    font-family: 'Inter Tight', sans-serif; font-size: 0.84rem; font-weight: 700;
    letter-spacing: 0.16em; color: #f5dfaa;
  }
  .ak3d-bar {
    width: 112px; height: 2px; border-radius: 2px;
    background: rgba(255,255,255,0.14); overflow: hidden;
  }
  .ak3d-bar-fill {
    width: 0%; height: 100%;
    background: linear-gradient(90deg, #b58d42, #f5dfaa);
  }
  @media (max-width: 720px) {
    #ak-3d-showroom { height: 68vh; min-height: 440px; }
    .ak3d-hud-bottom { flex-direction: column; align-items: flex-start; gap: 14px; }
    .ak3d-progress-col { align-items: flex-start; }
  }
</style>

<script>
(function () {
  'use strict';
  /* UPDATE THESE 6 URLS TO THE UPLOADED WP MEDIA / PLUGIN ASSET PATHS */
  const SHOWROOM_CARS = [
    { code: '01', brand: 'BMW M DIVISION',    model: 'M3 Coupe',     finish: 'Yas Marina Sky Blue · 200µm PPF', img: <?php echo wp_json_encode( $ak_st . 'bmw-m3-coupe-skyblue-gloss-ppf.webp' ); ?> },
    { code: '02', brand: 'MERCEDES-MAYBACH',  model: 'GLS 600',      finish: 'Two-Tone Champagne · 9H Ceramic', img: <?php echo wp_json_encode( $ak_st . 'maybach-gls600-ceramic.webp' ); ?> },
    { code: '03', brand: 'BMW FLAGSHIP',      model: '740d M-Sport', finish: 'Sapphire Black · Mirror Gloss PPF', img: <?php echo wp_json_encode( $ak_st . 'bmw-740d-gloss-ppf.webp' ); ?> },
    { code: '04', brand: 'BMW M PERFORMANCE', model: 'M340i LCI',    finish: 'Stealth Satin Matte PPF', img: <?php echo wp_json_encode( $ak_st . 'bmw-m340i-stealth-matte-ppf.webp' ); ?> },
    { code: '05', brand: 'BMW LUXURY SUV',    model: 'X7 40d',       finish: 'Carbon Black · Full Body Armor', img: <?php echo wp_json_encode( $ak_st . 'bmw-x7-40d-carbon-ppf.webp' ); ?> },
    { code: '06', brand: 'BMW GRAN TURISMO',  model: '630d M-Sport', finish: 'Mineral White · Self-Healing PPF', img: <?php echo wp_json_encode( $ak_st . 'bmw-630d-white-gloss-ppf.webp' ); ?> }
  ];

  function bootShowroom() {
    const root = document.getElementById('ak-3d-showroom');
    const wrap = document.getElementById('ak3d-gl-wrap');
    if (!root || !wrap || !window.THREE) return;

    const N = SHOWROOM_CARS.length;
    const RADIUS = 8.4;
    const DWELL = 4.6;

    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x050608, 0.042);

    const camera = new THREE.PerspectiveCamera(42, root.clientWidth / Math.max(1, root.clientHeight), 0.1, 120);
    const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(root.clientWidth, root.clientHeight);
    renderer.setClearColor(0x050608, 1);
    wrap.appendChild(renderer.domElement);

    scene.add(new THREE.AmbientLight(0xffffff, 0.78));
    const floorRing = new THREE.Mesh(
      new THREE.RingGeometry(RADIUS - 0.06, RADIUS + 0.08, 128),
      new THREE.MeshBasicMaterial({ color: 0xdfc07d, transparent: true, opacity: 0.25, side: THREE.DoubleSide })
    );
    floorRing.rotation.x = -Math.PI / 2;
    floorRing.position.y = -2.2;
    scene.add(floorRing);

    const outerHalo = new THREE.Mesh(
      new THREE.TorusGeometry(RADIUS + 2.8, 0.025, 16, 160),
      new THREE.MeshBasicMaterial({ color: 0xf5dfaa, transparent: true, opacity: 0.28 })
    );
    outerHalo.rotation.x = Math.PI / 2.25;
    outerHalo.position.y = 0.6;
    scene.add(outerHalo);

    const topHalo = new THREE.Mesh(
      new THREE.TorusGeometry(RADIUS - 1.2, 0.018, 16, 140),
      new THREE.MeshBasicMaterial({ color: 0xb58d42, transparent: true, opacity: 0.22 })
    );
    topHalo.rotation.x = Math.PI / 1.85;
    topHalo.position.y = 3.1;
    scene.add(topHalo);

    const grid = new THREE.GridHelper(48, 36, 0x3b311e, 0x15171e);
    grid.position.y = -2.25;
    scene.add(grid);

    const P_COUNT = 820;
    const pPos = new Float32Array(P_COUNT * 3);
    for (let i = 0; i < P_COUNT; i++) {
      const a = Math.random() * Math.PI * 2;
      const r = 4 + Math.random() * 24;
      pPos[i * 3] = Math.cos(a) * r;
      pPos[i * 3 + 1] = -3 + Math.random() * 14;
      pPos[i * 3 + 2] = Math.sin(a) * r;
    }
    const pGeo = new THREE.BufferGeometry();
    pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
    const particles = new THREE.Points(pGeo, new THREE.PointsMaterial({
      color: 0xf2daa0, size: 0.08, transparent: true, opacity: 0.72,
      blending: THREE.AdditiveBlending, depthWrite: false
    }));
    scene.add(particles);

    const loader = new THREE.TextureLoader();
    loader.setCrossOrigin('anonymous');
    const panels = [];
    SHOWROOM_CARS.forEach((car, i) => {
      const angle = (i / N) * Math.PI * 2;
      const holder = new THREE.Group();
      holder.position.set(Math.sin(angle) * RADIUS, 0.35, Math.cos(angle) * RADIUS);
      holder.lookAt(0, 0.35, 0);
      holder.rotateY(Math.PI);

      const tex = loader.load(car.img);
      tex.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());
      holder.add(new THREE.Mesh(
        new THREE.PlaneGeometry(6.4, 3.6),
        new THREE.MeshBasicMaterial({ map: tex, side: THREE.DoubleSide })
      ));
      const border = new THREE.LineSegments(
        new THREE.EdgesGeometry(new THREE.PlaneGeometry(6.52, 3.72)),
        new THREE.LineBasicMaterial({ color: 0xdfc07d, transparent: true, opacity: 0.65 })
      );
      border.position.z = 0.02;
      holder.add(border);

      const scanBar = new THREE.Mesh(
        new THREE.PlaneGeometry(0.14, 3.66),
        new THREE.MeshBasicMaterial({ color: 0xf5dfaa, transparent: true, opacity: 0, blending: THREE.AdditiveBlending, depthWrite: false })
      );
      scanBar.position.z = 0.05;
      holder.add(scanBar);
      scene.add(holder);
      panels.push({ holder, scanBar });
    });

    let mx = 0, my = 0;
    root.addEventListener('pointermove', (e) => {
      const r = root.getBoundingClientRect();
      mx = ((e.clientX - r.left) / r.width - 0.5) * 0.9;
      my = ((e.clientY - r.top) / r.height - 0.5) * 0.5;
    });

    const elBrand = document.getElementById('ak3d-brand');
    const elModel = document.getElementById('ak3d-model');
    const elFinish = document.getElementById('ak3d-finish');
    const elCode = document.getElementById('ak3d-code');
    const elBar = document.getElementById('ak3d-bar-fill');
    let activeIdx = -1;

    function updateHud(idx) {
      if (idx === activeIdx) return;
      activeIdx = idx;
      const c = SHOWROOM_CARS[idx];
      elModel.classList.add('ak3d-swap');
      elFinish.classList.add('ak3d-swap');
      setTimeout(() => {
        elBrand.textContent = c.brand;
        elModel.textContent = c.model;
        elFinish.textContent = c.finish;
        elCode.textContent = c.code + ' / 0' + N;
        elModel.classList.remove('ak3d-swap');
        elFinish.classList.remove('ak3d-swap');
      }, 200);
    }

    function onResize() {
      const w = root.clientWidth;
      const h = Math.max(1, root.clientHeight);
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      renderer.setSize(w, h);
    }
    window.addEventListener('resize', onResize);

    const clock = new THREE.Clock();
    let rafId = null;
    let visible = true;
    const obs = new IntersectionObserver((entries) => {
      visible = entries[0] ? entries[0].isIntersecting : true;
    }, { threshold: 0.05 });
    obs.observe(root);

    function animate() {
      rafId = requestAnimationFrame(animate);
      if (!visible) return;
      const t = clock.getElapsedTime();
      const tourPos = (t / DWELL) % N;
      const idx = Math.floor(tourPos);
      const frac = tourPos - idx;
      updateHud(idx);
      elBar.style.width = (frac * 100).toFixed(1) + '%';

      const ease = frac < 0.72 ? 0 : Math.pow((frac - 0.72) / 0.28, 2) * (3 - 2 * ((frac - 0.72) / 0.28));
      const camAngle = ((idx + ease) / N) * Math.PI * 2;
      const zoomDist = RADIUS + 8.6 - Math.sin(Math.min(frac / 0.72, 1) * Math.PI) * 1.45;
      camera.position.set(
        Math.sin(camAngle + mx * 0.08) * zoomDist,
        0.85 + Math.sin(t * 0.55) * 0.36 - my,
        Math.cos(camAngle + mx * 0.08) * zoomDist
      );
      camera.lookAt(Math.sin(camAngle) * (RADIUS - 2.4), 0.22, Math.cos(camAngle) * (RADIUS - 2.4));

      outerHalo.rotation.z = t * 0.09;
      topHalo.rotation.z = -t * 0.13;
      particles.rotation.y = t * 0.025;
      panels.forEach((p, i) => {
        p.holder.position.y = 0.35 + Math.sin(t * 0.85 + i * 1.1) * 0.12;
        if (i === idx && frac < 0.68) {
          const s = frac / 0.68;
          p.scanBar.position.x = -3.1 + s * 6.2;
          p.scanBar.material.opacity = Math.sin(s * Math.PI) * 0.72;
        } else {
          p.scanBar.material.opacity = 0;
        }
      });
      renderer.render(scene, camera);
    }
    animate();
  }

  if (window.THREE) bootShowroom();
  else window.addEventListener('load', bootShowroom);
})();
</script>
