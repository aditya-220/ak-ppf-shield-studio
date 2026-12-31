<?php
/**
 * AK PPF Shield v4.0.0 — Flagship Alternating Dark/Light Showroom Homepage.
 * Top: 2K BMW M4 Competition V8 Scroll Cinema ([ak_bmw_m4_showcase])
 * Alternating: #08080A Obsidian <-> #F6F4EF Alabaster Ivory <-> #131419 Graphite
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
if ( function_exists( 'ak_render_navbar' ) ) {
    ak_render_navbar( 'home' );
}
$s  = AK_PPF_Settings::get();
$wa = preg_replace( '/\D+/', '', $s['whatsapp_number'] );
$wa_href = 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'Hi AK PPF Shield, I want to book a free PPF inspection in Jaipur.' );
$st = AK_SUITE_URL . 'assets/studio/';
?>
<main id="ak-home-v4" class="akh-page">
  <!-- 1. TOP HERO — 2K BMW M4 V8 SCROLL CINEMA (VERBATIM) -->
  <?php echo do_shortcode( '[ak_bmw_m4_showcase]' ); ?>

  <!-- 2. TRUST & STATS BAND (#F6F4EF Alabaster Ivory Light Breather) -->
  <section class="akh-band-ivory akh-stats-sec">
    <div class="akh-in">
      <div class="akh-stats-grid" data-ak-stagger>
        <div class="akh-stat">
          <div class="akh-stat-num"><span data-ak-count="200" data-ak-suffix="&mu;m">200&mu;m</span></div>
          <p>Aliphatic TPU Film Thickness</p>
        </div>
        <div class="akh-stat">
          <div class="akh-stat-num"><span data-ak-count="10" data-ak-suffix="-Yr">10-Yr</span></div>
          <p>Anti-Yellowing Warranty</p>
        </div>
        <div class="akh-stat">
          <div class="akh-stat-num"><span data-ak-count="500" data-ak-suffix="+">500+</span></div>
          <p>Luxury Cars Protected</p>
        </div>
        <div class="akh-stat">
          <div class="akh-stat-num"><span data-ak-count="100" data-ak-suffix="%">100%</span></div>
          <p>Dust-Free Jaipur Studio Bay</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. WHY 200µm ALIPHATIC TPU / PROTECTION LAB (#131419 Forged Graphite) -->
  <section class="akh-band-graphite akh-lab-sec">
    <div class="akh-in">
      <div class="akh-sec-head" data-ak-reveal="up">
        <span class="ak-eyebrow akh-gold">ENGINEERED PROTECTION</span>
        <h2 class="ak-h2-lock akh-light">WHY 200&mu;m ALIPHATIC TPU</h2>
        <p class="ak-body-lock akh-muted-d">Precision-milled optical polyurethane built to absorb highway stone chips, swirl marks, and Jaipur UV heat without clouding or orange peel.</p>
      </div>
      <div class="akh-lab-grid" data-ak-stagger>
        <article class="akh-lab-card" data-ak-spot>
          <span class="akh-lab-idx">01</span>
          <h3 class="ak-h3-lock">Self-Healing Topcoat</h3>
          <p>Elastomeric heat-reactive clear coat closes fine swirl marks and wash haze automatically in sunlight or warm water at 60&deg;C.</p>
        </article>
        <article class="akh-lab-card" data-ak-spot>
          <span class="akh-lab-idx">02</span>
          <h3 class="ak-h3-lock">115&deg; Hydrophobic Barrier</h3>
          <p>Nano-ceramic infused surface sheets rainwater, road grime, tar, and bird droppings cleanly for effortless foam maintenance.</p>
        </article>
        <article class="akh-lab-card" data-ak-spot>
          <span class="akh-lab-idx">03</span>
          <h3 class="ak-h3-lock">Zero-Orange-Peel Clarity</h3>
          <p>Optically pure non-yellowing adhesive deepens metallic flake and mirror gloss with computer-plotted wrapped edges.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- 4. 4-STEP STUDIO PROCESS (#F6F4EF Alabaster Ivory + Scroll-Drawn 24K Gold Line) -->
  <section class="akh-band-ivory akh-proc-sec">
    <div class="akh-in">
      <div class="akh-sec-head" data-ak-reveal="up">
        <span class="ak-eyebrow akh-gold-d">JAIPUR STUDIO CRAFT</span>
        <h2 class="ak-h2-lock akh-dark">Our 4-Step Studio Process</h2>
        <p class="ak-body-lock akh-muted-l">Every vehicle completes a controlled four-stage workflow inside our 6500K hexagonal LED clean bays.</p>
      </div>
      <div class="akh-proc-wrap" id="ak-proc-grid">
        <div class="akh-proc-line" aria-hidden="true"><span id="ak-proc-line-fill"></span></div>
        <div class="akh-proc-grid" data-ak-stagger>
          <article class="akh-proc-card">
            <span class="akh-proc-step">01</span>
            <h3 class="ak-h3-lock">Decontamination</h3>
            <p>pH-neutral snow foam pre-wash, iron fallout removal, clay-bar treatment, and 0 PPM spot-free rinse.</p>
          </article>
          <article class="akh-proc-card">
            <span class="akh-proc-step">02</span>
            <h3 class="ak-h3-lock">Paint Correction</h3>
            <p>Digital micron thickness mapping followed by multi-stage rotary/DA polish to erase swirls and holograms.</p>
          </article>
          <article class="akh-proc-card">
            <span class="akh-proc-step">03</span>
            <h3 class="ak-h3-lock">Dust-Free PPF Install</h3>
            <p>Two-technician precision install using computer-plotted patterns, tack solutions, and wrapped edges.</p>
          </article>
          <article class="akh-proc-card">
            <span class="akh-proc-step">04</span>
            <h3 class="ak-h3-lock">IR Thermal Curing</h3>
            <p>Short-wave infrared edge locking, CRI lighting audit, and registered digital warranty handover.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. FEATURED PROTECTION SERVICES (#0C0D11 Dark Showcase) -->
  <section class="akh-band-obsidian akh-svc-sec">
    <div class="akh-in">
      <div class="akh-sec-head-row" data-ak-reveal="up">
        <div>
          <span class="ak-eyebrow akh-gold">STUDIO PACKAGES</span>
          <h2 class="ak-h2-lock akh-light">Signature Protection Packages</h2>
        </div>
        <a href="<?php echo esc_url( home_url( '/services/' ) ); ?>" class="akh-btn-outline-gold" data-ak-mag>Compare All Packages &rarr;</a>
      </div>
      <div class="akh-svc-grid" data-ak-stagger>
        <a href="<?php echo esc_url( home_url( '/services/gloss-ppf/' ) ); ?>" class="akh-svc-card" data-ak-spot>
          <div class="akh-svc-media" data-ak-parallax><img src="<?php echo esc_url( $st . 'bmw-740d-gloss-ppf.webp' ); ?>" alt="BMW 740d — 200um Mirror Gloss PPF" loading="lazy" /></div>
          <div class="akh-svc-body"><h3 class="ak-h3-lock">200&mu;m Gloss Clear PPF</h3><p>Liquid-glass invisible armor with wrapped edges &amp; 10-year warranty.</p><span>From &#8377;89,999</span></div>
        </a>
        <a href="<?php echo esc_url( home_url( '/services/matte-ppf/' ) ); ?>" class="akh-svc-card" data-ak-spot>
          <div class="akh-svc-media" data-ak-parallax><img src="<?php echo esc_url( $st . 'bmw-m340i-stealth-matte-ppf.webp' ); ?>" alt="BMW M340i — Stealth Satin Matte PPF" loading="lazy" /></div>
          <div class="akh-svc-body"><h3 class="ak-h3-lock">Stealth Satin Matte PPF</h3><p>Satin conversion finish that hides light Jaipur dust effortlessly.</p><span>From &#8377;94,999</span></div>
        </a>
        <a href="<?php echo esc_url( home_url( '/services/ceramic-shield-10h/' ) ); ?>" class="akh-svc-card" data-ak-spot>
          <div class="akh-svc-media" data-ak-parallax><img src="<?php echo esc_url( $st . 'maybach-gls600-ceramic.webp' ); ?>" alt="Mercedes-Maybach GLS 600 — Two-Tone 9H Ceramic" loading="lazy" /></div>
          <div class="akh-svc-body"><h3 class="ak-h3-lock">9H / 10H Ceramic Shield</h3><p>IR-cured SiO2 nano-matrix for intense gloss and easy washing.</p><span>From &#8377;19,999</span></div>
        </a>
      </div>
    </div>
  </section>

  <!-- 5B. INTERACTIVE INSTANT PPF & CERAMIC PRICE ESTIMATOR -->
  <section class="akh-band-graphite akh-estimator-sec" id="ppf-price-estimator" style="padding:clamp(48px,6vw,84px) 0;">
    <div class="akh-in">
      <div class="akh-sec-head" data-ak-reveal="up">
        <span class="ak-eyebrow akh-gold">INSTANT ESTIMATE</span>
        <h2 class="ak-h2-lock akh-light">PPF &amp; Ceramic Price Estimator</h2>
        <p class="ak-body-lock akh-muted-d">Select your vehicle segment and protection package for an instant Jaipur studio estimate.</p>
      </div>
      <div class="akh-est-card" style="background:rgba(255,255,255,0.03);border:1px solid rgba(223,192,125,0.22);border-radius:18px;padding:clamp(20px,3vw,36px);display:grid;gap:22px;max-width:860px;margin:0 auto;">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">
          <div>
            <label for="ak-est-segment" style="display:block;font-size:12px;letter-spacing:0.12em;text-transform:uppercase;color:#DFC07D;margin-bottom:8px;">Car Segment</label>
            <select id="ak-est-segment" style="width:100%;height:46px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:#0C0D11;color:#F7F5F0;padding:0 14px;font-size:15px;">
              <option value="hatch">Hatchback / Sedan</option>
              <option value="csuv">Compact SUV</option>
              <option value="lux">Luxury SUV / Sports</option>
            </select>
          </div>
          <div>
            <label for="ak-est-service" style="display:block;font-size:12px;letter-spacing:0.12em;text-transform:uppercase;color:#DFC07D;margin-bottom:8px;">Protection Package</label>
            <select id="ak-est-service" style="width:100%;height:46px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:#0C0D11;color:#F7F5F0;padding:0 14px;font-size:15px;">
              <option value="gloss">200&mu;m Gloss Clear PPF</option>
              <option value="matte">Stealth Satin Matte PPF</option>
              <option value="ceramic">9H / 10H Ceramic Shield</option>
            </select>
          </div>
        </div>
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.08);">
          <div>
            <span style="display:block;font-size:12px;letter-spacing:0.1em;text-transform:uppercase;color:rgba(247,245,240,0.65);">Estimated Price Range</span>
            <strong id="ak-est-price" style="font-size:clamp(26px,3.2vw,36px);color:#F2DAA0;font-weight:700;">&#8377;79,999 &ndash; &#8377;94,999</strong>
          </div>
          <a id="ak-est-wa" href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener" class="akh-btn-gold" data-ak-mag>Get Exact Quote on WhatsApp</a>
        </div>
      </div>
    </div>
    <script>
    (function(){
      var prices = {
        hatch:   { gloss: '₹79,999 – ₹94,999', matte: '₹84,999 – ₹1,04,999', ceramic: '₹19,999 – ₹27,999' },
        csuv:    { gloss: '₹89,999 – ₹1,14,999', matte: '₹94,999 – ₹1,24,999', ceramic: '₹24,999 – ₹34,999' },
        lux:     { gloss: '₹1,19,999 – ₹1,65,000', matte: '₹1,29,999 – ₹1,79,000', ceramic: '₹32,999 – ₹49,999' }
      };
      var seg = document.getElementById('ak-est-segment');
      var svc = document.getElementById('ak-est-service');
      var out = document.getElementById('ak-est-price');
      var wa  = document.getElementById('ak-est-wa');
      if (!seg || !svc || !out || !wa) return;
      function update(){
        var sKey = seg.value, pKey = svc.value;
        var range = (prices[sKey] && prices[sKey][pKey]) ? prices[sKey][pKey] : prices.hatch.gloss;
        out.textContent = range;
        var sTxt = seg.options[seg.selectedIndex].text;
        var pTxt = svc.options[svc.selectedIndex].text;
        wa.href = 'https://wa.me/<?php echo esc_js( $wa ); ?>?text=' + encodeURIComponent('Hi AK PPF Shield, I want an exact quote for:\nSegment: ' + sTxt + '\nPackage: ' + pTxt + '\nEstimated Range: ' + range);
      }
      seg.addEventListener('change', update);
      svc.addEventListener('change', update);
      update();
    })();
    </script>
  </section>

  <!-- 6. CLIENT REVIEWS MARQUEE & SPRING FAQ (#F6F4EF Alabaster Ivory + #FFFFFF Warm Pearl) -->
  <section class="akh-band-ivory akh-proof-sec">
    <div class="akh-in">
      <div class="akh-sec-head" data-ak-reveal="up">
        <span class="ak-eyebrow akh-gold-d">CLIENT VERDICTS</span>
        <h2 class="ak-h2-lock akh-dark">Trusted by Jaipur Enthusiasts</h2>
      </div>
    </div>
    <div class="akh-marquee" aria-label="Customer reviews">
      <div class="akh-marquee-track">
        <?php
        $reviews = array(
            array( 'Rohan Mehta',     'C-Scheme &bull; BMW M340i',     'Flawless wrapped edges and zero orange peel. My black BMW looks deeper than showroom delivery.' ),
            array( 'Vikram Singh',    'Vaishali Nagar &bull; Porsche 911', 'Went for Stealth Satin Matte PPF. Dust barely sticks and self-healing works exactly as shown.' ),
            array( 'Ananya Sharma',   'Malviya Nagar &bull; GLC 300',  'Professional dust-controlled bay and daily photo updates. Worth every rupee for Jaipur roads.' ),
            array( 'Kabir Rathore',   'Mansarovar &bull; Defender',    'Front PPF + 10H Ceramic combo saved my bumper from gravel on the Delhi-Mumbai Expressway.' ),
            array( 'Aditya Agarwal',  'Bani Park &bull; Audi Q7',      'Cleanest detailing studio in Rajasthan. Screen protector install on the curved display is invisible.' ),
        );
        foreach ( $reviews as $rv ) : ?>
          <article class="akh-rev-card">
            <div class="akh-rev-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <p>&ldquo;<?php echo esc_html( $rv[2] ); ?>&rdquo;</p>
            <strong><?php echo esc_html( $rv[0] ); ?></strong>
            <span><?php echo $rv[1]; ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="akh-in akh-faq-wrap">
      <div class="akh-sec-head" data-ak-reveal="up">
        <span class="ak-eyebrow akh-gold-d">FREQUENTLY ASKED QUESTIONS</span>
        <h2 class="ak-h2-lock akh-dark">Answers Before You Book</h2>
      </div>
      <div class="akh-faq-list" data-ak-stagger>
        <details class="akh-faq-item" open>
          <summary><span>How long does Self-Healing PPF last in Jaipur heat?</span><i aria-hidden="true"></i></summary>
          <p>Our 200&mu;m aliphatic TPU is UV-stabilized for intense Rajasthan summers and carries up to a 10-year warranty against yellowing, bubbling, cracking, and peeling.</p>
        </details>
        <details class="akh-faq-item">
          <summary><span>What is the difference between PPF and 9H/10H Ceramic Coating?</span><i aria-hidden="true"></i></summary>
          <p>Ceramic Shield bonds chemically for deep gloss and effortless water/dust shedding. PPF is a thick 200&mu;m physical armor that absorbs stone chips, key scuffs, and swirl marks.</p>
        </details>
        <details class="akh-faq-item">
          <summary><span>How long does installation take?</span><i aria-hidden="true"></i></summary>
          <p>Full-body PPF takes 3 to 4 days including paint correction and edge curing. 9H/10H Ceramic Shield takes 1 to 2 days including IR baking.</p>
        </details>
        <details class="akh-faq-item">
          <summary><span>Do you offer pickup &amp; drop across Jaipur?</span><i aria-hidden="true"></i></summary>
          <p>Yes — complimentary enclosed pickup and drop within 15km covering C-Scheme, Vaishali Nagar, Malviya Nagar, Mansarovar, Bani Park, Raja Park, and Tonk Road.</p>
        </details>
      </div>

      <div class="akh-cta-banner" data-ak-reveal="up">
        <div>
          <span class="ak-eyebrow akh-gold">BOOK A STUDIO AUDIT</span>
          <h2 class="ak-h2-lock akh-light">Ready to Protect Your Investment?</h2>
          <p class="ak-body-lock akh-muted-d">Get a digital paint micron check and finish recommendation at our Jaipur studio.</p>
        </div>
        <div class="akh-cta-btns">
          <a href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener" class="akh-btn-gold" data-ak-mag>Book Free Inspection</a>
          <a href="tel:+<?php echo esc_attr( $wa ); ?>" class="akh-btn-outline-light" data-ak-mag>Call <?php echo esc_html( $s['phone_display'] ); ?></a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php
if ( function_exists( 'ak_render_footer' ) ) {
    ak_render_footer();
}
