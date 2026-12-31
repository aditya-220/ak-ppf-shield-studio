<?php
/**
 * AK PPF Shield — /gallery/ Filterable Grid + 9 Reusable Service Detail Pages.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ak_render_gallery_page() {
    if ( function_exists( 'ak_render_navbar' ) ) {
        ak_render_navbar( 'gallery' );
    }
    $up = content_url( '/uploads/2026/12/' );
    $st = AK_SUITE_URL . 'assets/studio/';
    $items = array(
        array( 'cat' => 'ppf',      'img' => $st . 'bmw-740d-gloss-ppf.webp',         'lbl' => 'PPF',      'title' => 'BMW 740d — 200um Mirror Gloss PPF' ),
        array( 'cat' => 'ceramic',  'img' => $st . 'maybach-gls600-ceramic.webp',     'lbl' => 'Ceramic',  'title' => 'Mercedes-Maybach GLS 600 — Two-Tone 9H Ceramic' ),
        array( 'cat' => 'ppf',      'img' => $st . 'bmw-m340i-stealth-matte-ppf.webp','lbl' => 'PPF',      'title' => 'BMW M340i — Stealth Satin Matte PPF' ),
        array( 'cat' => 'ceramic',  'img' => $st . 'bmw-530d-tanzanite-ceramic.webp', 'lbl' => 'Ceramic',  'title' => 'BMW 530d — Tanzanite 9H Ceramic Shield' ),
        array( 'cat' => 'ppf',      'img' => $st . 'bmw-x7-40d-carbon-ppf.webp',      'lbl' => 'PPF',      'title' => 'BMW X7 40d — Full Body 200um Gloss PPF' ),
        array( 'cat' => 'ppf',      'img' => $st . 'bmw-630d-white-gloss-ppf.webp',   'lbl' => 'PPF',      'title' => 'BMW 630d GT — Pearl White Self-Healing PPF' ),
        array( 'cat' => 'ppf',      'img' => $st . 'bmw_m4_gloss.webp',               'lbl' => 'PPF',      'title' => 'BMW M4 Competition — 200um Gloss Clear PPF' ),
        array( 'cat' => 'ppf',      'img' => $st . 'bmw_m4_satin.webp',               'lbl' => 'PPF',      'title' => 'BMW M4 Competition — Stealth Satin Matte PPF' ),
        array( 'cat' => 'interior', 'img' => $st . 'bmw_m4_interior.webp',            'lbl' => 'Interior', 'title' => 'BMW M4 Cockpit — Curved Display & Leather Guard' ),
    );
    ?>
    <?php echo do_shortcode( '[ak_threejs_gallery]' ); ?>
    <main class="akg-page">
      <div class="akg-in">
        <div class="akg-head" data-ak-reveal="up">
          <span class="ak-eyebrow akg-eye">LUXURY AUTOMOTIVE MUSEUM</span>
          <h1 class="ak-h1-lock">Studio Portfolio</h1>
          <p class="ak-body-lock akg-lead">Real dust-controlled studio builds across 200&mu;m Self-Healing PPF, 9H/10H Ceramic Shield, and bespoke Interior Guard protection.</p>
          <div style="margin-top:16px;"><a href="<?php echo esc_url( home_url( '/services/#try-ppf-visualizer' ) ); ?>" class="ak-btn-gold" style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:999px;font-size:13px;font-weight:600;text-decoration:none;">Preview on My Car &rarr;</a></div>
        </div>

        <!-- Before / After BMW M4 Gloss vs Satin Drag Slider -->
        <section class="akg-ba-wrap" data-ak-reveal="up" aria-label="Before and after Gloss vs Satin PPF comparison">
          <div class="akg-ba" id="akg-ba">
            <img src="<?php echo esc_url( $st . 'bmw_m4_gloss.webp' ); ?>" alt="BMW M4 Gloss Clear PPF" class="akg-ba-base" loading="eager" />
            <img src="<?php echo esc_url( $st . 'bmw_m4_satin.webp' ); ?>" alt="BMW M4 Stealth Satin Matte PPF" class="akg-ba-top" id="akg-ba-top" loading="eager" />
            <div class="akg-ba-handle" id="akg-ba-handle" aria-hidden="true"><span>&#8596;</span></div>
            <span class="akg-ba-lbl is-l">Gloss Clear PPF</span>
            <span class="akg-ba-lbl is-r">Stealth Satin Matte</span>
            <input type="range" min="5" max="95" value="50" id="akg-ba-range" aria-label="Drag to compare Gloss and Satin PPF" />
          </div>
        </section>

        <div class="akg-tabs" role="tablist">
          <button type="button" class="akg-tab is-on" data-akg-filter="all">All</button>
          <button type="button" class="akg-tab" data-akg-filter="ppf">PPF</button>
          <button type="button" class="akg-tab" data-akg-filter="ceramic">Ceramic</button>
          <button type="button" class="akg-tab" data-akg-filter="interior">Interior</button>
        </div>
        <div class="akg-grid" data-ak-stagger>
          <?php foreach ( $items as $it ) : ?>
            <article class="akg-card" data-akg-cat="<?php echo esc_attr( $it['cat'] ); ?>" data-ak-spot>
              <img src="<?php echo esc_url( $it['img'] ); ?>" alt="<?php echo esc_attr( $it['title'] ); ?>" loading="lazy" />
              <div class="akg-cap"><small><?php echo esc_html( $it['lbl'] ); ?></small><?php echo esc_html( $it['title'] ); ?></div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="akg-lb" id="akg-lb" hidden>
        <button type="button" class="akg-lb-x" id="akg-lb-x" aria-label="Close">&times;</button>
        <img id="akg-lb-img" alt="" />
      </div>
    </main>
    <?php
    if ( function_exists( 'ak_render_footer' ) ) {
        ak_render_footer();
    }
}

function ak_service_detail_catalog() {
    $up = content_url( '/uploads/2026/12/' );
    return array(
        'ppf' => array(
            'title' => 'Self-Healing PPF in Jaipur', 'kicker' => '200μm ALIPHATIC TPU', 'img' => $up . 'ak-01-ferrari-ppf.webp',
            'from' => '₹89,999', 'h' => '₹74,999', 'sd' => '₹89,999', 'suv' => '₹1,14,999',
            'what' => 'Thick 200μm optical-grade aliphatic TPU film that physically absorbs highway stone chips, key scuffs, and wash swirls — healing light marks with 60°C heat.',
            'faq' => array( array( 'Does PPF turn yellow?', 'No — UV-stabilized aliphatic TPU resists yellowing for up to 10 years.' ), array( 'How long does it take?', '3 to 4 days inside our dust-controlled Jaipur studio bay.' ) ),
        ),
        'matte-ppf' => array(
            'title' => 'Matte Stealth PPF in Jaipur', 'kicker' => 'SATIN CONVERSION ARMOR', 'img' => $up . 'ak-06-porsche-stealth.webp',
            'from' => '₹94,999', 'h' => '₹79,999', 'sd' => '₹94,999', 'suv' => '₹1,19,999',
            'what' => 'Transforms any factory gloss paint into a bespoke satin stealth finish while delivering full 200μm self-healing stone-chip armor and easy dust shedding.',
            'benefits' => array( 'Converts factory gloss to uniform satin stealth without repainting', 'Hides Jaipur road dust and water spots far better than bare gloss' ),
            'process' => array( 'pH-neutral decontamination & clay bar prep', 'Edge-wrapped satin TPU plotting for zero visible seams', '60°C heat-activated edge sealing & 10-year warranty registration' ),
            'faq' => array( array( 'Can Matte PPF be removed safely?', 'Yes — leaves original factory gloss paint untouched.' ), array( 'Is it good for Jaipur dust?', 'Yes — satin finish hides light dust and streaks better than bare gloss.' ) ),
        ),
        'gloss-ppf' => array(
            'title' => 'Mirror Gloss PPF in Jaipur', 'kicker' => 'LIQUID-GLASS CLARITY', 'img' => $up . 'ak-01-ferrari-ppf.webp',
            'from' => '₹89,999', 'h' => '₹74,999', 'sd' => '₹89,999', 'suv' => '₹1,14,999',
            'what' => 'Crystal-clear invisible TPU with wrapped edges that deepens metallic factory color like wet liquid glass while blocking chips, tar, and UV damage.',
            'benefits' => array( 'Optical-grade 200μm clarity that amplifies metallic & pearl paint depth', 'Self-heals swirl marks and light scuffs under sunlight or warm water' ),
            'process' => array( 'Digital micron-gauged paint inspection & 1-stage gloss refinement', 'Precision-plotted wet installation inside dust-controlled bay', 'Infrared edge-lock curing & hydrophobic topcoat inspection' ),
            'faq' => array( array( 'Will seams show?', 'Panels are computer-plotted and edge-wrapped wherever geometry permits.' ), array( 'Is Ceramic safe on top?', 'Yes — topping Gloss PPF with Ceramic boosts hydrophobicity even further.' ) ),
        ),
        'ceramic-coating' => array(
            'title' => '9H Ceramic Coating in Jaipur', 'kicker' => 'HYDROPHOBIC SiO2 SHIELD', 'img' => $up . 'ak-04-ceramic-amg.webp',
            'from' => '₹19,999', 'h' => '₹16,999', 'sd' => '₹19,999', 'suv' => '₹24,999',
            'what' => 'Chemical SiO2 nano-coating bonded to clear coat for deep gloss, UV defense, bird-dropping resistance, and effortless High-Tech Foam Washing.',
            'faq' => array( array( 'Does 9H prevent rock chips?', 'No — for physical stone-chip defense choose 200μm Self-Healing PPF.' ), array( 'How long does it last?', '3 to 5 years with simple pH-neutral maintenance washes.' ) ),
        ),
        'ceramic-shield-10h' => array(
            'title' => '10H Ceramic Shield in Jaipur', 'kicker' => 'DUAL-LAYER IR CURED', 'img' => $up . 'ak-05-ir-curing.webp',
            'from' => '₹24,999', 'h' => '₹21,999', 'sd' => '₹24,999', 'suv' => '₹31,999',
            'what' => 'Multi-layer graphene/SiO2 shield baked under infrared curing lamps for a 118° water contact angle, intense chemical resistance, and showroom depth.',
            'benefits' => array( '118° hydrophobic water & mud shedding for effortless maintenance', 'Blocks UV oxidation, bird droppings, and hard-water etching' ),
            'process' => array( '2-stage swirl & hologram correction under 6500K LEDs', 'IPA panel wipe & dual-layer 10H SiO2/graphene cross-linking', 'Short-wave infrared (IR) lamp baking for maximum hardness' ),
            'faq' => array( array( 'How long is curing?', 'IR baking finishes inside our bay within 1 to 2 days total turnaround.' ), array( 'What warranty is included?', '5-year registered warranty with annual studio checkup.' ) ),
        ),
        'paint-correction' => array(
            'title' => 'Paint Correction in Jaipur', 'kicker' => 'SWIRL & DEFECT REMOVAL', 'img' => $up . 'ak-04-ceramic-amg.webp',
            'from' => '₹11,999', 'h' => '₹9,999', 'sd' => '₹11,999', 'suv' => '₹15,999',
            'what' => 'Digital micron-gauged multi-stage machine polishing under 6500K hexagonal LED lighting to erase swirls, holograms, oxidation, and wash haze.',
            'faq' => array( array( 'Is paint thickness checked first?', 'Yes — we map micron readings on every panel before polishing.' ), array( 'Should I seal after?', 'Yes — follow with PPF or 9H/10H Ceramic Shield to lock in the gloss.' ) ),
        ),
        'luxury-detailing' => array(
            'title' => 'Luxury Detailing & Interior PPF Jaipur', 'kicker' => 'ZERO-SWIRL STUDIO CARE', 'img' => $up . 'ak-07-foam-cannon.webp',
            'from' => '₹4,499', 'h' => '₹3,499', 'sd' => '₹4,499', 'suv' => '₹5,999',
            'what' => 'pH-neutral snow foam pre-wash, 0 PPM spot-free rinse, deep steam sanitization, leather conditioning, and interior PPF for piano-black consoles & screens.',
            'benefits' => array( 'Protects glossy piano-black trim & infotainment screens with interior PPF', '0 PPM deionized rinse & pH-neutral foam safe for existing PPF/Ceramic' ),
            'process' => array( '2-bucket pH-neutral snow foam & deionized spot-free rinse', 'Cabin steam sanitization, leather conditioning & trim dressing', 'Optional interior PPF application on console & cluster' ),
            'faq' => array( array( 'Is this safe for PPF & Ceramic?', '100% — pH-neutral foams preserve hydrophobic topcoats and edges.' ), array( 'How long does it take?', 'Half-day to full-day depending on interior restoration scope.' ) ),
        ),
        'window-film' => array(
            'title' => 'Ceramic Window Film Jaipur', 'kicker' => '99% UV & IR DEFENSE', 'img' => $up . 'ak-10-bmw-screen.webp',
            'from' => '₹14,999', 'h' => '₹11,999', 'sd' => '₹14,999', 'suv' => '₹18,999',
            'what' => 'Optically clear nano-ceramic heat-rejection sun film that keeps cabins dramatically cooler in Jaipur summers while blocking 99% of harmful UV rays.',
            'benefits' => array( 'Rejects harsh infrared heat without darkening night visibility', 'Zero metallic interference with FASTag, GPS, or 5G mobile signals' ),
            'process' => array( 'Glass clay decontamination & static-free bay prep', 'Heat-shrunk single-piece nano-ceramic film molding', 'Micro-squeegee optical clarity check & edge cure' ),
            'faq' => array( array( 'Does it block GPS/FASTag signals?', 'No — zero metallic interference with mobile, GPS, or FASTag.' ), array( 'Is it road-legal?', 'We apply high-VLT clear heat-rejection films compliant with guidelines.' ) ),
        ),
        'ppf-vs-ceramic' => array(
            'title' => 'PPF vs 9H/10H Ceramic Shield — Full Comparison', 'kicker' => 'JAIPUR BUYER GUIDE', 'img' => $up . 'ak-06-porsche-stealth.webp',
            'from' => '₹19,999', 'h' => '₹19,999 Ceramic', 'sd' => '₹89,999 PPF', 'suv' => '₹1,09,999 Combo',
            'what' => 'Choose Ceramic Shield for effortless washing, UV gloss, and budget value. Choose 200μm Self-Healing PPF for real stone-chip, scratch, and scuff armor. Combine both for peak protection.',
            'faq' => array( array( 'Which lasts longer?', 'Flagship Self-Healing PPF offers up to 10 years; Ceramic Shield 3 to 5 years.' ), array( 'Can I do Front PPF + Full Ceramic?', 'Yes — our most popular value package in Jaipur.' ) ),
        ),
    );
}

function ak_render_service_detail( $slug ) {
    $cat = ak_service_detail_catalog();
    $d   = isset( $cat[ $slug ] ) ? $cat[ $slug ] : $cat['ppf'];
    if ( function_exists( 'ak_render_navbar' ) ) {
        ak_render_navbar( 'services' );
    }
    $s   = AK_PPF_Settings::get();
    $wa  = preg_replace( '/\D+/', '', $s['whatsapp_number'] );
    $wa_href = 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'Hi, I want a quote for ' . $d['title'] );
    ?>
    <main class="akg-page">
      <div class="akg-in">
        <div class="aksd-hero">
          <div>
            <span class="akg-eye"><?php echo esc_html( $d['kicker'] ); ?></span>
            <h1><?php echo esc_html( $d['title'] ); ?></h1>
            <p class="akg-lead"><?php echo esc_html( $d['what'] ); ?></p>
            <div class="aksd-price-pill">Starting from <?php echo esc_html( $d['from'] ); ?></div>
            <div class="aksd-cta-row">
              <a href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener" class="aks-btn-wa">Book Inspection on WhatsApp</a>
              <a href="tel:+<?php echo esc_attr( $wa ); ?>" class="aks-btn-gold">Call <?php echo esc_html( $s['phone_display'] ); ?></a>
            </div>
          </div>
          <img src="<?php echo esc_url( $d['img'] ); ?>" alt="<?php echo esc_attr( $d['title'] ); ?>" loading="eager" />
        </div>

        <?php if ( ! empty( $d['benefits'] ) ) : ?>
        <section class="aksd-sec">
          <h2>Key Benefits</h2>
          <ul class="aksd-benefits">
            <?php foreach ( $d['benefits'] as $b ) : ?>
              <li><?php echo esc_html( $b ); ?></li>
            <?php endforeach; ?>
          </ul>
        </section>
        <?php endif; ?>

        <section class="aksd-sec">
          <h2>Tailored Jaipur Studio Process</h2>
          <div class="aksd-steps">
            <?php
            $steps = ! empty( $d['process'] ) ? $d['process'] : array(
                'High-Tech Foam Washing & decontamination',
                'Digital paint micron thickness inspection',
                'Dust-controlled bay application & IR curing',
            );
            foreach ( $steps as $idx => $st_txt ) :
            ?>
              <div class="aksd-step"><b>STEP 0<?php echo intval( $idx + 1 ); ?></b><p><?php echo esc_html( $st_txt ); ?></p></div>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="aksd-sec">
          <h2>Indicative Pricing Tiers (INR)</h2>
          <div class="aksd-tiers">
            <div class="aksd-tier"><small>Hatchback</small><strong><?php echo esc_html( $d['h'] ); ?></strong><p>Compact cars with full prep &amp; warranty.</p></div>
            <div class="aksd-tier is-best"><small>Sedan / Executive</small><strong><?php echo esc_html( $d['sd'] ); ?></strong><p>Most popular Jaipur protection tier.</p></div>
            <div class="aksd-tier"><small>Luxury SUV</small><strong><?php echo esc_html( $d['suv'] ); ?></strong><p>Full SUV coverage + free 15km pickup/drop.</p></div>
          </div>
        </section>

        <section class="aksd-sec">
          <h2>Quick FAQs</h2>
          <div class="aks-faq" style="margin:0;">
            <?php foreach ( $d['faq'] as $f ) : ?>
              <details open><summary><?php echo esc_html( $f[0] ); ?></summary><p><?php echo esc_html( $f[1] ); ?></p></details>
            <?php endforeach; ?>
          </div>
        </section>
      </div>
    </main>
    <?php
    if ( function_exists( 'ak_render_footer' ) ) {
        ak_render_footer();
    }
}
