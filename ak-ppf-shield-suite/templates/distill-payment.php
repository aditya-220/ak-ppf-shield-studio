<?php
/**
 * AK PPF Shield — Module 4 Template: Distill Laser Scanner Payment Page (/payment/).
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
if ( function_exists( 'ak_render_navbar' ) ) {
    ak_render_navbar( 'payment' );
}
$methods = array(
    array( 'num' => '01', 'id' => 'upi',        'name' => 'UPI Express',              'badge' => '0% FEE',    'meta' => '0.4s verify',   'desc' => 'Instant GPay, PhonePe & Paytm dynamic QR checkout with zero transaction fee.' ),
    array( 'num' => '02', 'id' => 'card',       'name' => 'Credit & Debit Cards',     'badge' => 'NO-COST EMI','meta' => '256-bit SSL',  'desc' => 'Visa, Mastercard & RuPay cards secured with bank-grade encryption.' ),
    array( 'num' => '03', 'id' => 'razorpay',   'name' => 'Razorpay All-in-One',      'badge' => '99.9% OK',  'meta' => 'GST Invoice',   'desc' => 'Unified gateway supporting cards, UPI, wallets, net banking & PCI-DSS compliance.' ),
    array( 'num' => '04', 'id' => 'netbanking', 'name' => 'Direct Net Banking',       'badge' => '50+ BANKS', 'meta' => 'Direct Debit',  'desc' => 'HDFC, ICICI, SBI, Axis, Kotak and all major Indian banks supported.' ),
    array( 'num' => '05', 'id' => 'consult',    'name' => 'Paid Expert Consultation', 'badge' => '₹299+',     'meta' => 'Fee Adjusted',  'desc' => 'Video Check ₹299 · Thickness Audit ₹499 · Master PPF + Ceramic Plan ₹999.' ),
    array( 'num' => '06', 'id' => 'studio',     'name' => 'Pay at Studio',            'badge' => '₹0 ADVANCE','meta' => 'Jaipur Bay',    'desc' => 'Lock your bay slot today, inspect the film live, and pay comfortably on delivery.' ),
);
?>
<main id="ak-distill-root" class="dp-page">
  <section class="dp-hero">
    <div>
      <span class="dp-eye">SECURE CHECKOUT</span>
      <h1>Built for luxury. Verified in <em>milliseconds.</em></h1>
    </div>
    <div class="dp-hero-right">
      <p>Choose your preferred checkout rail on the live scanner below. Every booking syncs instantly to our Jaipur studio desk via Email, Google Sheets, and WhatsApp.</p>
      <div class="dp-hero-meta">
        <button type="button" class="dp-pay-btn" data-dp-open>Confirm &amp; Pay →</button>
        <span class="dp-bag-pill" id="dp-bag-pill">0 service(s) • ₹0</span>
      </div>
    </div>
  </section>

  <!-- Distill Laser Scanner Conveyor Stage -->
  <section class="dp-stage" id="dp-stage" aria-label="Interactive payment methods conveyor">
    <div class="dp-pill-counter" id="dp-pill-counter">UPI Express • 0% FEE • 0.4s verify</div>
    <div class="dp-code-clip"><div class="dp-belt" id="dp-belt-code"></div></div>
    <div class="dp-cards-clip"><div class="dp-belt" id="dp-belt-cards"></div></div>
    <canvas class="dp-fx" id="dp-fx" aria-hidden="true"></canvas>
    <div class="dp-scan" aria-hidden="true"></div>
  </section>

  <!-- Direct Tap Grid -->
  <section class="dp-grid-sec">
    <div class="dp-grid-head">
      <h2>All 6 Payment Options</h2>
      <span>Tap any option to open the instant checkout drawer</span>
    </div>
    <div class="dp-grid">
      <?php foreach ( $methods as $m ) : ?>
        <button type="button" class="dp-mini" data-dp-open data-dp-method="<?php echo esc_attr( $m['id'] ); ?>">
          <small><?php echo esc_html( $m['num'] . ' • ' . $m['badge'] ); ?></small>
          <strong><?php echo esc_html( $m['name'] ); ?></strong>
          <span><?php echo esc_html( $m['desc'] ); ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Click-to-Pay Checkout Drawer -->
  <div class="dp-drawer" id="dp-drawer" aria-hidden="true">
    <div class="dp-drawer-back" data-dp-close></div>
    <div class="dp-drawer-panel">
      <button type="button" class="dp-x" data-dp-close aria-label="Close checkout">×</button>
      <small style="font-family:'IBM Plex Mono',monospace;font-size:10.5px;letter-spacing:0.16em;color:#FF5A1F;">CHECKOUT &amp; DISPATCH</small>
      <h3>Confirm Your Booking</h3>
      <div class="dp-summary" id="dp-summary"></div>

      <form id="dp-form" novalidate>
        <div class="dp-field"><label for="dp-method-sel">Payment Method</label><select id="dp-method-sel"></select></div>
        <div class="dp-field"><label for="dp-consult-sel">Optional Consultation Add-on</label><select id="dp-consult-sel"></select></div>
        <div class="dp-field"><label for="dp-c-name">Full Name *</label><input id="dp-c-name" type="text" placeholder="Your full name" required /></div>
        <div class="dp-field"><label for="dp-c-phone">Phone Number (+91) *</label><input id="dp-c-phone" type="tel" placeholder="+91 98765 43210" required /></div>
        <div class="dp-field"><label for="dp-c-addr">Address</label><input id="dp-c-addr" type="text" placeholder="Street / Area / Landmark" /></div>
        <div class="dp-field"><label for="dp-c-city">India State / City</label><input id="dp-c-city" list="dp-india-cities" placeholder="Search city or state..." /><datalist id="dp-india-cities"></datalist></div>
        <button type="submit" class="dp-submit" id="dp-submit-btn">Confirm &amp; Pay</button>
      </form>
      <div class="dp-receipt" id="dp-receipt" hidden></div>
    </div>
  </div>
</main>
<?php
if ( function_exists( 'ak_render_footer' ) ) {
    ak_render_footer();
}
