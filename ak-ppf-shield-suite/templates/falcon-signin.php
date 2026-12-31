<?php
/**
 * Module 2 Template: Exact Falcon Video Sign-In + Real WP Auth & Owner Alerts.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$brand = AK_PPF_Settings::opt( 'brand_name', 'AK PPF SHIELD' );
$vid   = 'https://d8j0ntlcm91z4.cloudfront.net/user_38xzZboKViGWJOttwIXH07lWA1P/hf_20260813_052122_e77a27e6-17f1-4794-889b-3ceaa0e9e8cb.mp4';
?>
<div class="fl-wrap entry-pending mode-land" id="fl-wrap">
  <div class="fl-frame">

    <div class="fl-stage">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fl-badge-float" aria-label="Back to <?php echo esc_attr( $brand ); ?>">
        <svg class="fl-mini-shield" viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 2L4 5.2v6.1c0 4.9 3.3 9.4 8 10.7 4.7-1.3 8-5.8 8-10.7V5.2L12 2z" fill="none" stroke="#FFFFFF" stroke-width="1.9" stroke-linejoin="round"/>
          <path d="M12 4.3l5.7 2.3v4.6c0 3.7-2.3 7.2-5.7 8.4" fill="none" stroke="#E11D2E" stroke-width="1.35" stroke-linecap="round"/>
          <text x="12" y="14.3" text-anchor="middle" fill="#FFFFFF" font-family="Space Grotesk, Inter, sans-serif" font-size="6.4" font-weight="700" letter-spacing="0.04em">AK</text>
        </svg>
        <span><?php echo esc_html( $brand ); ?></span>
      </a>
      <video class="fl-video fl-video--tall" autoplay muted loop playsinline preload="auto" aria-hidden="true">
        <source src="<?php echo esc_url( $vid ); ?>" type="video/mp4">
      </video>
      <video class="fl-video fl-video--wide" autoplay muted loop playsinline preload="auto" aria-hidden="true">
        <source src="<?php echo esc_url( $vid ); ?>" type="video/mp4">
      </video>
    </div>

    <div class="fl-pane">
      <div class="fl-card" id="fl-card">
        <div class="fl-emblem-stage" data-fl-anim>
          <div class="fl-emblem-3d" id="fl-emblem-3d" role="img" aria-label="AK PPF Shield 3D Emblem">
            <div class="fl-em-base"></div>
            <div class="fl-em-glare" id="fl-em-glare"></div>
            <div class="fl-em-sweep" aria-hidden="true"></div>
            <div class="fl-em-shield" aria-hidden="true">
              <svg viewBox="0 0 40 44" fill="none">
                <defs>
                  <filter id="akRedGlow" x="-40%" y="-40%" width="180%" height="180%">
                    <feDropShadow dx="0" dy="0" stdDeviation="1.4" flood-color="#E11D2E" flood-opacity="0.85"/>
                  </filter>
                </defs>
                <path d="M20 2.5L5.5 8.2v11.1c0 9.6 6.2 18.2 14.5 21.2 8.3-3 14.5-11.6 14.5-21.2V8.2L20 2.5z" stroke="#E11D2E" stroke-width="1.8" stroke-linejoin="round" filter="url(#akRedGlow)"/>
                <path d="M20 4.6L7.5 9.5v9.8c0 8.2 5.2 15.6 12.5 18.3 7.3-2.7 12.5-10.1 12.5-18.3V9.5L20 4.6z" stroke="#FFFFFF" stroke-width="1.7" stroke-linejoin="round"/>
              </svg>
            </div>
            <div class="fl-em-mono" aria-hidden="true">AK</div>
          </div>
        </div>

        <h1 class="fl-h1" id="fl-h1" data-fl-anim>Welcome Back</h1>
        <p class="fl-sub" id="fl-sub" data-fl-anim>Sign in to access your AK PPF Shield garage, warranty &amp; bookings.</p>

        <form id="fl-form" novalidate data-fl-anim>
          <div class="fl-field fl-name-field">
            <input type="text" class="fl-input" id="fl-name" name="name" placeholder="Full Name" autocomplete="name">
          </div>
          <div class="fl-field">
            <input type="email" class="fl-input" id="fl-email" name="email" placeholder="Email address" autocomplete="email" required>
          </div>
          <div class="fl-field">
            <input type="password" class="fl-input fl-input--pw" id="fl-password" name="password" placeholder="Password" autocomplete="current-password" required>
          </div>
          <button type="submit" class="fl-login-btn" id="loginBtn">
            <span id="fl-btn-lbl">Log In</span>
            <svg width="20" height="20" viewBox="0 0 22 22" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 11h14M12 5l6 6-6 6"/>
            </svg>
          </button>
        </form>

        <div class="fl-or" data-fl-anim>
          <span class="fl-or-l"></span>
          <span>or</span>
          <span class="fl-or-r"></span>
        </div>

        <button type="button" class="fl-google-btn" id="gBtn" data-fl-anim>
          <svg width="19" height="19" viewBox="0 0 48 48" aria-hidden="true">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
          </svg>
          <span>Continue with Google</span>
        </button>

        <form id="fl-gmail-panel" class="fl-gmail-panel" novalidate hidden>
          <div class="fl-gmail-head">
            <span>Quick Gmail Access</span>
            <button type="button" id="fl-gmail-cancel" class="fl-gmail-cancel" aria-label="Close">×</button>
          </div>
          <div class="fl-field">
            <input type="text" class="fl-input" id="fl-gmail-name" placeholder="Full Name" autocomplete="name">
          </div>
          <div class="fl-field">
            <input type="email" class="fl-input" id="fl-gmail-email" placeholder="yourname@gmail.com" autocomplete="email" required>
          </div>
          <button type="submit" class="fl-login-btn fl-gmail-submit" id="fl-gmail-btn">
            <span id="fl-gmail-lbl">Continue to Studio</span>
            <svg width="18" height="18" viewBox="0 0 22 22" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 11h14M12 5l6 6-6 6"/>
            </svg>
          </button>
        </form>

        <p class="fl-msg" id="fl-msg" role="alert"></p>

        <div class="fl-bottom" id="bottom" data-fl-anim>
          <span id="fl-bottom-txt">New to AK PPF Shield?</span>
          <a href="#" id="fl-toggle-mode">Start Free</a>
        </div>

        <p class="fl-studio-foot" data-fl-anim>JAIPUR LUXURY DETAILING STUDIO &middot; 200&mu;m SELF-HEALING PPF &middot; 9H CERAMIC</p>
      </div>
    </div>

  </div>
</div>
