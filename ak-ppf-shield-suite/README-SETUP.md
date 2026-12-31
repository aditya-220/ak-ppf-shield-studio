# AK PPF Shield Suite — Setup Guide

## Included Modules (Zero Hero Video)
- **`[ak_vanta_hero]`** — Exact MotionSites **VANTA R 4-Step Car Configurator** (`Colours` → `Wheels` → `Interior` → `Finish`), pure HTML/CSS/Vanilla JS, canvas levels-clip & wheel caliper separation, zero video.
- **`[ak_falcon_signin]`** — Exact **Falcon Video Sign-In** (`1464×949`, CloudFront MP4, 3 responsive modes, WAAPI entrance) wired to real WordPress Auth (`/wp-json/ak-ppf/v1/auth-event`) + instant owner alerts.
- **`[ak_service_payment_stage]`** — Exact **Aero Drift MotionSites Engine** (`1440×900` `u`-unit scaling, Schibsted Grotesk, 15 animated `@property` themes, hexagon badges, X/Y/B console keys, Quadratic Bézier fly-to-bag) converted into **Mode 1: 8 Direct Services** and **Mode 2: 6 Animated Payment Methods** + Paid Consultation Tiers + Checkout Drawer.
- **`[ak_studio_home_sections]`** — Services Bento Grid (deep-links into Aero Drift), Before/After Gloss vs Matte slider, Interactive 60°C Self-Healing Heat-Gun Lab, 3-Step Studio Process, Stats Counter.

## Quick Setup
1. **Google Sheets Auto-Sync**:
   - Create a Google Sheet → `Extensions → Apps Script` → paste `google-apps-script.gs`.
   - Deploy as **Web app** (`Execute as: Me`, `Who has access: Anyone`).
   - Copy the `/exec` URL into **WP Admin → AK Shield Suite → Google Apps Script Webhook URL**.
2. **Edit Prices, Images & Alerts**:
   - Open **WP Admin → AK Shield Suite** to edit all 8 services (with Media Library uploaders), 3 Paid Consultation tiers, UPI ID, Razorpay Key ID, WhatsApp number, Owner Email, studio address, and hours.
3. **Elementor Import**:
   - Open **Elementor → Templates → Saved Templates → Import Templates** and import any JSON file inside `elementor-templates/` (`home.json`, `services.json`, `about-us.json`, `blog.json`, `contact.json`, `sign-in.json`).
   - For full-screen pages (`Home`, `Services`, `Sign In`), select **Template: AK PPF Shield — Full-Screen Canvas** in Page Attributes.
4. **Font Swap Note (Sign-In)**:
   - FreeSans / Eloquia proprietary font files were not hosted publicly; `Inter` and `Space Grotesk` substitute cleanly while retaining `font-variation-settings` and the exact pixel geometry.
