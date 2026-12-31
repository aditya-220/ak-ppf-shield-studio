(function () {
      'use strict';

      /* =======================================================================
         1. WORDPRESS MEDIA LIBRARY ASSET PATHS — SWAP YOUR URLS HERE
         ======================================================================= */
      const STUDIO_ASSETS = {
        gloss: (window.AK_M4_ASSETS && window.AK_M4_ASSETS.gloss) || "",
        satin: (window.AK_M4_ASSETS && window.AK_M4_ASSETS.satin) || "",
        carbon: (window.AK_M4_ASSETS && window.AK_M4_ASSETS.carbon) || "",
        interior: (window.AK_M4_ASSETS && window.AK_M4_ASSETS.interior) || "",
        exhaustAudioUrl: "" // Optional: paste your real BMW M4 / V8 exhaust .mp3 URL here; built-in V8 synth runs automatically when empty
      };

      const FINISH_LABELS = {
        gloss:  'Gloss Clear',
        satin:  'Satin Matte',
        carbon: 'Carbon Black'
      };

      const ZONE_META = {
        full:     { label: 'Full Body',           scale: 1.0,  x: 0,  y: 0 },
        front:    { label: 'Front Bumper & Hood', scale: 1.18, x: 8,  y: -4 },
        interior: { label: 'Interior Guard',      scale: 1.04, x: 0,  y: 0 }
      };

      const FRONT_ACTS = [
        {
          word: 'FRONT',
          subword: 'PRECISION PRE-CUT PPF WRAP',
          kicker: 'Front Armor 01 · Optical Alignment',
          headline: 'Bumper, Hood & Headlight Wrap',
          sub: 'Laser-mapped 8.5 mil TPU seals every high-impact front contour',
          code: '01 / 03'
        },
        {
          word: 'SHIELD',
          subword: '200 KM/H STONE IMPACT DEFLECTION',
          kicker: 'Front Armor 02 · Highway Stone Barrage',
          headline: 'Zero Front-End Rock Chips',
          sub: 'High-velocity gravel bounces cleanly off elastic aliphatic TPU',
          code: '02 / 03'
        },
        {
          word: 'OPTIC',
          subword: 'HEADLIGHT & CARBON SPLITTER SEAL',
          kicker: 'Front Armor 03 · 9H Optical Lock',
          headline: 'Crystal Headlights & Carbon Gloss',
          sub: 'UV yellowing & road-rash permanently locked out',
          code: '03 / 03'
        }
      ];

      const INTERIOR_ACTS = [
        {
          word: 'DISPLAY',
          subword: 'ANTI-GLARE CURVED SCREEN SHIELD',
          kicker: 'Interior Guard 01 · Screen Shield',
          headline: 'Zero Glare · Zero Fingerprints',
          sub: 'Precision matte-optical protector sweeps across the curved iDrive glass',
          code: '01 / 03'
        },
        {
          word: 'TRIM',
          subword: 'CARBON CONSOLE SCRATCH ARMOR',
          kicker: 'Interior Guard 02 · Woven Carbon Film',
          headline: 'Self-Healing Console Protection',
          sub: 'Invisible TPU guards piano-black & woven carbon trim from key/watch swirls',
          code: '02 / 03'
        },
        {
          word: 'LEATHER',
          subword: 'MERINO HYDROPHOBIC & UV SHIELD',
          kicker: 'Interior Guard 03 · Merino Ceramic',
          headline: 'Spill-Proof Matte Leather Care',
          sub: 'Breathable hydrophobic barrier repels coffee, sweat & UV fading',
          code: '03 / 03'
        }
      ];

      const ACTS = [
        {
          word: 'GLOSS',
          subword: 'OPTICAL SELF-HEALING PPF',
          kicker: 'Act 01 · Gloss to Satin Peel',
          headline: 'Seamless 8.5 mil PPF Sweep',
          sub: 'Scroll down — watch Gloss Clear peel smoothly into Stealth Satin Matte',
          code: '01 / 05'
        },
        {
          word: 'HEAL',
          subword: 'KEY SCRATCH VS THERMAL RECOVERY',
          kicker: 'Act 02 · Auto Key Scratch & Thermal Heal',
          headline: 'Permanent Scar vs. Instant Self-Heal',
          sub: 'Unprotected left side scars permanently · AK PPF Shield right side erases itself with heat',
          code: '02 / 05'
        },
        {
          word: 'ARMOR',
          subword: 'HIGHWAY GRAVEL IMPACT SHIELD',
          kicker: 'Act 03 · Auto Highway Gravel Impact',
          headline: 'Zero Rock Chips at 140 km/h',
          sub: 'Left side chips to white primer · Right TPU film absorbs impact cleanly',
          code: '03 / 05'
        },
        {
          word: 'CARBON',
          subword: '9H CERAMIC NANO-MATRIX',
          kicker: 'Act 04 · Carbon Black 9H Ceramic Lock',
          headline: 'Deep Obsidian Wet-Look Gloss',
          sub: 'SiO₂ crystal bond locks out UV oxidation, road grime & swirl marks',
          code: '04 / 05'
        },
        {
          word: 'HYDRO',
          subword: '115° HYDROPHOBIC FOAM WASH',
          kicker: 'Act 05 · Touchless Hydrophobic Sheen',
          headline: 'Water Glides Off Effortlessly',
          sub: 'Configure your finish below or book a paint-depth studio audit',
          code: '05 / 05'
        }
      ];

      /* =======================================================================
         2. STATE & DOM REFERENCES
         ======================================================================= */
      const state = {
        finish: 'gloss',
        zone: 'full',
        act: 0,
        scrollP: 0,
        smoothP: 0,
        manualZoneLock: false,
        autoPlaying: false
      };

      const elTrack        = document.getElementById('cinema-scroll-track');
      const elStageWrap    = document.getElementById('cinema-stage-wrap');
      const elTiltRig      = document.getElementById('cinema-tilt-rig');
      const elCarFrame     = document.getElementById('car-frame');
      const elCameraRig    = document.getElementById('car-camera-rig');
      const elBaseImg      = document.getElementById('peel-base-img');
      const elTopImg       = document.getElementById('peel-top-img');
      const elCarbonImg    = document.getElementById('layer-carbon-img');
      const elInteriorImg  = document.getElementById('layer-interior-img');
      const elMorphImg     = document.getElementById('circle-morph-img');
      const elVfxCanvas    = document.getElementById('scroll-vfx-canvas');
      const elPeelLine     = document.getElementById('peel-curtain-line');
      const elPeelLeft     = document.getElementById('peel-tag-left');
      const elPeelRight    = document.getElementById('peel-tag-right');
      const elZoneSpot     = document.getElementById('zone-spotlight');
      const elGlare        = document.getElementById('cinema-glare');

      const elKineticWord  = document.getElementById('kinetic-word');
      const elKineticSub   = document.getElementById('kinetic-subword');
      const elCapKicker    = document.getElementById('caption-kicker');
      const elCapHeadline  = document.getElementById('caption-headline');
      const elCapSub       = document.getElementById('caption-sub');
      const elProgFill     = document.getElementById('progress-fill');
      const elProgLabel    = document.getElementById('progress-label');

      const elActPill      = document.getElementById('act-status-pill');
      const elStatusPulse  = document.getElementById('status-pulse');
      const elActText      = document.getElementById('act-status-text');
      const elAutoPlayBtn  = document.getElementById('autoplay-btn');
      const elAutoPlayLbl  = document.getElementById('autoplay-label');

      const finishBtns     = Array.from(document.querySelectorAll('[data-finish]'));
      const zoneBtns       = Array.from(document.querySelectorAll('[data-zone]'));
      const actBtns        = Array.from(document.querySelectorAll('[data-act]'));

      const elMagneticWrap = document.getElementById('magnetic-wrap');
      const elBookBtn      = document.getElementById('book-inspection-btn');
      const elModal        = document.getElementById('booking-modal');
      const elModalClose   = document.getElementById('modal-close-btn');
      const elModalFinish  = document.getElementById('modal-finish-val');
      const elModalZone    = document.getElementById('modal-zone-val');
      const elForm         = document.getElementById('inspection-form');
      const elDateInput    = document.getElementById('client-date');
      const elToast        = document.getElementById('booking-toast');
      const elToastText    = document.getElementById('booking-toast-text');

      if (elDateInput) {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        elDateInput.value = tomorrow.toISOString().split('T')[0];
      }

      ['gloss', 'satin', 'carbon', 'interior'].forEach(function (k) {
        if (!STUDIO_ASSETS[k]) return;
        const img = new Image();
        img.decoding = 'async';
        img.src = STUDIO_ASSETS[k]; if (img.decode) img.decode().catch(function(){});
        if (img.decode) img.decode().catch(function () {});
      });


      /* =======================================================================
         2B. DEEP AUTOMOTIVE COLD-START ONLY AUDIO ENGINE
             (Zero bike-like high-pitch scroll revving — pure deep V8 bark + idle)
         ======================================================================= */
      const elSoundBtn   = document.getElementById('v8-sound-btn');
      const elSoundLbl   = document.getElementById('v8-sound-label');
      const elSoundEq    = document.getElementById('v8-eq');
      const eqBars       = elSoundEq ? Array.from(elSoundEq.querySelectorAll('span')) : [];

      const v8Audio = {
        active: false,
        ctx: null,
        master: null,
        osc1: null,
        osc2: null,
        subOsc: null,
        filter: null,
        mp3El: null,
        lastBarkAt: 0,
        enteredHero: false,
        pulseEnv: 0
      };

      function makeDistortionCurve(amount) {
        const n = 44100;
        const curve = new Float32Array(n);
        const deg = Math.PI / 180;
        for (let i = 0; i < n; i++) {
          const x = (i * 2) / n - 1;
          curve[i] = ((3 + amount) * x * 20 * deg) / (Math.PI + amount * Math.abs(x));
        }
        return curve;
      }

      function triggerColdStartBark() {
        if (!v8Audio.active) return;
        const nowMs = performance.now();
        if (nowMs - v8Audio.lastBarkAt < 2600) return;
        v8Audio.lastBarkAt = nowMs;
        v8Audio.pulseEnv = 1.0;

        if (v8Audio.mp3El) {
          v8Audio.mp3El.playbackRate = 1.0;
          if (v8Audio.mp3El.paused) {
            v8Audio.mp3El.currentTime = 0;
            v8Audio.mp3El.play().catch(function () {});
          }
          return;
        }
        if (!v8Audio.ctx || !v8Audio.osc1 || !v8Audio.filter) return;
        const ctx = v8Audio.ctx;
        const now = ctx.currentTime;

        /* Deep chesty cold-start bark strictly in automotive bass register (no bike pitch!) */
        v8Audio.osc1.frequency.cancelScheduledValues(now);
        v8Audio.osc2.frequency.cancelScheduledValues(now);
        v8Audio.subOsc.frequency.cancelScheduledValues(now);
        v8Audio.filter.frequency.cancelScheduledValues(now);

        v8Audio.osc1.frequency.setValueAtTime(30, now);
        v8Audio.osc1.frequency.linearRampToValueAtTime(72, now + 0.34);
        v8Audio.osc1.frequency.exponentialRampToValueAtTime(40, now + 1.25);

        v8Audio.osc2.frequency.setValueAtTime(45, now);
        v8Audio.osc2.frequency.linearRampToValueAtTime(106, now + 0.34);
        v8Audio.osc2.frequency.exponentialRampToValueAtTime(59.5, now + 1.25);

        v8Audio.subOsc.frequency.setValueAtTime(26, now);
        v8Audio.subOsc.frequency.linearRampToValueAtTime(50, now + 0.34);
        v8Audio.subOsc.frequency.exponentialRampToValueAtTime(31, now + 1.25);

        /* Strict lowpass cap: keeps it deep, warm, heavy — NEVER buzzy */
        v8Audio.filter.frequency.setValueAtTime(150, now);
        v8Audio.filter.frequency.exponentialRampToValueAtTime(265, now + 0.36);
        v8Audio.filter.frequency.exponentialRampToValueAtTime(185, now + 1.3);
      }

      function startV8Engine() {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) {
          showToast('Audio not supported in this browser.');
          return;
        }
        if (!v8Audio.ctx) v8Audio.ctx = new AudioCtx();
        if (v8Audio.ctx.state === 'suspended') v8Audio.ctx.resume();

        const ctx = v8Audio.ctx;
        const now = ctx.currentTime;

        /* Optional real recorded BMW M4 cold-start MP3 slot */
        if (STUDIO_ASSETS.exhaustAudioUrl) {
          if (!v8Audio.mp3El) {
            v8Audio.mp3El = new Audio(STUDIO_ASSETS.exhaustAudioUrl);
            v8Audio.mp3El.loop = true;
            v8Audio.mp3El.crossOrigin = 'anonymous';
            v8Audio.mp3El.playbackRate = 1.0;
            v8Audio.mp3El.volume = 0.9;
          }
          v8Audio.mp3El.play().catch(function () {});
          v8Audio.active = true;
          updateSoundButtonUI();
          showToast('Cold-Start Audio Active');
          return;
        }

        const comp = ctx.createDynamicsCompressor();
        comp.threshold.setValueAtTime(-14, now);
        comp.knee.setValueAtTime(18, now);
        comp.ratio.setValueAtTime(4.5, now);

        const master = ctx.createGain();
        master.gain.setValueAtTime(0.001, now);
        master.gain.exponentialRampToValueAtTime(0.62, now + 0.25);

        const shaper = ctx.createWaveShaper();
        shaper.curve = makeDistortionCurve(14);

        /* Hard lowpass cap at ~240Hz — removes all motorcycle-like fizz */
        const filter = ctx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.setValueAtTime(185, now);
        filter.Q.setValueAtTime(1.8, now);

        const bassBoost = ctx.createBiquadFilter();
        bassBoost.type = 'peaking';
        bassBoost.frequency.setValueAtTime(84, now);
        bassBoost.gain.setValueAtTime(10.5, now);
        bassBoost.Q.setValueAtTime(1.1, now);

        const osc1 = ctx.createOscillator();
        const osc2 = ctx.createOscillator();
        const subOsc = ctx.createOscillator();

        osc1.type = 'sawtooth';
        osc2.type = 'triangle';
        subOsc.type = 'sine';

        osc1.frequency.setValueAtTime(40, now);
        osc2.frequency.setValueAtTime(59.5, now);
        subOsc.frequency.setValueAtTime(31, now);

        const g1 = ctx.createGain(); g1.gain.value = 0.30;
        const g2 = ctx.createGain(); g2.gain.value = 0.28;
        const gSub = ctx.createGain(); gSub.gain.value = 0.56;

        osc1.connect(g1); g1.connect(shaper);
        osc2.connect(g2); g2.connect(shaper);
        subOsc.connect(gSub); gSub.connect(bassBoost);

        shaper.connect(filter);
        filter.connect(bassBoost);
        bassBoost.connect(master);
        master.connect(comp);
        comp.connect(ctx.destination);

        osc1.start(now);
        osc2.start(now);
        subOsc.start(now);

        v8Audio.master = master;
        v8Audio.osc1 = osc1;
        v8Audio.osc2 = osc2;
        v8Audio.subOsc = subOsc;
        v8Audio.filter = filter;
        v8Audio.active = true;
        v8Audio.lastBarkAt = 0;

        triggerColdStartBark();
        updateSoundButtonUI();
        showToast('Cold-Start Rumble Active');
      }

      function stopV8Engine() {
        v8Audio.active = false;
        if (v8Audio.mp3El) v8Audio.mp3El.pause();
        if (v8Audio.ctx && v8Audio.master) {
          const now = v8Audio.ctx.currentTime;
          try {
            v8Audio.master.gain.cancelScheduledValues(now);
            v8Audio.master.gain.setValueAtTime(Math.max(0.001, v8Audio.master.gain.value), now);
            v8Audio.master.gain.exponentialRampToValueAtTime(0.0001, now + 0.18);
          } catch (e) {}
          const nodes = [v8Audio.osc1, v8Audio.osc2, v8Audio.subOsc];
          setTimeout(function () {
            nodes.forEach(function (n) {
              if (n) { try { n.stop(); n.disconnect(); } catch (e) {} }
            });
          }, 210);
        }
        v8Audio.osc1 = v8Audio.osc2 = v8Audio.subOsc = null;
        eqBars.forEach(function (b) { b.style.height = '4px'; });
        updateSoundButtonUI();
      }

            const elNavSoundBtn = document.getElementById('ak-nav-audio-toggle');
      let userMutedV8 = false;

      function updateSoundButtonUI() {
        if (elSoundBtn && elSoundLbl) {
          elSoundBtn.classList.toggle('is-active', v8Audio.active);
          elSoundBtn.setAttribute('aria-pressed', String(v8Audio.active));
          elSoundLbl.textContent = v8Audio.active ? 'V8 Active · Mute' : 'Start Engine · V8';
        }
        if (elNavSoundBtn) {
          elNavSoundBtn.classList.toggle('is-active', v8Audio.active);
          elNavSoundBtn.classList.toggle('is-muted', !v8Audio.active && userMutedV8);
          elNavSoundBtn.setAttribute('aria-pressed', String(v8Audio.active));
        }
      }

      if (elNavSoundBtn) {
        elNavSoundBtn.addEventListener('click', function () {
          if (v8Audio.active) {
            userMutedV8 = true;
            stopV8Engine();
          } else {
            userMutedV8 = false;
            startV8Engine();
          }
        });
      }

      const elCinemaRoot = document.getElementById('ak-m4-cinema');
      function syncIdleState() {
        if (!elCinemaRoot) return;
        elCinemaRoot.classList.toggle('is-idle', window.scrollY < 140);
      }
      window.addEventListener('scroll', syncIdleState, { passive: true });
      syncIdleState();

      function tryAutoStartV8() {
        if (userMutedV8 || v8Audio.active) return;
        try {
          startV8Engine();
          if (v8Audio.ctx && v8Audio.ctx.state === 'suspended') {
            v8Audio.active = false;
            updateSoundButtonUI();
          }
        } catch (e) {}
      }
      function armV8FirstGesture() {
        var events = ['pointerdown', 'touchstart', 'keydown'];
        function onFirst(ev) {
          events.forEach(function (nm) { document.removeEventListener(nm, onFirst, true); });
          if (ev && ev.target && ev.target.closest && ev.target.closest('#ak-nav-audio-toggle')) return;
          if (!userMutedV8 && !v8Audio.active) {
            startV8Engine();
          }
        }
        events.forEach(function (nm) { document.addEventListener(nm, onFirst, { capture: true, passive: true }); });
      }
      setTimeout(tryAutoStartV8, 350);
      armV8FirstGesture();

      function pulseV8Rev() {
        /* Intentional: keeps pure deep cold-start rumble — NO high-pitch rev! */
        if (v8Audio.active) triggerColdStartBark();
      }

      function updateV8AudioFromScroll(vel) {
        if (!v8Audio.active) return;
        /* Only subtle deep cold-start bark when user starts scrolling fast through hero */
        if (vel > 0.018 && state.smoothP > 0.02 && state.smoothP < 0.96) {
          triggerColdStartBark();
        }
        v8Audio.pulseEnv *= 0.94;
        if (eqBars.length) {
          const t = performance.now() * 0.008;
          eqBars.forEach(function (bar, i) {
            const h = 3 + (0.28 + v8Audio.pulseEnv * 0.65) * (4 + Math.abs(Math.sin(t + i * 1.3)) * 5);
            bar.style.height = Math.min(11, Math.max(3, h)).toFixed(1) + 'px';
          });
        }
      }

      if (elSoundBtn) {
        elSoundBtn.addEventListener('click', function () {
          if (v8Audio.active) stopV8Engine();
          else startV8Engine();
        });
      }

      /* =======================================================================
         3. PURE SCROLL-DRIVEN 60FPS VFX CANVAS ENGINE
            Everything renders smoothly from `state.smoothP` (0..1) — zero mouse drag needed!
         ======================================================================= */
      const vfxCtx = elVfxCanvas ? elVfxCanvas.getContext('2d') : null;

      /* Deterministic highway gravel impact coordinates (normalized 0..1 on BMW M4 hood/fender/door) */
      const GRAVEL_HITS_LEFT = [
        { x: 0.25, y: 0.56, t: 0.08, r: 3.1 },
        { x: 0.31, y: 0.51, t: 0.22, r: 2.6 },
        { x: 0.38, y: 0.54, t: 0.38, r: 3.4 },
        { x: 0.29, y: 0.62, t: 0.54, r: 2.8 },
        { x: 0.43, y: 0.49, t: 0.70, r: 3.0 }
      ];
      const GRAVEL_HITS_RIGHT = [
        { x: 0.56, y: 0.50, t: 0.14, r: 3.0 },
        { x: 0.63, y: 0.55, t: 0.30, r: 2.8 },
        { x: 0.70, y: 0.52, t: 0.46, r: 3.2 },
        { x: 0.60, y: 0.60, t: 0.62, r: 2.6 },
        { x: 0.75, y: 0.54, t: 0.76, r: 3.0 }
      ];

      /* Deterministic hydrophobic water droplets for Act 5 */
      const HYDRO_DROPS = Array.from({ length: 34 }, function (_, i) {
        return {
          x: 0.18 + ((i * 37) % 66) / 100,
          y: 0.32 + ((i * 23) % 34) / 100,
          r: 1.8 + (i % 4) * 0.9,
          speed: 0.18 + (i % 5) * 0.05
        };
      });

      function resizeVfxCanvas() {
        if (!elVfxCanvas || !elCameraRig) return;
        const rect = elCameraRig.getBoundingClientRect();
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        elVfxCanvas.width = Math.max(1, Math.floor(rect.width * dpr));
        elVfxCanvas.height = Math.max(1, Math.floor(rect.height * dpr));
        if (vfxCtx) vfxCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }
      resizeVfxCanvas();
      window.addEventListener('resize', resizeVfxCanvas);

      function clamp01(v) {
        return Math.max(0, Math.min(1, v));
      }

      /* Draw a smooth curved scratch arc from progress 0..1 */
      function drawCurvedScratch(ctx, x0, y0, cx, cy, x1, y1, progress, strokeColor, lineWidth) {
        if (progress <= 0.005) return;
        const steps = 36;
        const maxStep = Math.floor(steps * clamp01(progress));
        ctx.beginPath();
        for (let i = 0; i <= maxStep; i++) {
          const t = i / steps;
          const inv = 1 - t;
          const px = inv * inv * x0 + 2 * inv * t * cx + t * t * x1;
          const py = inv * inv * y0 + 2 * inv * t * cy + t * t * y1;
          if (i === 0) ctx.moveTo(px, py);
          else ctx.lineTo(px, py);
        }
        ctx.strokeStyle = strokeColor;
        ctx.lineWidth = lineWidth;
        ctx.lineCap = 'round';
        ctx.stroke();
      }

      function renderAutoScrollVfx(p) {
        if (!vfxCtx || !elCameraRig) return;
        const w = elCameraRig.clientWidth;
        const h = elCameraRig.clientHeight;
        vfxCtx.clearRect(0, 0, w, h);

        /* -------------------------------------------------------------------
           PHASE A (p: 0.16 -> 0.44): FULL BODY — KEY SCRATCH, THERMAL HEAL & GRAVEL
           ------------------------------------------------------------------- */
        if (p >= 0.16 && p <= 0.46) {
          const fadeOut = p > 0.42 ? clamp01(1 - (p - 0.42) / 0.04) : 1;
          const scratchDraw = clamp01((p - 0.17) / 0.07);
          const healProgress = clamp01((p - 0.25) / 0.08);

          /* Left (Unprotected): Permanent key scratch */
          if (scratchDraw > 0) {
            vfxCtx.save();
            vfxCtx.globalAlpha = fadeOut;
            drawCurvedScratch(vfxCtx, w * 0.24, h * 0.56, w * 0.36, h * 0.47, w * 0.48, h * 0.52, scratchDraw, 'rgba(0,0,0,0.78)', 4.2);
            drawCurvedScratch(vfxCtx, w * 0.24, h * 0.558, w * 0.36, h * 0.468, w * 0.48, h * 0.518, scratchDraw, 'rgba(242,245,250,0.94)', 2.1);
            vfxCtx.restore();
          }

          /* Right (AK PPF Shield): Self-heals cleanly with warm thermal glow */
          const rightVis = clamp01(1 - healProgress);
          if (scratchDraw > 0 && rightVis > 0.01) {
            vfxCtx.save();
            vfxCtx.globalAlpha = rightVis * fadeOut;
            drawCurvedScratch(vfxCtx, w * 0.52, h * 0.51, w * 0.64, h * 0.45, w * 0.76, h * 0.53, scratchDraw, 'rgba(255,255,255,0.75)', 1.9);
            vfxCtx.restore();
          }

          if (healProgress > 0 && healProgress < 1) {
            const hx = w * (0.52 + healProgress * 0.26);
            const hy = h * 0.49;
            const hi = Math.sin(healProgress * Math.PI);
            const g = vfxCtx.createRadialGradient(hx, hy, 6, hx, hy, w * 0.14);
            g.addColorStop(0, 'rgba(255,190,96,' + (0.45 * hi).toFixed(3) + ')');
            g.addColorStop(0.5, 'rgba(255,148,56,' + (0.16 * hi).toFixed(3) + ')');
            g.addColorStop(1, 'rgba(255,148,56,0)');
            vfxCtx.fillStyle = g;
            vfxCtx.beginPath();
            vfxCtx.arc(hx, hy, w * 0.14, 0, Math.PI * 2);
            vfxCtx.fill();
          }

          /* Highway Gravel Hits (p: 0.33 -> 0.45) */
          if (p >= 0.33) {
            const gLocal = clamp01((p - 0.33) / 0.11);
            vfxCtx.save();
            vfxCtx.globalAlpha = fadeOut;
            GRAVEL_HITS_LEFT.forEach(function (hit) {
              if (gLocal < hit.t) return;
              const age = clamp01((gLocal - hit.t) / 0.22);
              const x = hit.x * w, y = hit.y * h;
              vfxCtx.beginPath();
              vfxCtx.ellipse(x, y, hit.r * 1.3, hit.r * 0.85, 0.4, 0, Math.PI * 2);
              vfxCtx.fillStyle = 'rgba(235,239,246,0.95)';
              vfxCtx.fill();
              vfxCtx.strokeStyle = 'rgba(8,10,14,0.9)';
              vfxCtx.lineWidth = 1.3;
              vfxCtx.stroke();
              if (age < 1) {
                vfxCtx.beginPath();
                vfxCtx.arc(x, y, 4 + age * 20, 0, Math.PI * 2);
                vfxCtx.strokeStyle = 'rgba(248,113,113,' + (1 - age).toFixed(3) + ')';
                vfxCtx.lineWidth = 1.6;
                vfxCtx.stroke();
              }
            });
            GRAVEL_HITS_RIGHT.forEach(function (hit) {
              if (gLocal < hit.t) return;
              const age = clamp01((gLocal - hit.t) / 0.25);
              if (age >= 1) return;
              const x = hit.x * w, y = hit.y * h;
              vfxCtx.beginPath();
              vfxCtx.arc(x, y, 5 + age * 34, 0, Math.PI * 2);
              vfxCtx.strokeStyle = 'rgba(134,239,172,' + ((1 - age) * 0.9).toFixed(3) + ')';
              vfxCtx.lineWidth = 2;
              vfxCtx.stroke();
            });
            vfxCtx.restore();
          }
          return;
        }

        /* -------------------------------------------------------------------
           PHASE B (p: 0.50 -> 0.59): CARBON HYDROPHOBIC BEAD GLIDE
           ------------------------------------------------------------------- */
        if (p >= 0.50 && p < 0.60) {
          const local = clamp01((p - 0.50) / 0.09);
          const alpha = Math.sin(local * Math.PI);
          vfxCtx.save();
          HYDRO_DROPS.forEach(function (d) {
            const dx = (d.x + local * 0.03) * w;
            const dy = (d.y + local * d.speed) * h;
            if (dy > h * 0.78) return;
            const g = vfxCtx.createRadialGradient(dx - 1, dy - 1, 0.3, dx, dy, d.r * 1.5);
            g.addColorStop(0, 'rgba(255,255,255,' + (0.85 * alpha).toFixed(3) + ')');
            g.addColorStop(0.55, 'rgba(195,218,245,' + (0.35 * alpha).toFixed(3) + ')');
            g.addColorStop(1, 'rgba(195,218,245,0)');
            vfxCtx.fillStyle = g;
            vfxCtx.beginPath();
            vfxCtx.arc(dx, dy, d.r * 1.5, 0, Math.PI * 2);
            vfxCtx.fill();
          });
          vfxCtx.restore();
          return;
        }

        /* -------------------------------------------------------------------
           PHASE C (p: 0.60 -> 0.79): AUTOMATIC FRONT BUMPER & HOOD ARMOR FILM
           ------------------------------------------------------------------- */
        if (p >= 0.60 && p < 0.80) {
          const fp = clamp01((p - 0.60) / 0.19);

          /* C1: Laser PPF Alignment Scan (fp: 0 -> 0.38) */
          if (fp < 0.40) {
            const local = clamp01(fp / 0.38);
            const scanX = w * (0.12 + local * 0.44);
            vfxCtx.save();
            const scanGrad = vfxCtx.createLinearGradient(scanX - 50, 0, scanX + 20, 0);
            scanGrad.addColorStop(0, 'rgba(220,236,255,0)');
            scanGrad.addColorStop(0.85, 'rgba(220,236,255,0.28)');
            scanGrad.addColorStop(1, 'rgba(255,255,255,0.88)');
            vfxCtx.fillStyle = scanGrad;
            vfxCtx.fillRect(scanX - 50, h * 0.34, 70, h * 0.44);
            vfxCtx.strokeStyle = 'rgba(215,230,252,' + (0.48 * Math.sin(local * Math.PI)).toFixed(3) + ')';
            vfxCtx.lineWidth = 1.2;
            vfxCtx.setLineDash([5, 5]);
            vfxCtx.strokeRect(w * 0.14, h * 0.40, w * 0.38 * local, h * 0.34);
            vfxCtx.restore();
          }

          /* C2: 200 km/h Front Stone Barrage Deflection (fp: 0.36 -> 0.76) */
          if (fp >= 0.36 && fp <= 0.78) {
            const local = clamp01((fp - 0.36) / 0.40);
            const frontHits = [
              { x: 0.20, y: 0.62, t: 0.06 },
              { x: 0.28, y: 0.56, t: 0.18 },
              { x: 0.36, y: 0.52, t: 0.32 },
              { x: 0.24, y: 0.68, t: 0.46 },
              { x: 0.42, y: 0.54, t: 0.60 },
              { x: 0.33, y: 0.64, t: 0.74 }
            ];
            vfxCtx.save();
            frontHits.forEach(function (hit) {
              if (local < hit.t) return;
              const age = clamp01((local - hit.t) / 0.24);
              if (age >= 1) return;
              const x = hit.x * w, y = hit.y * h;
              vfxCtx.beginPath();
              vfxCtx.arc(x, y, 5 + age * 36, 0, Math.PI * 2);
              vfxCtx.strokeStyle = 'rgba(134,239,172,' + ((1 - age) * 0.92).toFixed(3) + ')';
              vfxCtx.lineWidth = 2.1;
              vfxCtx.stroke();
              vfxCtx.beginPath();
              vfxCtx.arc(x + age * 26, y - age * 18, 2.2 * (1 - age), 0, Math.PI * 2);
              vfxCtx.fillStyle = 'rgba(255,255,255,' + (1 - age).toFixed(3) + ')';
              vfxCtx.fill();
            });
            vfxCtx.restore();
          }

          /* C3: Headlight & Carbon Splitter Optical Gloss Sweep (fp: 0.72 -> 1.0) */
          if (fp >= 0.72) {
            const local = clamp01((fp - 0.72) / 0.28);
            const sx = w * (0.10 + local * 0.48);
            const sheen = vfxCtx.createLinearGradient(sx - 60, h * 0.42, sx + 60, h * 0.72);
            sheen.addColorStop(0, 'rgba(255,255,255,0)');
            sheen.addColorStop(0.5, 'rgba(255,255,255,' + (0.36 * Math.sin(local * Math.PI)).toFixed(3) + ')');
            sheen.addColorStop(1, 'rgba(255,255,255,0)');
            vfxCtx.fillStyle = sheen;
            vfxCtx.fillRect(w * 0.10, h * 0.42, w * 0.48, h * 0.36);
          }
          return;
        }

        /* -------------------------------------------------------------------
           PHASE D (p: 0.80 -> 1.0): AUTOMATIC INTERIOR GUARD COCKPIT FILM
           ------------------------------------------------------------------- */
        if (p >= 0.80) {
          const ip = clamp01((p - 0.80) / 0.20);

          /* D1: Curved iDrive Anti-Glare Screen Shield Sweep (ip: 0 -> 0.38) */
          if (ip < 0.40) {
            const local = clamp01(ip / 0.38);
            const sx = w * (0.43 + local * 0.30);
            const sy = h * 0.42;
            const beam = vfxCtx.createLinearGradient(sx - 45, sy - 90, sx + 45, sy + 90);
            beam.addColorStop(0, 'rgba(255,255,255,0)');
            beam.addColorStop(0.5, 'rgba(220,236,255,0.48)');
            beam.addColorStop(1, 'rgba(255,255,255,0)');
            vfxCtx.save();
            vfxCtx.fillStyle = beam;
            vfxCtx.fillRect(w * 0.44, h * 0.32, w * 0.28, h * 0.19);
            vfxCtx.beginPath();
            vfxCtx.moveTo(sx, h * 0.31);
            vfxCtx.lineTo(sx - 10, h * 0.51);
            vfxCtx.strokeStyle = 'rgba(255,255,255,0.88)';
            vfxCtx.lineWidth = 2;
            vfxCtx.stroke();
            vfxCtx.strokeStyle = 'rgba(134,239,172,' + (0.55 * Math.sin(local * Math.PI)).toFixed(3) + ')';
            vfxCtx.lineWidth = 1.5;
            vfxCtx.strokeRect(w * 0.46, h * 0.34, w * 0.24 * local, h * 0.14);
            vfxCtx.restore();
          }

          /* D2: Woven Carbon Center Console Self-Heal Shimmer (ip: 0.38 -> 0.72) */
          if (ip >= 0.36 && ip <= 0.74) {
            const local = clamp01((ip - 0.36) / 0.36);
            const drawP = clamp01(local / 0.45);
            const healP = clamp01((local - 0.45) / 0.50);
            const vis = clamp01(1 - healP);
            if (vis > 0.01) {
              drawCurvedScratch(vfxCtx, w * 0.44, h * 0.68, w * 0.52, h * 0.62, w * 0.60, h * 0.69, drawP, 'rgba(255,255,255,' + (0.8 * vis).toFixed(3) + ')', 1.8);
            }
            if (healP > 0 && healP < 1) {
              const hx = w * (0.44 + healP * 0.18), hy = h * 0.66;
              const hi = Math.sin(healP * Math.PI);
              const g = vfxCtx.createRadialGradient(hx, hy, 4, hx, hy, w * 0.11);
              g.addColorStop(0, 'rgba(255,196,110,' + (0.44 * hi).toFixed(3) + ')');
              g.addColorStop(1, 'rgba(255,196,110,0)');
              vfxCtx.fillStyle = g;
              vfxCtx.beginPath();
              vfxCtx.arc(hx, hy, w * 0.11, 0, Math.PI * 2);
              vfxCtx.fill();
            }
          }

          /* D3: Merino Leather Bucket Seat Hydrophobic Beading (ip: 0.70 -> 1.0) */
          if (ip >= 0.70) {
            const local = clamp01((ip - 0.70) / 0.30);
            const alpha = Math.sin(clamp01(local * 1.4) * Math.PI * 0.5);
            const seatDrops = [
              { x: 0.14, y: 0.44, r: 2.6, s: 0.20 },
              { x: 0.18, y: 0.52, r: 3.1, s: 0.18 },
              { x: 0.22, y: 0.60, r: 2.4, s: 0.22 },
              { x: 0.16, y: 0.66, r: 2.9, s: 0.17 },
              { x: 0.25, y: 0.72, r: 2.5, s: 0.19 },
              { x: 0.20, y: 0.48, r: 2.2, s: 0.24 }
            ];
            vfxCtx.save();
            seatDrops.forEach(function (d) {
              const dx = (d.x + local * 0.025) * w;
              const dy = (d.y + local * d.s) * h;
              const g = vfxCtx.createRadialGradient(dx - 1, dy - 1, 0.4, dx, dy, d.r * 1.7);
              g.addColorStop(0, 'rgba(255,255,255,' + (0.92 * alpha).toFixed(3) + ')');
              g.addColorStop(0.55, 'rgba(180,220,255,' + (0.42 * alpha).toFixed(3) + ')');
              g.addColorStop(1, 'rgba(180,220,255,0)');
              vfxCtx.fillStyle = g;
              vfxCtx.beginPath();
              vfxCtx.arc(dx, dy, d.r * 1.7, 0, Math.PI * 2);
              vfxCtx.fill();
            });
            vfxCtx.restore();
          }
        }
      }

      /* =======================================================================
         4. CONTINUOUS UNIFIED SCROLL CHOREOGRAPHY (FULL BODY -> FRONT -> INTERIOR)
         ======================================================================= */
      function setPeelPosition(percent, showLine) {
        const clamped = Math.max(0, Math.min(100, percent));
        elTopImg.style.clipPath = 'inset(0 0 0 ' + clamped.toFixed(2) + '%)';
        elPeelLine.style.left = clamped.toFixed(2) + '%';
        const visible = showLine && clamped > 2 && clamped < 98;
        elPeelLine.style.opacity = visible ? '1' : '0';
      }

      function setChapterPill(idx) {
        actBtns.forEach(function (btn, i) {
          btn.classList.toggle('is-active', i === idx);
        });
      }

      function syncDockButtons() {
        finishBtns.forEach(function (btn) {
          const active = btn.dataset.finish === state.finish;
          btn.classList.toggle('is-active', active);
          btn.setAttribute('aria-pressed', String(active));
        });
        zoneBtns.forEach(function (btn) {
          const active = btn.dataset.zone === state.zone;
          btn.classList.toggle('is-active', active);
          btn.setAttribute('aria-pressed', String(active));
        });
        elZoneSpot.className = 'zone-spotlight' + (state.zone === 'front' ? ' mode-front' : '');
      }

      function setStatusPill(visible, text, isWarm) {
        elActPill.classList.toggle('is-visible', visible);
        if (text) elActText.textContent = text;
        elStatusPulse.classList.toggle('is-warm', Boolean(isWarm));
      }

      function setCopy(word, subword, kicker, headline, sub, code) {
        elKineticWord.textContent = word;
        elKineticSub.textContent = subword;
        elCapKicker.textContent = kicker;
        elCapHeadline.textContent = headline;
        elCapSub.textContent = sub;
        elProgLabel.textContent = code;
      }

      let lastZoneInScroll = 'full';
      let lastActKey = '';

      function applyActState(key, actIdx, word, subword, kicker, headline, sub, code, pillVis, pillTxt, pillWarm, leftLbl, rightLbl, leftDanger, rightSafe) {
        if (lastActKey === key) return;
        lastActKey = key;
        setCopy(word, subword, kicker, headline, sub, code);
        setChapterPill(actIdx);
        setStatusPill(pillVis, pillTxt, pillWarm);
        if (leftLbl !== null) {
          elPeelLeft.textContent = leftLbl;
          elPeelRight.textContent = rightLbl;
          elPeelLeft.classList.toggle('is-danger', !!leftDanger);
          elPeelRight.classList.toggle('is-safe', !!rightSafe);
        }
        syncDockButtons();
      }

      function updateCinemaFromScroll(p) {
        if (elProgFill) elProgFill.style.width = (p * 100).toFixed(1) + '%';

        const driftX = (p - 0.5) * -90;
        elKineticWord.style.transform = 'translate3d(' + driftX.toFixed(1) + 'px, 0, 0)';

        let camScale = 1.0, camX = 0, camY = 0;

        if (p < 0.16) {
          /* 01: FULL BODY — Gloss Clear -> Satin Matte Peel */
          const l = p / 0.16;
          state.zone = 'full';
          state.finish = l > 0.6 ? 'satin' : 'gloss';
          camScale = 1.0 + l * 0.06;
          elBaseImg.style.opacity = '1';
          elTopImg.style.opacity = '1';
          elCarbonImg.style.opacity = '0';
          elInteriorImg.style.opacity = '0';
          setPeelPosition(100 - l * 50, true);
          applyActState('act1-' + state.finish, 0, 'GLOSS', 'FULL BODY · 8.5 MIL PPF', '01 · Full Body Peel', 'Gloss Clear to Satin Matte', 'Just keep scrolling — all 3 zones animate automatically', '01 / 05', false, '', false, 'Gloss Clear', 'Satin Matte', false, false);
        } else if (p < 0.45) {
          /* 02: FULL BODY — Key Scratch, Thermal Self-Heal & Gravel Impact */
          const l = (p - 0.16) / 0.29;
          state.zone = 'full';
          state.finish = 'satin';
          camScale = 1.06 + Math.sin(l * Math.PI) * 0.08;
          camY = -Math.sin(l * Math.PI) * 2.5;
          elBaseImg.style.opacity = '1';
          elTopImg.style.opacity = '1';
          elCarbonImg.style.opacity = '0';
          elInteriorImg.style.opacity = '0';
          setPeelPosition(50, true);
          if (p < 0.25) {
            applyActState('act2-a', 1, 'HEAL', 'THERMAL SELF-HEALING TPU', '02 · Key Scratch & Heal', 'Permanent Scar vs. Self-Heal', 'Left side gouges permanently · Right side erases itself with heat', '02 / 05', true, 'Key Scratch Test — Left Scars · Right Protected', true, 'Unprotected Paint', 'AK PPF Shield', true, true);
          } else if (p < 0.33) {
            applyActState('act2-b', 1, 'HEAL', 'THERMAL SELF-HEALING TPU', '02 · Key Scratch & Heal', 'Thermal Self-Healing Complete', 'Heat-activated elastomeric top-coat restores factory gloss', '02 / 05', true, 'Thermal Self-Healing Active — 100% Mirror Restored', false, 'Unprotected Paint', 'AK PPF Shield', true, true);
          } else {
            applyActState('act2-c', 1, 'ARMOR', 'HIGHWAY GRAVEL IMPACT SHIELD', '02 · Gravel Impact Test', 'Zero Rock Chips on PPF', 'Elastic TPU absorbs high-speed stone strikes cleanly', '02 / 05', true, '140 km/h Highway Gravel — 0 Chips on PPF Side', false, 'Unprotected Paint', 'AK PPF Shield', true, true);
          }
        } else if (p < 0.60) {
          /* 03: FULL BODY — Carbon Black 9H Ceramic Wipe + Hydrophobic Sheen */
          const l = (p - 0.45) / 0.15;
          state.zone = 'full';
          state.finish = l > 0.4 ? 'carbon' : 'satin';
          camScale = 1.06 - l * 0.03;
          const wipePct = clamp01(1 - l * 1.45) * 100;
          elBaseImg.style.opacity = '0';
          elTopImg.style.opacity = '1';
          elTopImg.style.clipPath = 'inset(0 0 0 0)';
          elCarbonImg.style.opacity = '1';
          elCarbonImg.style.clipPath = 'inset(0 0 0 ' + wipePct.toFixed(2) + '%)';
          elInteriorImg.style.opacity = '0';
          elPeelLine.style.left = wipePct.toFixed(2) + '%';
          elPeelLine.style.opacity = (l < 0.68 && wipePct > 2 && wipePct < 98) ? '1' : '0';
          applyActState('act3-' + state.finish + '-' + (l >= 0.5 ? '1' : '0'), 2, 'CARBON', '9H CERAMIC & HYDROPHOBIC SHEEN', '03 · Carbon Black 9H', 'Deep Obsidian Mirror Lock', 'SiO₂ ceramic bond with 115° touchless water beading', '03 / 05', l >= 0.5, '9H Ceramic + 115° Hydrophobic Barrier Active', false, 'Satin Matte', 'Carbon Black 9H', false, false);
        } else if (p < 0.80) {
          /* 04: FRONT BUMPER & HOOD — AUTOMATICALLY TAKES OVER ON SCROLL! */
          const fp = (p - 0.60) / 0.20;
          state.zone = 'front';
          state.finish = 'carbon';
          elBaseImg.style.opacity = '0';
          elTopImg.style.opacity = '0';
          elCarbonImg.style.opacity = '1';
          elCarbonImg.style.clipPath = 'inset(0 0 0 0)';
          elInteriorImg.style.opacity = '0';
          elPeelLine.style.opacity = '0';

          if (fp < 0.38) {
            const l = fp / 0.38;
            camScale = 1.16 + l * 0.10;
            camX = 7 + l * 6;
            camY = -3 - l * 3;
            applyActState('act4-a', 3, 'FRONT', 'FRONT BUMPER & HOOD ARMOR', '04 · Front Bumper & Hood', 'Laser-Mapped Front Nose Wrap', 'High-impact bumper, hood & headlights sealed seamlessly', '04 / 05', true, 'Front Bumper & Hood — Laser PPF Alignment Scan', false, null, null, false, false);
          } else if (fp < 0.74) {
            const l = (fp - 0.38) / 0.36;
            camScale = 1.26 + Math.sin(l * Math.PI) * 0.04;
            camX = 13 - l * 3;
            camY = -6 + Math.sin(l * Math.PI) * 2;
            applyActState('act4-b', 3, 'SHIELD', '200 KM/H STONE DEFLECTION', '04 · Front Bumper & Hood', 'Zero Front-End Rock Chips', 'High-velocity gravel bounces cleanly off elastic TPU', '04 / 05', true, '200 km/h Front Stone Barrage — 100% Deflected', true, null, null, false, false);
          } else {
            const l = (fp - 0.74) / 0.26;
            camScale = 1.24 - l * 0.08;
            camX = 10 - l * 3;
            camY = -5 + l * 2;
            applyActState('act4-c', 3, 'OPTIC', 'HEADLIGHT & SPLITTER SEAL', '04 · Front Bumper & Hood', 'Crystal Headlights & Carbon Gloss', 'UV yellowing & road rash permanently locked out', '04 / 05', true, 'Headlights & Carbon Splitter 9H Optical Seal', false, null, null, false, false);
          }
        } else {
          /* 05: INTERIOR GUARD — AUTOMATICALLY CIRCLE-MORPHS INTO COCKPIT ON SCROLL! */
          const ip = (p - 0.80) / 0.20;
          state.zone = 'interior';
          elPeelLine.style.opacity = '0';
          elCarbonImg.style.opacity = '1';
          elCarbonImg.style.clipPath = 'inset(0 0 0 0)';
          elInteriorImg.style.opacity = '1';
          const irRad = Math.min(150, ip * 420);
          elInteriorImg.style.clipPath = 'circle(' + irRad.toFixed(1) + '% at 50% 54%)';

          if (ip < 0.38) {
            const l = ip / 0.38;
            camScale = 1.04 + l * 0.16;
            camX = -l * 8;
            camY = l * 5;
            applyActState('act5-a', 4, 'DISPLAY', 'CURVED IDRIVE SCREEN SHIELD', '05 · Interior Guard', 'Zero Glare · Zero Fingerprints', 'Matte optical protector sweeps across the curved display', '05 / 05', true, 'Interior Guard — Anti-Glare Curved Display Shield', false, null, null, false, false);
          } else if (ip < 0.72) {
            const l = (ip - 0.38) / 0.34;
            camScale = 1.20 - Math.abs(l - 0.5) * 0.05;
            camX = -8 + l * 6;
            camY = 5 - l * 14;
            applyActState('act5-b', 4, 'TRIM', 'CARBON CONSOLE SCRATCH ARMOR', '05 · Interior Guard', 'Self-Healing Console Film', 'Invisible TPU shields woven carbon & piano-black trim', '05 / 05', true, 'Interior Guard — Carbon Console Self-Healing Active', true, null, null, false, false);
          } else {
            const l = (ip - 0.72) / 0.28;
            camScale = 1.16 - l * 0.08;
            camX = -2 + l * 12;
            camY = -9 + l * 8;
            applyActState('act5-c', 4, 'LEATHER', 'MERINO HYDROPHOBIC & UV SHIELD', '05 · Interior Guard', 'Spill-Proof Matte Leather Care', 'Breathable barrier repels coffee, sweat & UV fading', '05 / 05', true, 'Interior Guard — Merino Leather Hydrophobic Shield', false, null, null, false, false);
          }
        }

        lastZoneInScroll = state.zone;

        elCameraRig.style.transform =
          'translate3d(' + camX.toFixed(2) + '%, ' + camY.toFixed(2) + '%, 0) scale(' + camScale.toFixed(4) + ')';
      }

      /* Butter-smooth 60fps lerp loop */
      let lastFrameTime = performance.now();
      let lastRenderedP = -1;
      function animationLoop(now) {
        const dt = Math.min((now - lastFrameTime) * 0.001, 0.05);
        lastFrameTime = now;
        const k = 1 - Math.exp(-dt * 6.8);
        const delta = Math.abs(state.scrollP - state.smoothP);
        state.smoothP += (state.scrollP - state.smoothP) * k;
        if (Math.abs(state.smoothP - lastRenderedP) > 0.00012 || lastRenderedP < 0) {
          lastRenderedP = state.smoothP;
          updateCinemaFromScroll(state.smoothP);
          renderAutoScrollVfx(state.smoothP);
        }
        updateV8AudioFromScroll(delta);
        requestAnimationFrame(animationLoop);
      }
      requestAnimationFrame(animationLoop);

      function initScrollTriggerTrack() {
        if (!window.gsap || !window.ScrollTrigger) {
          window.addEventListener('scroll', function () {
            const max = Math.max(1, elTrack.offsetHeight - window.innerHeight);
            state.scrollP = clamp01((window.scrollY - elTrack.offsetTop) / max);
          }, { passive: true });
          return;
        }

        gsap.registerPlugin(ScrollTrigger);
        ScrollTrigger.create({
          trigger: elTrack,
          start: 'top 68px',
          end: 'bottom bottom',
          onUpdate: function (self) {
            state.scrollP = self.progress;
          }
        });
      }

      /* =======================================================================
         5. HANDS-FREE AUTO-SCROLL FILM BUTTON & CHAPTER JUMP PILLS
         ======================================================================= */
      let autoScrollRaf = null;

      function stopAutoPlay() {
        state.autoPlaying = false;
        if (autoScrollRaf) cancelAnimationFrame(autoScrollRaf);
        autoScrollRaf = null;
        elAutoPlayBtn.classList.remove('is-playing');
        elAutoPlayLbl.textContent = 'Auto-Scroll Film';
      }

      function startAutoPlay() {
        const maxScroll = elTrack.offsetHeight - window.innerHeight;
        if (window.scrollY >= elTrack.offsetTop + maxScroll - 10) {
          window.scrollTo({ top: elTrack.offsetTop, behavior: 'instant' });
        }
        state.autoPlaying = true;
        elAutoPlayBtn.classList.add('is-playing');
        elAutoPlayLbl.textContent = 'Pause Film';

        function stepScroll() {
          if (!state.autoPlaying) return;
          const endY = elTrack.offsetTop + (elTrack.offsetHeight - window.innerHeight);
          if (window.scrollY >= endY - 2) {
            stopAutoPlay();
            return;
          }
          window.scrollBy(0, 3.6);
          autoScrollRaf = requestAnimationFrame(stepScroll);
        }
        autoScrollRaf = requestAnimationFrame(stepScroll);
      }

      if (elAutoPlayBtn) {
        elAutoPlayBtn.addEventListener('click', function () {
          if (state.autoPlaying) stopAutoPlay();
          else startAutoPlay();
        });
      }

      window.addEventListener('wheel', function () {
        if (state.autoPlaying) stopAutoPlay();
      }, { passive: true });

      function scrollToProgress(targetP) {
        const maxScroll = elTrack.offsetHeight - window.innerHeight;
        var destY = elTrack.offsetTop + maxScroll * targetP - 68; if (window.AK_LENIS) { window.AK_LENIS.scrollTo(destY); } else { window.scrollTo({ top: destY, behavior: 'smooth' }); }
      }

      const ACT_TARGETS = [0.06, 0.26, 0.52, 0.68, 0.88];
      actBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          stopAutoPlay();
          const idx = Number(btn.dataset.act || 0);
          pulseV8Rev(0.7);
          scrollToProgress(ACT_TARGETS[idx] || 0);
        });
      });

      /* =======================================================================
         6. FINISH & ZONE DOCK (SMOOTH CIRCLE-REVEAL MORPH + TIMELINE SYNC)
         ======================================================================= */
      function triggerCircleMorph(nextSrc, originEvent) {
        if (!nextSrc) return;
        let rx = 50, ry = 54;
        if (originEvent && elCarFrame) {
          const rect = elCarFrame.getBoundingClientRect();
          const cx = originEvent.clientX || (rect.left + rect.width / 2);
          const cy = originEvent.clientY || (rect.bottom - 20);
          rx = Math.max(5, Math.min(95, ((cx - rect.left) / rect.width) * 100));
          ry = Math.max(5, Math.min(95, ((cy - rect.top) / rect.height) * 100));
        }

        elMorphImg.src = nextSrc;
        elMorphImg.classList.add('is-morphing');

        if (window.gsap) {
          gsap.killTweensOf(elMorphImg);
          gsap.fromTo(
            elMorphImg,
            { clipPath: 'circle(0% at ' + rx + '% ' + ry + '%)' },
            {
              clipPath: 'circle(150% at ' + rx + '% ' + ry + '%)',
              duration: 0.72,
              ease: 'power3.inOut',
              onComplete: function () {
                elBaseImg.src = nextSrc;
                elMorphImg.classList.remove('is-morphing');
                elMorphImg.style.clipPath = 'circle(0% at 50% 50%)';
              }
            }
          );
        } else {
          elBaseImg.src = nextSrc;
          elMorphImg.classList.remove('is-morphing');
        }
      }

      finishBtns.forEach(function (btn) {
        btn.addEventListener('click', function (ev) {
          stopAutoPlay();
          const next = btn.dataset.finish;
          if (!next) return;
          pulseV8Rev(0.55);
          triggerCircleMorph(STUDIO_ASSETS[next], ev);
          const pTarget = next === 'gloss' ? 0.02 : (next === 'satin' ? 0.14 : 0.54);
          scrollToProgress(pTarget);
        });
      });

      zoneBtns.forEach(function (btn) {
        btn.addEventListener('click', function (ev) {
          stopAutoPlay();
          const nextZone = btn.dataset.zone;
          if (!nextZone) return;
          if (nextZone === 'full') scrollToProgress(0.05);
          else if (nextZone === 'front') scrollToProgress(0.64);
          else if (nextZone === 'interior') {
            triggerCircleMorph(STUDIO_ASSETS.interior, ev);
            scrollToProgress(0.84);
          }
        });
      });

      /* =======================================================================
         7. SUBTLE 3D MOUSE-TILT & MAGNETIC CTA
         ======================================================================= */
      function init3DTilt() {
        if (!elStageWrap || !elTiltRig) return;
        let targetX = 0, targetY = 0, curX = 0, curY = 0;

        elStageWrap.addEventListener('pointermove', function (ev) {
          const rect = elStageWrap.getBoundingClientRect();
          const nx = (ev.clientX - rect.left) / rect.width;
          const ny = (ev.clientY - rect.top) / rect.height;
          targetY = (nx - 0.5) * 7;
          targetX = (0.5 - ny) * 4.5;
          if (elGlare) {
            elGlare.style.setProperty('--mx', (nx * 100).toFixed(1) + '%');
            elGlare.style.setProperty('--my', (ny * 100).toFixed(1) + '%');
          }
        });

        elStageWrap.addEventListener('pointerleave', function () {
          targetX = 0; targetY = 0;
        });

        function tick() {
          curX += (targetX - curX) * 0.08;
          curY += (targetY - curY) * 0.08;
          elTiltRig.style.transform =
            'rotateX(' + curX.toFixed(3) + 'deg) rotateY(' + curY.toFixed(3) + 'deg)';
          requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      }

      function initMagneticCTA() {
        if (!elMagneticWrap || !elBookBtn) return;
        elMagneticWrap.addEventListener('pointermove', function (ev) {
          const rect = elBookBtn.getBoundingClientRect();
          const dx = (ev.clientX - (rect.left + rect.width / 2)) * 0.28;
          const dy = (ev.clientY - (rect.top + rect.height / 2)) * 0.34;
          elBookBtn.style.transform = 'translate3d(' + dx.toFixed(1) + 'px, ' + dy.toFixed(1) + 'px, 0)';
        });
        elMagneticWrap.addEventListener('pointerleave', function () {
          elBookBtn.style.transform = 'translate3d(0px, 0px, 0)';
        });
      }

      /* =======================================================================
         8. IN-PAGE BOOK INSPECTION MODAL & TOAST
         ======================================================================= */
      let toastTimer = null;

      function showToast(msg) {
        if (!elToast || !elToastText) return;
        elToastText.textContent = msg;
        elToast.classList.add('is-visible');
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
          elToast.classList.remove('is-visible');
        }, 3800);
      }

      function openModal() {
        stopAutoPlay();
        elModalFinish.textContent = state.zone === 'interior' ? 'Screen & Leather' : FINISH_LABELS[state.finish];
        elModalZone.textContent = ZONE_META[state.zone].label;
        elModal.classList.add('is-open');
      }

      function closeModal() {
        elModal.classList.remove('is-open');
      }

      if (elBookBtn) elBookBtn.addEventListener('click', openModal);
      if (elModalClose) elModalClose.addEventListener('click', closeModal);
      if (elModal) {
        elModal.addEventListener('click', function (ev) {
          if (ev.target === elModal) closeModal();
        });
      }
      document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && elModal && elModal.classList.contains('is-open')) closeModal();
      });

      if (elForm) {
        elForm.addEventListener('submit', function (ev) {
          ev.preventDefault();
          const name = (document.getElementById('client-name').value || '').trim();
          const fText = elModalFinish.textContent;
          const zText = elModalZone.textContent;
          closeModal();
          elForm.reset();
          if (elDateInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            elDateInput.value = tomorrow.toISOString().split('T')[0];
          }
          var ph = (document.getElementById('client-phone').value || '').trim(); var dt = (document.getElementById('client-date').value || '').trim(); var cbU = (window.AK_M4_ASSETS && window.AK_M4_ASSETS.callbackUrl) || ''; if (cbU && ph) { fetch(cbU, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ name: name || 'BMW M4 Inquiry', phone: ph, email: '', car_model: 'BMW M4 (' + fText + ')', service: 'PPF Inspection — ' + zText, message: 'Date: ' + dt + ' | Finish: ' + fText + ' | Zone: ' + zText }) }).catch(function(){}); } showToast('Inspection booked for ' + (name || 'BMW M4') + ' — ' + fText + ' (' + zText + ')');
        });
      }

      /* =======================================================================
         9. BOOTSTRAP
         ======================================================================= */
      syncDockButtons();
      if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', initScrollTriggerTrack); } else { setTimeout(initScrollTriggerTrack, 80); }
      init3DTilt();
      initMagneticCTA();
    })();