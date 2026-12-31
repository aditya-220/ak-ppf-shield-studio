<?php
/**
 * Module 3 Template: Aero Drift Direct Service Selector & Payment Method Stage.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$brand = AK_PPF_Settings::opt( 'brand_name', 'AK PPF SHIELD' );
if ( function_exists( 'ak_render_navbar' ) ) {
    ak_render_navbar( 'services' );
}
?>
<div id="ak-aero-root" class="ae-root" data-theme="volt" data-mode="services">
  <!-- SVG Hexagon Symbol -->
  <svg width="0" height="0" style="position:absolute;" aria-hidden="true">
    <defs>
      <symbol id="ae-hexS" viewBox="0 0 100 112">
        <path d="M50 5 L93 30 L93 82 L50 107 L7 82 L7 30 Z" fill="none" stroke="var(--hexS)" stroke-width="8" stroke-linejoin="round"/>
      </symbol>
    </defs>
  </svg>

  <div class="ae-stage" id="ae-stage">
    <!-- Top Left: Account / Studio Badge + Loyalty + Gold Pill -->
    <div class="ae-acct ae-tl">
      <div class="ae-acct-hex">
        <svg viewBox="0 0 100 112"><use href="#ae-hexS"/></svg>
        <span>AK</span>
      </div>
      <div class="ae-acct-info">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ae-acct-name"><?php echo esc_html( $brand ); ?></a>
        <div class="ae-acct-row">
          <span class="ae-pts" id="ae-pts">2,400 PTS</span>
          <span class="ae-gold-pill">AK SHIELD VIP</span>
        </div>
      </div>
    </div>

    <!-- Top Right: Giant Pale Title + Feature Hex Rows -->
    <div class="ae-prod ae-tr">
      <div class="ae-mode-word" id="ae-mode-word">SERVICES</div>
      <div class="ae-head-row">
        <div class="ae-num-hex">
          <svg viewBox="0 0 100 112"><use href="#ae-hexS"/></svg>
          <span id="ae-item-num">01</span>
        </div>
        <div>
          <strong id="ae-item-title">Matte PPF</strong>
          <small id="ae-item-sub">Stealth Satin 200μm TPU</small>
        </div>
      </div>
      <div class="ae-feats" id="ae-feats">
        <div class="ae-feat"><svg viewBox="0 0 100 112"><use href="#ae-hexS"/></svg><span id="ae-f1">200μm TPU</span></div>
        <div class="ae-feat"><svg viewBox="0 0 100 112"><use href="#ae-hexS"/></svg><span id="ae-f2">Self-Healing</span></div>
        <div class="ae-feat"><svg viewBox="0 0 100 112"><use href="#ae-hexS"/></svg><span id="ae-f3">10-Yr Warranty</span></div>
      </div>
    </div>

    <!-- Center Giant Display Word (per-letter mask reveal) -->
    <div class="ae-giant ae-c" id="ae-giant" aria-live="polite"></div>

    <!-- Center Floating Visual (Service Photo OR 3D Payment Object) -->
    <div class="ae-shadow ae-c" id="ae-shadow" aria-hidden="true"></div>
    <div class="ae-shoeWrap ae-c" id="ae-shoeWrap">
      <div class="ae-shoeFloat" id="ae-shoeFloat">
        <div class="ae-visual" id="ae-visual-cur"></div>
        <div class="ae-visual ae-visual-old" id="ae-visual-old"></div>
      </div>
    </div>

    <!-- Bottom-Left Description -->
    <div class="ae-desc ae-bl">
      <p id="ae-desc-txt">Self-healing matte polyurethane armor transforming gloss paint into satin stealth finish with 10-year warranty.</p>
      <div class="ae-price-tag" id="ae-price-tag">₹94,999</div>
    </div>

    <!-- Selector Rail + Sliding White Select Pill -->
    <div class="ae-sel ae-c" id="ae-sel">
      <button type="button" class="ae-arrow ae-prev" id="ae-prev" aria-label="Previous item">‹</button>
      <div class="ae-rail-mask">
        <div class="ae-pill" id="ae-pill" aria-hidden="true"></div>
        <div class="ae-rail" id="ae-rail"></div>
      </div>
      <button type="button" class="ae-arrow ae-next" id="ae-next" aria-label="Next item">›</button>
    </div>

    <!-- Bottom-Center Milestone Progress Bar -->
    <div class="ae-ship ae-bc">
      <div class="ae-ship-hex">
        <svg viewBox="0 0 100 112"><use href="#ae-hexS"/></svg>
        <span>★</span>
      </div>
      <div class="ae-ship-meta">
        <div class="ae-ship-lbl" id="ae-ship-lbl">FREE STUDIO PICKUP: ₹0 / ₹25,000</div>
        <div class="ae-bar"><div class="ae-bar-fill" id="ae-bar-fill"><i class="ae-bar-cap"></i></div></div>
      </div>
    </div>

    <!-- Bottom-Right Console Action Keys (X / Y / B) -->
    <div class="ae-keys ae-br">
      <button type="button" class="ae-key" id="ae-key-x">
        <kbd>X</kbd><span>Book Consultation</span>
      </button>
      <button type="button" class="ae-key" id="ae-key-y">
        <kbd>Y</kbd><span id="ae-y-lbl">Payment (0)</span>
      </button>
      <button type="button" class="ae-key ae-key-b" id="ae-key-b">
        <kbd>B</kbd><span id="ae-b-lbl">Add Service</span>
        <em class="ae-bag-badge" id="ae-bag-badge">0</em>
      </button>
    </div>
  </div>

  <!-- Paid Expert Consultation Modal (Key X) -->
  <div class="ae-modal" id="ae-consult-modal" aria-hidden="true">
    <div class="ae-modal-back" data-ae-close></div>
    <div class="ae-modal-card">
      <button type="button" class="ae-x-close" data-ae-close>×</button>
      <small>EXPERT CONSULTATION TIERS</small>
      <h3>Book a Paint Inspection First</h3>
      <div class="ae-consult-list" id="ae-consult-list"></div>
    </div>
  </div>

  <!-- Quick Customer Details Slide-In Drawer (Final Payment Confirmation) -->
  <div class="ae-drawer" id="ae-drawer" aria-hidden="true">
    <div class="ae-drawer-back" data-ae-close></div>
    <div class="ae-drawer-panel">
      <button type="button" class="ae-x-close" data-ae-close>×</button>
      <small>CHECKOUT &amp; DISPATCH</small>
      <h3>Confirm Your Booking</h3>
      <div class="ae-bag-summary" id="ae-bag-summary"></div>

      <form id="ae-checkout-form" novalidate>
        <div class="ae-field">
          <label for="ae-c-name">Full Name *</label>
          <input id="ae-c-name" name="name" type="text" placeholder="Your full name" required />
        </div>
        <div class="ae-field">
          <label for="ae-c-phone">Phone Number (+91) *</label>
          <input id="ae-c-phone" name="phone" type="tel" placeholder="+91 98765 43210" required />
        </div>
        <div class="ae-field">
          <label for="ae-c-addr">Address</label>
          <input id="ae-c-addr" name="address" type="text" placeholder="Street / Area / Landmark" />
        </div>
        <div class="ae-field">
          <label for="ae-c-city">India State / City</label>
          <input id="ae-c-city" name="state_city" list="ae-india-cities" placeholder="Search city or state..." />
          <datalist id="ae-india-cities"></datalist>
        </div>
        <button type="submit" class="ae-confirm-btn" id="ae-confirm-btn">Confirm &amp; Pay</button>
      </form>

      <div class="ae-receipt" id="ae-receipt" hidden></div>
    </div>
  </div>
</div>
