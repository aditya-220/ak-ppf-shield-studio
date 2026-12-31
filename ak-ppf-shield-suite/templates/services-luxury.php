<?php
/**
 * AK PPF Shield v4.0.0 — Daylight Luxury Services Configurator Lab (/services/).
 * Theme: Warm Alabaster #F5F2EB | Warm Pearl #FFFFFF | 1 Flagship Obsidian #111318 + Gold #DFC07D
 * Replaces old blank 873px #ak-aero-root, olive band, and clipped watermarks.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
if ( function_exists( 'ak_render_navbar' ) ) {
    ak_render_navbar( 'services' );
}
$up = content_url( '/uploads/2026/12/' );
$services = array(
    array(
        'id' => 'gloss-ppf', 'name' => '200um Gloss Clear PPF', 'tag' => 'FLAGSHIP ARMOR', 'featured' => true,
        'img' => $up . 'ak-01-ferrari-ppf.webp',
        'p_sedan' => 89999, 'p_suv' => 114999, 'p_super' => 164999,
        'specs' => array( '200um Aliphatic Self-Healing TPU', '10-Year Anti-Yellowing Warranty', 'Wrapped Edges + IR Thermal Seal' ),
    ),
    array(
        'id' => 'matte-ppf', 'name' => 'Stealth Satin Matte PPF', 'tag' => 'SATIN CONVERSION', 'featured' => false,
        'img' => $up . 'ak-06-porsche-stealth.webp',
        'p_sedan' => 94999, 'p_suv' => 119999, 'p_super' => 174999,
        'specs' => array( 'Bespoke Satin Stealth Finish', 'Hides Jaipur Dust & Fine Streaks', '10-Year Registered Studio Warranty' ),
    ),
    array(
        'id' => 'ceramic-shield', 'name' => '9H / 10H Ceramic Shield', 'tag' => 'HYDROPHOBIC NANO', 'featured' => false,
        'img' => $up . 'ak-04-ceramic-amg.webp',
        'p_sedan' => 19999, 'p_suv' => 24999, 'p_super' => 34999,
        'specs' => array( '118° Extreme Water Contact Angle', 'IR-Cured Dual Layer SiO2 Bond', 'Up to 5-Year Gloss Warranty' ),
    ),
    array(
        'id' => 'interior-guard', 'name' => 'Curved Display & Interior Guard', 'tag' => 'COCKPIT SHIELD', 'featured' => false,
        'img' => $up . 'ak-10-bmw-screen.webp',
        'p_sedan' => 6999, 'p_suv' => 8999, 'p_super' => 14999,
        'specs' => array( '9H Anti-Glare Infotainment Film', 'Piano-Black & Carbon Console TPU', 'Merino Leather UV Hydrophobic Care' ),
    ),
    array(
        'id' => 'foam-wash', 'name' => 'High-Tech Snow Foam Detailing', 'tag' => 'ZERO-SWIRL WASH', 'featured' => false,
        'img' => $up . 'ak-07-foam-cannon.webp',
        'p_sedan' => 3499, 'p_suv' => 4499, 'p_super' => 6999,
        'specs' => array( 'pH-Neutral Snow Foam Cannon', '0 PPM Spot-Free Reverse Osmosis Rinse', 'Safe for PPF & Ceramic Topcoats' ),
    ),
    array(
        'id' => 'oem-care', 'name' => 'OEM Parts & Diagnostics', 'tag' => 'MECHANICAL CARE', 'featured' => false,
        'img' => $up . 'ak-12-oem-parts.webp',
        'p_sedan' => 4999, 'p_suv' => 6499, 'p_super' => 11999,
        'specs' => array( 'VIN-Matched Genuine OEM Components', 'Digital OBD ECU Health Check', 'Synthetic Oil & Brake Inspection' ),
    ),
);
?>
<main id="ak-srv-lab" class="aks-page">
  <!-- 1. COMPACT EDITORIAL HERO + VEHICLE SEGMENT SWITCHER -->
  <section class="aks-hero">
    <div class="aks-in">
      <div class="aks-hero-top" data-ak-reveal="up">
        <span class="ak-eyebrow aks-eyebrow-gold">PRECISION PROTECTION LAB</span>
        <h1 class="ak-h1-lock">Protection Packages</h1>
        <p class="ak-body-lock aks-sub">Select your vehicle class to preview transparent INR pricing across all 6 studio-grade protection services in Jaipur.</p>
      </div>

      <div class="aks-seg-wrap" role="tablist" aria-label="Vehicle segment">
        <div class="aks-seg-pill" id="aks-seg-pill" aria-hidden="true"></div>
        <button type="button" class="aks-seg-btn is-on" data-seg="sedan" role="tab" aria-selected="true">Sedan</button>
        <button type="button" class="aks-seg-btn" data-seg="suv" role="tab" aria-selected="false">SUV</button>
        <button type="button" class="aks-seg-btn" data-seg="super" role="tab" aria-selected="false">Luxury Supercar</button>
      </div>
    </div>
  </section>

  <!-- 2. ALL 6 FULL SERVICE CARDS (ZERO HALF-SHOWN CARDS) -->
  <section class="aks-cards-sec">
    <div class="aks-in">
      <div class="aks-grid" data-ak-stagger>
        <?php foreach ( $services as $sv ) : ?>
          <article class="aks-card <?php echo $sv['featured'] ? 'is-flagship' : ''; ?>" data-ak-spot data-id="<?php echo esc_attr( $sv['id'] ); ?>" data-name="<?php echo esc_attr( $sv['name'] ); ?>" data-p-sedan="<?php echo intval( $sv['p_sedan'] ); ?>" data-p-suv="<?php echo intval( $sv['p_suv'] ); ?>" data-p-super="<?php echo intval( $sv['p_super'] ); ?>">
            <div class="aks-card-img">
              <img src="<?php echo esc_url( $sv['img'] ); ?>" alt="<?php echo esc_attr( $sv['name'] ); ?> — AK PPF Shield Jaipur" loading="lazy" />
              <span class="aks-badge"><?php echo esc_html( $sv['tag'] ); ?></span>
            </div>
            <div class="aks-card-body">
              <h3 class="ak-h3-lock"><?php echo esc_html( $sv['name'] ); ?></h3>
              <ul class="aks-specs">
                <?php foreach ( $sv['specs'] as $sp ) : ?>
                  <li><?php echo esc_html( $sp ); ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="aks-card-foot">
                <div>
                  <small>Starting Price</small>
                  <div class="ak-price-lock aks-price-val" data-price="<?php echo intval( $sv['p_sedan'] ); ?>">&#8377;<?php echo esc_html( number_format_i18n( $sv['p_sedan'] ) ); ?></div>
                </div>
                <button type="button" class="aks-add-btn" data-ak-mag data-aks-add="<?php echo esc_attr( $sv['id'] ); ?>">Add to Quote</button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php echo do_shortcode( '[ak_ppf_visualizer]' ); ?>

  <!-- 3. PPF VS CERAMIC INTERACTIVE COMPARISON MATRIX (#0C0D11 DARK BAND) -->
  <section class="aks-matrix-sec">
    <div class="aks-in">
      <div class="aks-matrix-head" data-ak-reveal="up">
        <span class="ak-eyebrow aks-gold-hi">SIDE-BY-SIDE SPEC AUDIT</span>
        <h2 class="ak-h2-lock">Self-Healing PPF vs Ceramic Shield</h2>
      </div>
      <div class="aks-matrix" data-ak-stagger>
        <div class="aks-mrow">
          <div class="aks-mlbl"><strong>Rock Chip &amp; Gravel Armor</strong><span>200&mu;m physical TPU impact barrier</span></div>
          <div class="aks-mbar"><span>PPF</span><div class="aks-track"><i style="--w:98%"></i></div><b>98%</b></div>
          <div class="aks-mbar is-cer"><span>Ceramic</span><div class="aks-track"><i style="--w:22%"></i></div><b>22%</b></div>
        </div>
        <div class="aks-mrow">
          <div class="aks-mlbl"><strong>Thermal Self-Healing</strong><span>Erases swirls automatically at 60&deg;C</span></div>
          <div class="aks-mbar"><span>PPF</span><div class="aks-track"><i style="--w:96%"></i></div><b>96%</b></div>
          <div class="aks-mbar is-cer"><span>Ceramic</span><div class="aks-track"><i style="--w:10%"></i></div><b>10%</b></div>
        </div>
        <div class="aks-mrow">
          <div class="aks-mlbl"><strong>Hydrophobic Beading</strong><span>Rain, mud &amp; grime release angle</span></div>
          <div class="aks-mbar"><span>PPF</span><div class="aks-track"><i style="--w:88%"></i></div><b>88%</b></div>
          <div class="aks-mbar is-cer"><span>Ceramic</span><div class="aks-track"><i style="--w:99%"></i></div><b>99%</b></div>
        </div>
        <div class="aks-mrow">
          <div class="aks-mlbl"><strong>UV &amp; Chemical Resistance</strong><span>Blocks fading, acid rain &amp; oxidation</span></div>
          <div class="aks-mbar"><span>PPF</span><div class="aks-track"><i style="--w:94%"></i></div><b>94%</b></div>
          <div class="aks-mbar is-cer"><span>Ceramic</span><div class="aks-track"><i style="--w:92%"></i></div><b>92%</b></div>
        </div>
        <div class="aks-mrow">
          <div class="aks-mlbl"><strong>Expected Lifespan</strong><span>Registered warranty coverage</span></div>
          <div class="aks-mbar"><span>PPF</span><div class="aks-track"><i style="--w:100%"></i></div><b>10 Yrs</b></div>
          <div class="aks-mbar is-cer"><span>Ceramic</span><div class="aks-track"><i style="--w:55%"></i></div><b>5 Yrs</b></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. ANIMATED INSTANT QUOTE & SLOT BOOKING FORM -->
  <section class="aks-quote-sec" id="aks-quote">
    <div class="aks-in aks-quote-grid">
      <div data-ak-reveal="up">
        <span class="ak-eyebrow aks-eyebrow-gold">LIVE ESTIMATOR &amp; BOOKING</span>
        <h2 class="ak-h2-lock">Build Your Custom Quote</h2>
        <p class="ak-body-lock aks-sub">Tap services to calculate your live INR estimate and reserve a Jaipur inspection bay. Zero advance required.</p>
        <div class="aks-pill-group" id="aks-pill-group">
          <?php foreach ( $services as $sv ) : ?>
            <button type="button" class="aks-qp" data-qp="<?php echo esc_attr( $sv['id'] ); ?>"><?php echo esc_html( $sv['name'] ); ?></button>
          <?php endforeach; ?>
        </div>
        <div class="aks-est-box">
          <span>Estimated Package Total (<em id="aks-est-seg">Sedan</em>)</span>
          <strong class="ak-price-lock" id="aks-est-total">&#8377;0</strong>
        </div>
      </div>

      <div class="aks-form-card">
        <form id="aks-booking-form" novalidate>
          <div class="aks-fl">
            <input type="text" id="aks-name" placeholder=" " required />
            <label for="aks-name">Full Name *</label>
            <i class="aks-laser"></i>
          </div>
          <div class="aks-fl">
            <input type="tel" id="aks-phone" placeholder=" " required />
            <label for="aks-phone">Phone / WhatsApp (+91) *</label>
            <i class="aks-laser"></i>
          </div>
          <div class="aks-fl">
            <input type="text" id="aks-car" placeholder=" " />
            <label for="aks-car">Car Make &amp; Model (e.g., BMW M4, Defender)</label>
            <i class="aks-laser"></i>
          </div>
          <div class="aks-fl">
            <input type="text" id="aks-city" value="Jaipur, Rajasthan" placeholder=" " />
            <label for="aks-city">City &amp; Area</label>
            <i class="aks-laser"></i>
          </div>
          <button type="submit" class="aks-submit-btn" id="aks-submit-btn">
            <span>Lock Quote &amp; Inspection Slot</span>
          </button>
        </form>
        <div class="aks-verified" id="aks-verified" hidden>
          <div class="aks-check-ring" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>
          </div>
          <h3>Shield-Verified Booking Confirmed</h3>
          <p id="aks-verified-msg">Our Jaipur specialist will confirm your bay slot shortly.</p>
          <a id="aks-verified-wa" href="#" target="_blank" rel="noopener">Open WhatsApp Confirmation</a>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. ANIMATED FAQ ACCORDION -->
  <section class="aks-faq-sec">
    <div class="aks-in">
      <div class="aks-faq-head" data-ak-reveal="up">
        <span class="ak-eyebrow aks-eyebrow-gold">FAQ</span>
        <h2 class="ak-h2-lock">Service Questions Answered</h2>
      </div>
      <div class="aks-faq-list" data-ak-stagger>
        <details class="aks-faq" open>
          <summary><span>Can I combine Front PPF with 9H/10H Ceramic Shield?</span><i></i></summary>
          <p>Yes — Front-End 200&mu;m PPF paired with full-body 9H/10H Ceramic Shield is our most popular value package for Jaipur highways.</p>
        </details>
        <details class="aks-faq">
          <summary><span>Will Matte PPF damage original factory gloss paint on removal?</span><i></i></summary>
          <p>No — aliphatic TPU adhesives peel cleanly with controlled heat, revealing untouched factory clear coat underneath.</p>
        </details>
        <details class="aks-faq">
          <summary><span>Do you support No-Cost EMI and UPI?</span><i></i></summary>
          <p>Yes — visit our Payment Scanner page for UPI Express (0% fee), Cards, Razorpay EMI, Net Banking, or Pay at Studio.</p>
        </details>
      </div>
    </div>
  </section>
</main>
<?php
if ( function_exists( 'ak_render_footer' ) ) {
    ak_render_footer();
}
