<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ak_studio = AK_SUITE_URL . 'assets/studio/';
$ak_cb_url = rest_url( 'ak-ppf/v1/quick-callback' );
?>
<script>
window.AK_M4_ASSETS = { gloss: <?php echo wp_json_encode( $ak_studio . 'bmw_m4_gloss.webp' ); ?>, satin: <?php echo wp_json_encode( $ak_studio . 'bmw_m4_satin.webp' ); ?>, carbon: <?php echo wp_json_encode( $ak_studio . 'bmw_m4_carbon.webp' ); ?>, interior: <?php echo wp_json_encode( $ak_studio . 'bmw_m4_interior.webp' ); ?>, callbackUrl: <?php echo wp_json_encode( esc_url_raw( $ak_cb_url ) ); ?> };
</script>
<style>

    /* =========================================================================
       WORDPRESS ELEMENTOR / IFRAME SCOPED STYLES (#ak-m4-cinema)
       Pure Scroll-Driven 5-Act 2K Cinematic Showcase (MotionSites.ai Style)
       ========================================================================= */
    #ak-m4-cinema, #ak-m4-cinema *, #ak-m4-cinema *::before, #ak-m4-cinema *::after { box-sizing: border-box; margin: 0; padding: 0; }

    #ak-m4-cinema {
      --bg-obsidian: #08080a;
      --gold-bright: #f2daa0;
      --gold-primary: #dfc07d;
      --gold-deep: #b58d42;
      --gold-glow: rgba(223, 192, 125, 0.34);

      --border-hairline: rgba(255, 255, 255, 0.1);
      --text-primary: #f6f7f9;
      --text-secondary: #989ea8;
      --text-muted: #5d636e;
      --radius-pill: 9999px;
      --font-display: 'Inter Tight', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      --font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    

    

    #ak-m4-cinema {
      position: relative;
      width: 100%;
      background: var(--bg-obsidian);
      color: var(--text-primary);
      isolation: isolate;
    }

    /* =========================================================================
       520VH PURE SCROLL-DRIVEN 5-ACT CINEMA TRACK
       ========================================================================= */
    .cinema-scroll-track {
      position: relative;
      width: 100%;
      height: 700vh;
    }

    .cinema-viewport {
      position: sticky;
      top: 68px; width: 100%; height: calc(100vh - 68px); height: calc(100dvh - 68px);
      overflow: hidden;
      background: var(--bg-obsidian);
      display: flex;
      align-items: center;
      justify-content: center;
      user-select: none;
    }

    .studio-atmosphere {
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      background:
        radial-gradient(ellipse 70% 45% at 50% 18%, rgba(210, 222, 240, 0.09) 0%, transparent 65%),
        radial-gradient(ellipse 65% 40% at 50% 88%, rgba(120, 134, 156, 0.08) 0%, transparent 70%);
    }

    /* =========================================================================
       GIANT BEHIND-CAR KINETIC TYPOGRAPHY
       ========================================================================= */
    .kinetic-backdrop {
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      padding-top: clamp(48px, 6.2vh, 80px);
      overflow: hidden;
    }

    .kinetic-word {
      font-family: var(--font-display);
      font-size: clamp(4.6rem, 16vw, 15rem);
      font-weight: 800;
      letter-spacing: -0.055em;
      line-height: 0.84;
      text-transform: uppercase;
      white-space: nowrap;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.24) 0%, rgba(196, 208, 226, 0.07) 68%, rgba(8, 8, 10, 0) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      will-change: transform, opacity;
    }

    .kinetic-subword {
      margin-top: 8px;
      font-family: var(--font-display);
      font-size: clamp(0.7rem, 1.05vw, 0.9rem);
      font-weight: 600;
      letter-spacing: 0.42em;
      text-transform: uppercase;
      color: rgba(214, 222, 236, 0.46);
    }

    /* =========================================================================
       FULL-SCREEN 2K CAR STAGE + AUTO-SCROLL VFX CANVAS
       ========================================================================= */
    .cinema-stage-wrap {
      position: relative;
      z-index: 5;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      perspective: 1600px;
    }

    .cinema-tilt-rig {
      position: relative;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      transform-style: preserve-3d;
      will-change: transform;
    }

    .car-frame {
      position: relative;
      width: min(100vw, 1340px);
      aspect-ratio: 16 / 9;
      max-height: 80vh;
      overflow: hidden;
      -webkit-mask-image: radial-gradient(ellipse 76% 74% at 50% 54%, #000 58%, transparent 100%);
      mask-image: radial-gradient(ellipse 76% 74% at 50% 54%, #000 58%, transparent 100%);
      will-change: transform;
    }

    .car-camera-rig {
      position: relative;
      width: 100%;
      height: 100%;
      transform-origin: center 54%;
      will-change: transform;
    }

    .car-img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center 54%;
      pointer-events: none;
      -webkit-user-drag: none;
      display: block;
    }

    #peel-base-img { z-index: 1; transform: translateZ(0); backface-visibility: hidden; }
    #peel-top-img  { z-index: 2; clip-path: inset(0 0 0 100%); will-change: clip-path, transform; transform: translateZ(0); backface-visibility: hidden; }
    #circle-morph-img {
      z-index: 4;
      opacity: 0;
      clip-path: circle(0% at 50% 50%);
      will-change: clip-path, opacity, transform;
      transform: translateZ(0);
      backface-visibility: hidden;
    }
    #circle-morph-img.is-morphing { opacity: 1; }

    /* Auto-Scroll Choreographed VFX Canvas (Key Scratch, Thermal Heal, Gravel Impact, Water Sheen) */
    #scroll-vfx-canvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 8;
      pointer-events: none;
    }

    .zone-spotlight {
      position: absolute;
      inset: 0;
      z-index: 5;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.45s ease;
    }

    .zone-spotlight.mode-front {
      opacity: 1;
      background:
        radial-gradient(ellipse 35% 42% at 33% 62%, rgba(235, 242, 255, 0.14) 0%, rgba(235, 242, 255, 0.02) 48%, rgba(8, 8, 10, 0.62) 84%);
    }

    .cinema-glare {
      position: absolute;
      inset: 0;
      z-index: 6;
      pointer-events: none;
      background: radial-gradient(
        circle 460px at var(--mx, 50%) var(--my, 42%),
        rgba(255, 255, 255, 0.08) 0%,
        rgba(205, 218, 238, 0.02) 38%,
        transparent 72%
      );
      mix-blend-mode: screen;
    }

    /* =========================================================================
       SCROLL-DRIVEN PPF PEEL CURTAIN & STATUS TAGS
       ========================================================================= */
    .peel-curtain-line {
      position: absolute;
      top: 8%;
      bottom: 8%;
      left: 100%;
      width: 2px;
      z-index: 12;
      pointer-events: none;
      transform: translateX(-50%);
      opacity: 0;
      background: linear-gradient(
        180deg,
        transparent 0%,
        rgba(255, 255, 255, 0.85) 22%,
        #ffffff 50%,
        rgba(255, 255, 255, 0.85) 78%,
        transparent 100%
      );
      box-shadow:
        0 0 22px rgba(255, 255, 255, 0.55),
        -18px 0 38px rgba(220, 232, 255, 0.2),
        14px 0 28px rgba(0, 0, 0, 0.75);
      will-change: left, opacity;
    }

    .peel-tag-left,
    .peel-tag-right {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      padding: 5px 11px;
      border-radius: var(--radius-pill);
      background: rgba(10, 11, 15, 0.86);
      border: 1px solid rgba(255, 255, 255, 0.18);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      font-family: var(--font-display);
      font-size: 0.68rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--text-primary);
      white-space: nowrap;
    }

    .peel-tag-left  { right: 18px; }
    .peel-tag-right { left: 18px; }
    .peel-tag-left.is-danger { border-color: rgba(248, 113, 113, 0.5); color: #fca5a5; }
    .peel-tag-right.is-safe  { border-color: rgba(74, 222, 128, 0.5); color: #86efac; }

    /* Live Floating Act Badge (Shows current automated test status) */
    .act-status-pill {
      position: absolute;
      top: 74px;
      left: 50%;
      transform: translateX(-50%) translateY(-8px);
      z-index: 25;
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 7px 15px;
      border-radius: var(--radius-pill);
      background: rgba(14, 16, 22, 0.84);
      border: 1px solid rgba(255, 255, 255, 0.16);
      background: rgba(12, 13, 18, 0.88);
      font-family: var(--font-display);
      font-size: 0.72rem;
      font-weight: 500;
      letter-spacing: 0.04em;
      color: var(--text-primary);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease, transform 0.3s ease;
      white-space: nowrap;
    }

    .act-status-pill.is-visible {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    .status-pulse {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #4ade80;
      box-shadow: 0 0 10px rgba(74, 222, 128, 0.8);
    }

    .status-pulse.is-warm {
      background: #fbbf24;
      box-shadow: 0 0 10px rgba(251, 191, 36, 0.85);
    }

    /* =========================================================================
       MINIMAL TOP BAR + HANDS-FREE AUTO-PLAY FILM BUTTON
       ========================================================================= */
    .minimal-topbar {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      z-index: 30;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 26px;
      pointer-events: none;
    }

    .brand-minimal {
      pointer-events: auto;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: var(--font-display);
      font-size: 0.82rem;
      font-weight: 600;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--text-primary);
    }

    .brand-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f2daa0 0%, #b58d42 100%);
      box-shadow: 0 0 14px rgba(223, 192, 125, 0.8);
    }

    .topbar-right {
      pointer-events: auto;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .autoplay-btn {
      appearance: none;
      border: 1px solid rgba(255, 255, 255, 0.16);
      background: rgba(16, 18, 25, 0.78);
      color: var(--text-primary);
      font-family: var(--font-display);
      font-size: 0.74rem;
      font-weight: 500;
      padding: 8px 14px;
      border-radius: var(--radius-pill);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .autoplay-btn:hover {
      border-color: rgba(255, 255, 255, 0.36);
      background: rgba(255, 255, 255, 0.1);
    }

    .autoplay-btn.is-playing {
      border-color: rgba(74, 222, 128, 0.5);
      color: #86efac;
    }

    .scroll-progress-wrap {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .progress-track {
      width: 66px;
      height: 2px;
      border-radius: 2px;
      background: rgba(255, 255, 255, 0.14);
      overflow: hidden;
    }

    .progress-fill {
      width: 0%;
      height: 100%;
      background: linear-gradient(90deg, #b58d42 0%, #dfc07d 60%, #f2daa0 100%);
      will-change: width;
    }

    .progress-label {
      font-family: var(--font-display);
      font-size: 0.72rem;
      font-weight: 500;
      letter-spacing: 0.08em;
      color: var(--text-secondary);
      min-width: 38px;
    }

    .magnetic-wrap {
      display: inline-flex;
      padding: 2px;
    }

    .cta-magnetic-btn {
      appearance: none;
      border: 1px solid rgba(242, 218, 160, 0.55);
      background: linear-gradient(180deg, #f2daa0 0%, #dfc07d 52%, #b58d42 100%);
      color: #08080a;
      font-family: var(--font-display);
      font-size: 0.78rem;
      font-weight: 600;
      letter-spacing: 0.02em;
      padding: 9px 18px;
      border-radius: var(--radius-pill);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      box-shadow: 0 8px 28px rgba(223, 192, 125, 0.28);
      transition: box-shadow 0.25s ease;
      will-change: transform;
      white-space: nowrap;
    }

    .cta-magnetic-btn:hover {
      box-shadow: 0 12px 36px rgba(223, 192, 125, 0.45);
    }

    /* =========================================================================
       BOTTOM HUD: EDITORIAL CAPTION + SCROLL CHAPTER DOTS + FINISH/ZONE DOCK
       ========================================================================= */
    .bottom-hud {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      z-index: 30;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      padding: 0 22px 16px;
      pointer-events: none;
    }

    .editorial-caption-row {
      width: 100%;
      max-width: 1200px;
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 14px;
    }

    .caption-left {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .caption-kicker {
      font-family: var(--font-display);
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: #dfc07d;
    }

    .caption-headline {
      font-family: var(--font-display);
      font-size: clamp(1rem, 1.7vw, 1.38rem);
      font-weight: 600;
      letter-spacing: -0.02em;
      color: var(--text-primary);
    }

    .caption-sub {
      font-size: 0.76rem;
      color: var(--text-secondary);
    }

    /* Interactive Scroll Chapter Jump Pills */
    .chapter-jump-bar {
      pointer-events: auto;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 4px;
      border-radius: var(--radius-pill);
      background: rgba(14, 16, 22, 0.8);
      border: 1px solid rgba(255, 255, 255, 0.12);
      background: rgba(12, 13, 18, 0.88);
    }

    .chapter-pill {
      appearance: none;
      border: none;
      background: transparent;
      color: var(--text-secondary);
      font-family: var(--font-display);
      font-size: 0.7rem;
      font-weight: 500;
      padding: 5px 10px;
      border-radius: var(--radius-pill);
      cursor: pointer;
      transition: all 0.2s ease;
      white-space: nowrap;
    }

    .chapter-pill:hover { color: var(--text-primary); }
    .chapter-pill.is-active {
      background: rgba(255, 255, 255, 0.14);
      color: #ffffff;
      font-weight: 600;
    }

    .minimal-dock {
      pointer-events: auto;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 8px 14px;
      padding: 8px 13px;
      border-radius: var(--radius-pill);
      background: rgba(14, 16, 22, 0.82);
      border: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 20px 54px rgba(0, 0, 0, 0.8);
      backdrop-filter: blur(22px);
      -webkit-backdrop-filter: blur(22px);
    }

    .dock-group {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .dock-sep {
      width: 1px;
      height: 20px;
      background: var(--border-hairline);
    }

    .dock-btn {
      appearance: none;
      border: 1px solid transparent;
      background: transparent;
      color: var(--text-secondary);
      font-family: var(--font-display);
      font-size: 0.75rem;
      font-weight: 500;
      padding: 6px 11px;
      border-radius: var(--radius-pill);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      transition: all 0.22s ease;
      white-space: nowrap;
    }

    .dock-btn:hover {
      color: var(--text-primary);
      background: rgba(255, 255, 255, 0.07);
    }

    .dock-btn.is-active {
      color: #08080a;
      background: linear-gradient(180deg, #f2daa0 0%, #dfc07d 55%, #b58d42 100%);
      font-weight: 600;
      box-shadow: 0 4px 16px rgba(255, 255, 255, 0.16);
    }

    .swatch {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      border: 1px solid rgba(255, 255, 255, 0.35);
      flex-shrink: 0;
    }

    .dock-btn.is-active .swatch { border-color: rgba(8, 8, 10, 0.35); }
    .swatch-gloss  { background: linear-gradient(135deg, #c8d2de 0%, #4d5561 55%, #1d2128 100%); }
    .swatch-satin  { background: linear-gradient(135deg, #6b727d 0%, #34383f 100%); }
    .swatch-carbon { background: linear-gradient(135deg, #2d3138 0%, #090a0d 100%); }

    /* =========================================================================
       BOOK INSPECTION MODAL & TOAST
       ========================================================================= */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      z-index: 100;
      background: rgba(4, 4, 6, 0.8);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      opacity: 0;
      visibility: hidden; pointer-events: none; transition: opacity 0.26s ease, visibility 0.26s ease;
    }

    .modal-backdrop.is-open { opacity: 1; visibility: visible; pointer-events: auto; }

    .modal-panel {
      width: 100%;
      max-width: 440px;
      border-radius: 24px;
      background: linear-gradient(180deg, #14161d 0%, #0b0c10 100%);
      border: 1px solid rgba(255, 255, 255, 0.14);
      box-shadow: 0 32px 90px rgba(0, 0, 0, 0.9);
      padding: 26px;
      transform: translateY(16px) scale(0.98);
      transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .modal-backdrop.is-open .modal-panel { transform: translateY(0) scale(1); }

    .modal-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 18px;
    }

    .modal-title {
      font-family: var(--font-display);
      font-size: 1.25rem;
      font-weight: 600;
      letter-spacing: -0.02em;
      color: var(--text-primary);
    }

    .modal-subtitle { font-size: 0.8rem; color: var(--text-secondary); margin-top: 3px; }

    .modal-close {
      appearance: none;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: 1px solid var(--border-hairline);
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-secondary);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .config-summary-box {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      padding: 12px 14px;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--border-hairline);
      margin-bottom: 18px;
    }

    .summary-cell span {
      display: block;
      font-size: 0.68rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--text-muted);
      margin-bottom: 3px;
    }

    .summary-cell strong {
      font-family: var(--font-display);
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text-primary);
    }

    .form-grid { display: flex; flex-direction: column; gap: 12px; }
    .form-field label { display: block; font-size: 0.74rem; font-weight: 500; color: var(--text-secondary); margin-bottom: 5px; }
    .form-field input {
      width: 100%;
      padding: 11px 13px;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.12);
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-primary);
      font-family: var(--font-body);
      font-size: 0.85rem;
      outline: none;
    }

    .modal-submit-btn {
      width: 100%;
      margin-top: 6px;
      appearance: none;
      border: none;
      padding: 12px 18px;
      border-radius: var(--radius-pill);
      background: linear-gradient(180deg, #f2daa0 0%, #dfc07d 55%, #b58d42 100%);
      color: #08080a;
      font-family: var(--font-display);
      font-size: 0.86rem;
      font-weight: 600;
      cursor: pointer;
    }

    .booking-toast {
      position: fixed;
      top: 22px;
      left: 50%;
      transform: translate(-50%, -24px);
      z-index: 120;
      padding: 12px 20px;
      border-radius: var(--radius-pill);
      background: rgba(18, 22, 28, 0.94);
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 18px 44px rgba(0, 0, 0, 0.75);
      color: var(--text-primary);
      font-size: 0.82rem;
      display: flex;
      align-items: center;
      gap: 10px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .booking-toast.is-visible { opacity: 1; transform: translate(-50%, 0); }

    @media (max-width: 860px) {
      .cinema-scroll-track { height: 580vh; }
      .minimal-topbar { padding: 14px 16px; }
      .scroll-progress-wrap { display: none; }
      .act-status-pill { top: 60px; font-size: 0.65rem; padding: 5px 11px; }
      .car-frame { width: 100vw; max-height: 50vh; }
      .editorial-caption-row { flex-direction: column; align-items: center; text-align: center; gap: 8px; }
      .caption-left { align-items: center; }
      .chapter-jump-bar { flex-wrap: wrap; justify-content: center; border-radius: 16px; }
      .minimal-dock { border-radius: 18px; padding: 7px 10px; gap: 6px; }
      .dock-sep { display: none; }
      .dock-btn { padding: 5px 9px; font-size: 0.68rem; }
    }

    /* =========================================================================
       BMW M4 / V8 EXHAUST IGNITION BUTTON & LIVE AUDIO EQUALIZER
       ========================================================================= */
    .v8-sound-btn {
      appearance: none;
      border: 1px solid rgba(223, 192, 125, 0.42);
      background: linear-gradient(135deg, rgba(28, 22, 16, 0.92) 0%, rgba(14, 15, 20, 0.92) 100%);
      color: #f2daa0;
      font-family: var(--font-display);
      font-size: 0.74rem;
      font-weight: 600;
      letter-spacing: 0.04em;
      padding: 8px 14px;
      border-radius: var(--radius-pill);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      
      box-shadow: 0 0 18px rgba(223, 192, 125, 0.16);
      transition: all 0.22s ease;
      white-space: nowrap;
    }

    .v8-sound-btn:hover {
      border-color: #f2daa0;
      box-shadow: 0 0 26px rgba(223, 192, 125, 0.36);
      transform: translateY(-1px);
    }

    .v8-sound-btn.is-active {
      border-color: rgba(239, 68, 68, 0.75);
      background: linear-gradient(135deg, rgba(185, 28, 28, 0.35) 0%, rgba(28, 16, 16, 0.92) 100%);
      color: #fecaca;
      box-shadow: 0 0 24px rgba(239, 68, 68, 0.38);
    }

    .v8-ignition-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #ef4444;
      box-shadow: 0 0 10px rgba(239, 68, 68, 0.9);
      flex-shrink: 0;
    }

    .v8-sound-btn.is-active .v8-ignition-dot {
      background: #4ade80;
      box-shadow: 0 0 12px rgba(74, 222, 128, 0.95);
    }

    .v8-eq {
      display: inline-flex;
      align-items: flex-end;
      gap: 2px;
      height: 12px;
      width: 16px;
    }

    .v8-eq span {
      display: block;
      width: 3px;
      height: 4px;
      border-radius: 2px;
      background: currentColor;
      transition: height 0.08s ease;
    }

    @media (max-width: 860px) {
      .v8-sound-btn { padding: 6px 10px; font-size: 0.67rem; }
      .autoplay-btn { padding: 6px 10px; font-size: 0.67rem; }
      .cta-magnetic-btn { padding: 7px 12px; font-size: 0.7rem; }
    }
  
#ak-m4-cinema .brand-minimal { display: none !important; }
#ak-m4-cinema .minimal-topbar { display: none !important; }
#ak-m4-cinema .act-status-pill { top: 18px !important; }
#ak-m4-cinema .bottom-hud { bottom: 20px !important; padding-bottom: 6px; }
#ak-m4-cinema .booking-toast { top: 84px; z-index: 1250; }
#ak-m4-cinema .modal-backdrop { z-index: 1200; }
#ak-m4-cinema .car-img { transform: translateZ(0); }

@keyframes akM4IdleBreathe {
  0%, 100% { transform: scale(1.0) translate3d(0, 0, 0); }
  50%      { transform: scale(1.035) translate3d(0, -6px, 0); }
}
@keyframes akM4GlossSweep {
  0%   { transform: translateX(-140%) skewX(-22deg); opacity: 0; }
  12%  { opacity: 0.42; }
  45%  { opacity: 0.28; }
  65%  { transform: translateX(180%) skewX(-22deg); opacity: 0; }
  100% { transform: translateX(180%) skewX(-22deg); opacity: 0; }
}
@keyframes akM4AtmoDrift {
  0%, 100% { opacity: 0.85; transform: scale(1.0); }
  50%      { opacity: 1; transform: scale(1.06); }
}
#ak-m4-cinema.is-idle .car-frame {
  animation: akM4IdleBreathe 7.5s ease-in-out infinite;
}
#ak-m4-cinema .studio-atmosphere {
  animation: akM4AtmoDrift 9s ease-in-out infinite;
}
#ak-m4-cinema.is-idle .cinema-glare::after {
  content: "";
  position: absolute;
  top: -10%; bottom: -10%; left: 0;
  width: 34%;
  background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.26) 50%, rgba(242, 218, 160, 0.16) 65%, transparent 100%);
  filter: blur(8px);
  pointer-events: none;
  animation: akM4GlossSweep 5.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
}
#ak-m4-cinema .cinema-viewport {
  position: sticky !important;
  top: 68px !important;
  height: calc(100vh - 68px) !important;
  height: calc(100dvh - 68px) !important;
}
</style>
<section id="ak-m4-cinema" aria-label="BMW M4 Scroll-Driven Cinematic PPF Showcase">
    <div class="cinema-scroll-track" id="cinema-scroll-track">
      <div class="cinema-viewport" id="cinema-viewport">
        <div class="studio-atmosphere" aria-hidden="true"></div>

        <!-- Giant Behind-Car Kinetic Typography -->
        <div class="kinetic-backdrop" aria-hidden="true">
          <div class="kinetic-word" id="kinetic-word">GLOSS</div>
          <div class="kinetic-subword" id="kinetic-subword">SCROLL TO EXPERIENCE</div>
        </div>

        <!-- Live Automated Film Act Status Pill -->
        <div class="act-status-pill" id="act-status-pill" aria-live="polite">
          <span class="status-pulse" id="status-pulse" aria-hidden="true"></span>
          <span id="act-status-text">Self-Healing Thermal Recovery Active</span>
        </div>

        <!-- Minimal Top Bar -->
        <header class="minimal-topbar">
          <div class="brand-minimal">
            <span class="brand-dot" aria-hidden="true"></span>
            AK PPF SHIELD
          </div>

          <div class="topbar-right">
            <button type="button" class="v8-sound-btn" id="v8-sound-btn" aria-pressed="false" title="Start BMW M4 / V8 Exhaust Sound">
              <span class="v8-ignition-dot" aria-hidden="true"></span>
              <span class="v8-eq" id="v8-eq" aria-hidden="true">
                <span></span><span></span><span></span><span></span>
              </span>
              <span id="v8-sound-label">Cold-Start Sound</span>
            </button>

            <button type="button" class="autoplay-btn" id="autoplay-btn">
              <svg id="play-icon" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <polygon points="5 3 19 12 5 21 5 3"></polygon>
              </svg>
              <span id="autoplay-label">Auto-Scroll Film</span>
            </button>

            <div class="scroll-progress-wrap" aria-hidden="true">
              <div class="progress-track">
                <div class="progress-fill" id="progress-fill"></div>
              </div>
              <span class="progress-label" id="progress-label">01 / 05</span>
            </div>

            <div class="magnetic-wrap" id="magnetic-wrap">
              <button type="button" class="cta-magnetic-btn" id="book-inspection-btn">
                <span>Book Inspection</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <line x1="5" y1="12" x2="19" y2="12"></line>
                  <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
              </button>
            </div>
          </div>
        </header>

        <!-- Full-Screen 2K Car Stage + Scroll-Driven VFX Canvas -->
        <main class="cinema-stage-wrap" id="cinema-stage-wrap">
          <div class="cinema-tilt-rig" id="cinema-tilt-rig">
            <div class="car-frame" id="car-frame">
              <div class="car-camera-rig" id="car-camera-rig">
                <img
                  id="peel-base-img"
                  class="car-img"
                  src="<?php echo esc_url( $ak_studio . 'bmw_m4_gloss.webp' ); ?>"
                  alt="BMW M4 Competition with 200um Gloss Clear PPF in Jaipur studio"
                  style="z-index:1;opacity:1;"
                />
                <img
                  id="peel-top-img"
                  class="car-img"
                  src="<?php echo esc_url( $ak_studio . 'bmw_m4_satin.webp' ); ?>"
                  alt="BMW M4 Competition with Stealth Satin Matte PPF finish"
                  style="z-index:2;opacity:1;"
                />
                <img
                  id="layer-carbon-img"
                  class="car-img"
                  src="<?php echo esc_url( $ak_studio . 'bmw_m4_carbon.webp' ); ?>"
                  alt="BMW M4 Competition with Carbon Black protective PPF armor"
                  style="z-index:3;opacity:0;clip-path:inset(0 0 0 100%);will-change:clip-path,opacity;"
                />
                <img
                  id="layer-interior-img"
                  class="car-img"
                  src="<?php echo esc_url( $ak_studio . 'bmw_m4_interior.webp' ); ?>"
                  alt="BMW M4 luxury interior cockpit and curved screen guard protection"
                  style="z-index:4;opacity:0;clip-path:circle(0% at 50% 50%);will-change:clip-path,opacity;"
                />
                <img
                  id="circle-morph-img"
                  class="car-img"
                  src="<?php echo esc_url( $ak_studio . 'bmw-m3-coupe-skyblue-gloss-ppf.webp' ); ?>"
                  alt="BMW M3 Coupe with mirror gloss PPF and ceramic coating in Jaipur"
                />

                <!-- Pure Scroll-Driven VFX Canvas (Key Scratch, Thermal Heal, Gravel Impact, Hydrophobic Sheen) -->
                <canvas id="scroll-vfx-canvas" aria-hidden="true"></canvas>
              </div>

              <div class="zone-spotlight" id="zone-spotlight" aria-hidden="true"></div>
              <div class="cinema-glare" id="cinema-glare" aria-hidden="true"></div>

              <div class="peel-curtain-line" id="peel-curtain-line" aria-hidden="true">
                <span class="peel-tag-left" id="peel-tag-left">Gloss Clear</span>
                <span class="peel-tag-right" id="peel-tag-right">Satin Matte</span>
              </div>
            </div>
          </div>
        </main>

        <!-- Bottom HUD: Caption + 5-Act Scroll Jump Bar + Finish/Zone Dock -->
        <div class="bottom-hud">
          <div class="editorial-caption-row">
            <div class="caption-left" aria-live="polite">
              <span class="caption-kicker" id="caption-kicker">Act 01 · Gloss to Satin Peel</span>
              <div class="caption-headline" id="caption-headline">Scroll Down for Auto-Cinema</div>
              <div class="caption-sub" id="caption-sub">Zero clicking needed — watch PPF peel, key scratch, heal &amp; ceramic seal on scroll</div>
            </div>

            <div class="chapter-jump-bar" role="navigation" aria-label="Scroll film chapters">
              <button type="button" class="chapter-pill is-active" data-act="0">01 Peel</button>
              <button type="button" class="chapter-pill" data-act="1">02 Key &amp; Heal</button>
              <button type="button" class="chapter-pill" data-act="2">03 Carbon</button>
              <button type="button" class="chapter-pill" data-act="3">04 Front Bumper</button>
              <button type="button" class="chapter-pill" data-act="4">05 Interior</button>
            </div>
          </div>

          <div class="minimal-dock" role="region" aria-label="Finish and zone controls">
            <div class="dock-group" role="radiogroup" aria-label="Paint or PPF finish">
              <button type="button" class="dock-btn is-active" data-finish="gloss" aria-pressed="true">
                <span class="swatch swatch-gloss" aria-hidden="true"></span>
                Gloss Clear
              </button>
              <button type="button" class="dock-btn" data-finish="satin" aria-pressed="false">
                <span class="swatch swatch-satin" aria-hidden="true"></span>
                Satin Matte
              </button>
              <button type="button" class="dock-btn" data-finish="carbon" aria-pressed="false">
                <span class="swatch swatch-carbon" aria-hidden="true"></span>
                Carbon Black
              </button>
            </div>

            <span class="dock-sep" aria-hidden="true"></span>

            <div class="dock-group" role="radiogroup" aria-label="Service coverage zone">
              <button type="button" class="dock-btn is-active" data-zone="full" aria-pressed="true">
                Full Body
              </button>
              <button type="button" class="dock-btn" data-zone="front" aria-pressed="false">
                Front Bumper &amp; Hood
              </button>
              <button type="button" class="dock-btn" data-zone="interior" aria-pressed="false">
                Interior Guard
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- In-Page Book Inspection Modal -->
    <div class="modal-backdrop" id="booking-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title-text">
      <div class="modal-panel">
        <div class="modal-header">
          <div>
            <h2 class="modal-title" id="modal-title-text">Book Studio Inspection</h2>
            <p class="modal-subtitle">Reserve a paint-depth audit for your vehicle.</p>
          </div>
          <button type="button" class="modal-close" id="modal-close-btn" aria-label="Close modal">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>

        <div class="config-summary-box">
          <div class="summary-cell">
            <span>Selected Finish</span>
            <strong id="modal-finish-val">Gloss Clear</strong>
          </div>
          <div class="summary-cell">
            <span>Coverage Zone</span>
            <strong id="modal-zone-val">Full Body</strong>
          </div>
        </div>

        <form class="form-grid" id="inspection-form">
          <div class="form-field">
            <label for="client-name">Full Name</label>
            <input id="client-name" type="text" required placeholder="e.g. Aarav Sharma" />
          </div>
          <div class="form-field">
            <label for="client-phone">Phone / WhatsApp</label>
            <input id="client-phone" type="tel" required placeholder="+91 98XXX XXXXX" />
          </div>
          <div class="form-field">
            <label for="client-car">Car Model</label>
            <input id="client-car" name="car_model" type="text" required placeholder="e.g. BMW M340i / Porsche 911 / Creta" />
          </div>
          <div class="form-field">
            <label for="client-date">Preferred Date</label>
            <input id="client-date" name="preferred_date" type="date" required />
          </div>
          <button type="submit" class="modal-submit-btn">Confirm Inspection Slot</button>
        </form>
      </div>
    </div>

    <!-- Confirmation Toast (hidden until real form submission) -->
    <div class="booking-toast" id="booking-toast" role="status" aria-live="polite" style="display:none;" hidden>
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#a3e635" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>
      <span id="booking-toast-text"></span>
    </div>
    <script>
    (function(){
      var form = document.getElementById('inspection-form');
      if (!form || form.dataset.akBound) return;
      form.dataset.akBound = '1';
      form.addEventListener('submit', function(e){
        e.preventDefault();
        var name = (document.getElementById('client-name') || {}).value || '';
        var phone = (document.getElementById('client-phone') || {}).value || '';
        var car = (document.getElementById('client-car') || {}).value || '';
        var date = (document.getElementById('client-date') || {}).value || '';
        var finish = (document.getElementById('modal-finish-val') || {}).textContent || 'Gloss Clear';
        var zone = (document.getElementById('modal-zone-val') || {}).textContent || 'Full Body';
        var toast = document.getElementById('booking-toast');
        var toastText = document.getElementById('booking-toast-text');
        if (!name.trim() || !phone.trim() || !car.trim()) return;
        try {
          fetch('<?php echo esc_url_raw( rest_url( 'ak/v1/lead' ) ); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name: name, phone: phone, car_model: car, date: date, finish: finish, zone: zone, source: 'hero_inspection_modal' })
          }).catch(function(){});
        } catch(err) {}
        if (toast && toastText) {
          toastText.textContent = 'Inspection request sent for ' + car + '! Redirecting to WhatsApp...';
          toast.removeAttribute('hidden');
          toast.style.display = 'flex';
        }
        var msg = 'Hi AK PPF Shield, I want to book a studio inspection:\nName: ' + name + '\nPhone: ' + phone + '\nCar Model: ' + car + '\nFinish: ' + finish + '\nZone: ' + zone + '\nPreferred Date: ' + date;
        window.open('https://wa.me/918905759381?text=' + encodeURIComponent(msg), '_blank', 'noopener');
      });
    })();
    </script>
  </section>
