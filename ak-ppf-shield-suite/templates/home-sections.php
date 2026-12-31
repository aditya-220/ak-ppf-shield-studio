<?php
/**
 * Editable Studio Sections rendered below [ak_vanta_hero] on Home.
 * Clean, crisp, fast Inter typography — zero bloat, deep-links to Aero Drift stage.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$s            = AK_PPF_Settings::get();
$services     = array_values( $s['services'] );
$services_url = home_url( '/services/' );
$payment_url  = home_url( '/payment/' );
$matte_img    = $services[0]['img'] ?? content_url( '/themes/ak-ppf-shield/assets/images/archive/06-porsche-stealth.jpg' );
$gloss_img    = $services[1]['img'] ?? content_url( '/themes/ak-ppf-shield/assets/images/archive/01-ferrari-ppf.jpg' );
?>
<div id="ak-studio-sections" class="akh-wrap">

  <!-- Section 2: Trust & Specs Strip -->
  <section class="akh-trust" aria-label="Studio protection specifications">
    <div class="akh-in akh-trust-grid">
      <div><strong>200μm TPU</strong><span>Self-Healing Aliphatic Film</span></div>
      <div><strong>9H / 10H</strong><span>IR-Cured Ceramic Shield</span></div>
      <div><strong>ISO Clean Bay</strong><span>Dust-Controlled Jaipur Studio</span></div>
      <div><strong>10-Year</strong><span>Registered Warranty Guarantee</span></div>
    </div>
  </section>

  <!-- Section 3: All 8 Services Grid -->
  <section class="akh-sec">
    <div class="akh-in">
      <div class="akh-head">
        <span class="akh-eye">PRECISION PROTECTION SUITE</span>
        <h2>Eight Disciplines. One Luxury Studio.</h2>
        <p>Every service uses genuine materials, dust-controlled hexagonal lighting bays, and transparent INR pricing. Select any card to launch it in our interactive service selector.</p>
      </div>
      <div class="akh-bento">
        <?php foreach ( $services as $i => $svc ) : ?>
          <a href="<?php echo esc_url( add_query_arg( 'service', $svc['id'], $services_url ) ); ?>" class="akh-card<?php echo $i === 0 ? ' is-wide' : ''; ?>">
            <img src="<?php echo esc_url( $svc['img'] ); ?>" alt="<?php echo esc_attr( $svc['name'] . ' — ' . $svc['subtitle'] . ' at AK PPF Shield Jaipur' ); ?>" loading="lazy" />
            <div class="akh-card-scrim"></div>
            <div class="akh-card-meta">
              <span class="akh-num"><?php echo esc_html( $svc['num'] ); ?></span>
              <h3><?php echo esc_html( $svc['name'] ); ?></h3>
              <p><?php echo esc_html( $svc['subtitle'] ); ?></p>
              <strong>From ₹<?php echo esc_html( number_format( intval( $svc['price'] ) ) ); ?></strong>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Section 4: Real Three.js 3D Interactive Shield Lab -->
  <section class="akh-sec akh-alt" id="shield-lab">
    <div class="akh-in akh-lab-grid">
      <div class="akh-lab-copy">
        <span class="akh-eye">THREE.JS 3D INTERACTIVE LAB</span>
        <h2>Sculpted 3D Hood Self-Healing Test</h2>
        <p>Drag your cursor or finger directly across the curved metallic car hood to create fine swirl micro-scratches under our studio hexagonal LED reflections. Trigger the 60°C heat gun wave to watch elastomeric 200μm TPU restore mirror clarity in real time.</p>
        <div class="akh-hud-row">
          <div class="akh-hud-box">
            <small>SURFACE STATUS</small>
            <strong id="akh-gloss-hud">100% MIRROR GLOSS</strong>
          </div>
          <div class="akh-hud-box">
            <small>PANEL TEMP</small>
            <strong id="akh-temp-hud">24°C</strong>
          </div>
        </div>
        <div class="akh-lab-btns">
          <button type="button" class="akh-btn" id="akh-heat-btn">Activate Heat Gun (60°C)</button>
          <button type="button" class="akh-btn-ghost" id="akh-reset-lab">Reset Hood</button>
        </div>
      </div>

      <div class="akh-lab-stage" id="akh-lab-stage">
        <div id="akh-three-mount" aria-label="Interactive 3D metallic car hood"></div>
        <canvas id="akh-scratch-canvas" width="640" height="360" hidden></canvas>
        <div class="akh-heat-wave" id="akh-heat-wave" aria-hidden="true"></div>
        <span class="akh-lab-hint">Drag across the 3D hood to draw micro-scratches</span>
      </div>
    </div>
  </section>

  <!-- Section 5: Gloss vs Matte Comparison Slider -->
  <section class="akh-sec">
    <div class="akh-in">
      <div class="akh-head">
        <span class="akh-eye">FINISH COMPARISON</span>
        <h2>Mirror Gloss vs. Stealth Matte PPF</h2>
        <p>Drag the divider to compare liquid-glass gloss depth against satin stealth protection.</p>
      </div>
      <div class="akh-ba" id="akh-ba" style="--sp:50%;">
        <img src="<?php echo esc_url( $gloss_img ); ?>" alt="Mirror Gloss Self-Healing PPF finish at AK PPF Shield Jaipur" class="akh-ba-after" loading="lazy" />
        <div class="akh-ba-mask">
          <img src="<?php echo esc_url( $matte_img ); ?>" alt="Stealth Matte Self-Healing PPF finish at AK PPF Shield Jaipur" loading="lazy" />
        </div>
        <span class="akh-ba-tag l">STEALTH MATTE</span>
        <span class="akh-ba-tag r">MIRROR GLOSS</span>
        <div class="akh-ba-handle" id="akh-ba-handle"><i></i></div>
      </div>
    </div>
  </section>

  <!-- Section 6: 3-Step Studio Process + Reviews + Final CTA -->
  <section class="akh-sec akh-alt">
    <div class="akh-in">
      <div class="akh-head">
        <span class="akh-eye">HOW WE WORK</span>
        <h2>Precision Studio Protocol</h2>
      </div>
      <div class="akh-steps">
        <article class="akh-step"><span>01</span><h3>Inspect &amp; Decontaminate</h3><p>High-Tech Snow Foam Jet Wash, digital micron thickness reading across every panel, and 2-stage paint correction.</p></article>
        <article class="akh-step"><span>02</span><h3>Dust-Controlled Install</h3><p>Precision computer-plotted Self-Healing PPF, IR-cured 9H/10H Ceramic Shield, and bubble-free Scratch-Free Screen Protector installation.</p></article>
        <article class="akh-step"><span>03</span><h3>Cure, Audit &amp; Warranty</h3><p>Thermal edge-sealing, CRI daylight quality check, and registered digital warranty documentation upon delivery.</p></article>
      </div>

      <div class="akh-reviews">
        <article class="akh-rev"><p>“Invisible wrapped edges on my Porsche 911 — dust slides right off after a quick foam rinse. Best detailing bay in Jaipur.”</p><strong>Raghavendra Singh • Porsche 911</strong></article>
        <article class="akh-rev"><p>“Booked Matte Stealth PPF and curved infotainment screen guard together. Transparent pricing and spotless hexagonal bay.”</p><strong>Ankit Agrawal • Mercedes GLC</strong></article>
        <article class="akh-rev"><p>“Zero swirls, genuine OEM brake pads, and instant WhatsApp updates throughout the process. Feels genuinely luxury.”</p><strong>Meera Rathore • BMW X5</strong></article>
      </div>

      <div class="akh-cta">
        <div>
          <h3>Ready to Armor Your Vehicle?</h3>
          <p><?php echo esc_html( $s['address'] ); ?> • <?php echo esc_html( $s['hours'] ); ?></p>
        </div>
        <div class="akh-cta-btns">
          <a href="<?php echo esc_url( $services_url ); ?>" class="akh-btn">Explore Services →</a>
          <a href="<?php echo esc_url( $payment_url ); ?>" class="akh-btn-ghost">Checkout &amp; Payment</a>
        </div>
      </div>
    </div>
  </section>
</div>
<?php
if ( function_exists( 'ak_render_footer' ) ) {
    ak_render_footer();
}
