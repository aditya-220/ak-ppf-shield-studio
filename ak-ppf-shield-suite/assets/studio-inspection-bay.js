(function () {
  var bay = document.getElementById('ak-inspection-bay');
  if (!bay) return;

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var frame = document.getElementById('akb-split-frame');
  var leftLayer = bay.querySelector('.akb-split-left');
  var leftImg = leftLayer ? leftLayer.querySelector('img') : null;
  var rightImg = bay.querySelector('.akb-split-right img');
  var divider = bay.querySelector('.akb-divider');
  var waBtn = document.getElementById('akb-wa-quote');
  var marqueeTrack = document.getElementById('akb-marquee-track');
  var sliderPos = 50; // 0 = full Audi R8, 100 = full Shelby GT500

  function updateWA() {
    if (!waBtn) return;
    var car = sliderPos >= 50 ? 'Ford Mustang Shelby GT500 (Gloss Sky Blue PPF)' : 'Audi R8 V10 (Crimson Red Ceramic Shield)';
    var msg = 'Hi AK PPF Shield Jaipur, I want a quote for ' + car + '.';
    waBtn.setAttribute('href', 'https://wa.me/918905759381?text=' + encodeURIComponent(msg));
  }

  function applySlider(pct) {
    sliderPos = Math.max(4, Math.min(96, pct));
    if (frame) frame.style.setProperty('--pos', sliderPos.toFixed(2) + '%');
    var shift = (sliderPos - 50) * 0.28; // subtle counter-shift parallax
    if (leftImg) leftImg.style.setProperty('--px', (-shift).toFixed(1) + 'px');
    if (rightImg) rightImg.style.setProperty('--px', (shift).toFixed(1) + 'px');
    updateWA();
  }

  if (frame) {
    var dragging = false;
    function setFromClientX(clientX) {
      var rect = frame.getBoundingClientRect();
      if (!rect.width) return;
      applySlider(((clientX - rect.left) / rect.width) * 100);
    }
    frame.addEventListener('pointerdown', function (e) {
      dragging = true;
      frame.setPointerCapture && frame.setPointerCapture(e.pointerId);
      setFromClientX(e.clientX);
    });
    frame.addEventListener('pointermove', function (e) {
      if (!dragging) return;
      setFromClientX(e.clientX);
    });
    window.addEventListener('pointerup', function () { dragging = false; });
    window.addEventListener('pointercancel', function () { dragging = false; });
    applySlider(50);
  }

  // Layer 2: Lazy-initialized Three.js WebGL ambient shader (pauses off-screen)
  var canvas = document.getElementById('akb-webgl-canvas');
  if (canvas && !reducedMotion && typeof window.THREE !== 'undefined') {
    var inView = false;
    var initialized = false;
    var rafId = null;
    var renderer, scene, camera, mat, mouseX = 0.5, mouseY = 0.5;

    function initWebGL() {
      if (initialized) return;
      initialized = true;
      try {
        renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: false, powerPreference: 'low-power' });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(bay.clientWidth, bay.clientHeight, false);
        scene = new THREE.Scene();
        camera = new THREE.Camera();

        mat = new THREE.ShaderMaterial({
          transparent: true,
          uniforms: {
            u_time: { value: 0 },
            u_mouse: { value: new THREE.Vector2(0.5, 0.5) },
            u_mix: { value: 0.5 }
          },
          vertexShader: 'void main(){gl_Position=vec4(position,1.0);}',
          fragmentShader:
            'uniform float u_time; uniform vec2 u_mouse; uniform float u_mix;' +
            'void main(){' +
            ' vec2 uv = gl_FragCoord.xy / vec2(1440.0, 900.0);' +
            ' float wave = sin(uv.x*5.0 + u_time*0.6 + u_mouse.x*2.0)*0.5 + 0.5;' +
            ' float glow = exp(-length((uv - vec2(u_mouse.x, 1.0 - u_mouse.y))*1.6));' +
            ' vec3 blue = vec3(0.145, 0.388, 0.922);' +
            ' vec3 red  = vec3(0.863, 0.149, 0.149);' +
            ' vec3 gold = vec3(0.875, 0.753, 0.490);' +
            ' vec3 col  = mix(red, blue, u_mix);' +
            ' col = mix(col, gold, wave*0.28);' +
            ' float alpha = clamp((glow*0.22 + wave*0.06), 0.0, 0.28);' +
            ' gl_FragColor = vec4(col, alpha);' +
            '}'
        });

        var mesh = new THREE.Mesh(new THREE.PlaneGeometry(2, 2), mat);
        scene.add(mesh);

        bay.addEventListener('pointermove', function (e) {
          var r = bay.getBoundingClientRect();
          mouseX = (e.clientX - r.left) / Math.max(1, r.width);
          mouseY = (e.clientY - r.top) / Math.max(1, r.height);
        }, { passive: true });

        window.addEventListener('resize', function () {
          if (renderer) renderer.setSize(bay.clientWidth, bay.clientHeight, false);
        }, { passive: true });
      } catch (err) {
        canvas.style.display = 'none';
      }
    }

    function tick(t) {
      if (!inView || !renderer || !mat) { rafId = null; return; }
      mat.uniforms.u_time.value = t * 0.001;
      mat.uniforms.u_mouse.value.x += (mouseX - mat.uniforms.u_mouse.value.x) * 0.08;
      mat.uniforms.u_mouse.value.y += (mouseY - mat.uniforms.u_mouse.value.y) * 0.08;
      mat.uniforms.u_mix.value += ((sliderPos / 100) - mat.uniforms.u_mix.value) * 0.1;
      renderer.render(scene, camera);
      rafId = requestAnimationFrame(tick);
    }

    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        inView = entries[0] && entries[0].isIntersecting;
        if (inView) {
          initWebGL();
          if (!rafId) rafId = requestAnimationFrame(tick);
        }
      }, { rootMargin: '120px' });
      io.observe(bay);
    }
  }

  // Layer 1 & 4: GSAP ScrollTrigger kinetic marquee + 3-layer armor bar & 0->200um counter
  var barFill = document.getElementById('akb-armor-bar-fill');
  var counterEl = document.getElementById('akb-micron-counter');

  if (!reducedMotion && typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);

    if (marqueeTrack) {
      gsap.to(marqueeTrack, {
        xPercent: -24,
        ease: 'none',
        scrollTrigger: { trigger: bay, start: 'top bottom', end: 'bottom top', scrub: 0.6 }
      });
    }

    var armorSec = document.getElementById('akb-armor-sec');
    if (armorSec && barFill && counterEl) {
      var obj = { v: 0 };
      gsap.timeline({
        scrollTrigger: { trigger: armorSec, start: 'top 82%', once: true }
      })
      .to(barFill, { width: '100%', duration: 1.15, ease: 'power3.out' }, 0)
      .to(obj, {
        v: 200,
        duration: 1.15,
        ease: 'power3.out',
        onUpdate: function () { counterEl.textContent = Math.round(obj.v) + '\u00b5m'; }
      }, 0);
    }
  } else {
    if (barFill) barFill.style.width = '100%';
    if (counterEl) counterEl.textContent = '200\u00b5m';
  }
})();
