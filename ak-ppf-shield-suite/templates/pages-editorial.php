<?php
/**
 * AK PPF Shield v4.1.0 — MotionSites.ai-Grade Editorial Pages:
 * - Blog (/blog/): Warm Paper #FAF8F4 + Featured Curtain Reveal + Filter Pills + Cursor Preview
 * - About Us (/about-us/): Titanium Slate + Sandstone Cream + Pinned Horizontal Timeline + SVG Shield Draw + Velocity Marquee + 3D Tilt Pillars
 * - Contact (/contact/): Split-Tone + Concentric Radar + Live IST Hours + @property Gold Border + Car Chips + SVG Shield Checkmark
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function ak_ed_header( $active = '' ) {
    if ( function_exists( 'ak_render_navbar' ) ) {
        ak_render_navbar( $active );
    }
}

function ak_ed_footer() {
    if ( function_exists( 'ak_render_footer' ) ) {
        ak_render_footer();
    }
}

function ak_render_services_faq() {
    ak_ed_footer();
}

function ak_render_about_page() {
    $s   = AK_PPF_Settings::get();
    $up  = content_url( '/uploads/2026/12/' );
    $st  = AK_SUITE_URL . 'assets/studio/';
    ak_ed_header( 'about' );
    ?>
    <main class="aka-page" id="ak-about-v4">
      <!-- Flagship MotionSites-Grade Showcase: WebGL Aura + Split-Screen Drag Wipe + 3-Layer Armor Reveal -->
      <section id="ak-inspection-bay" aria-labelledby="ak-bay-heading">
        <canvas id="akb-webgl-canvas" aria-hidden="true"></canvas>

        <div class="akb-marquee-wrap" aria-hidden="true">
          <div class="akb-marquee-track" id="akb-marquee-track">
            <span>SHELBY &middot; R8 &middot; 200<em class="ak-um">&mu;m</em> PPF &middot; JAIPUR &middot;</span>
            <span>SHELBY &middot; R8 &middot; 200<em class="ak-um">&mu;m</em> PPF &middot; JAIPUR &middot;</span>
            <span>SHELBY &middot; R8 &middot; 200<em class="ak-um">&mu;m</em> PPF &middot; JAIPUR &middot;</span>
          </div>
        </div>

        <div class="akb-bay-in">
          <div class="akb-bay-head">
            <span class="akb-bay-eye">ABOUT <?php echo esc_html( strtoupper( $s['brand_name'] ) ); ?></span>
            <h1 class="akb-bay-title" id="ak-bay-heading">Engineered for Eternal Gloss</h1>
            <p class="akb-bay-lead">Jaipur&rsquo;s dust-controlled automotive protection studio built around 6500K LED bays, 200&mu;m aliphatic TPU, and 9H/10H Ceramic Shield chemistry.</p>
          </div>

          <!-- Split-Screen Drag Wipe Frame -->
          <div class="akb-split-frame" id="akb-split-frame" role="region" aria-label="Interactive split-screen comparison between Ford Mustang Shelby GT500 and Audi R8 V10">
            <div class="akb-split-layer akb-split-right">
              <img src="<?php echo esc_url( $st . 'audi-r8-v10-ceramic-ppf.webp' ); ?>" width="1200" height="900" alt="Audi R8 V10 crimson red ceramic shield and PPF detailing bay in Jaipur - AK PPF SHIELD" loading="lazy" decoding="async" />
            </div>
            <div class="akb-split-layer akb-split-left">
              <img src="<?php echo esc_url( $st . 'ford-mustang-gt500-gloss-ppf.webp' ); ?>" width="1200" height="900" alt="Ford Mustang Shelby GT500 sky blue gloss PPF coating in Jaipur - AK PPF SHIELD" loading="lazy" decoding="async" />
            </div>
            <span class="akb-corner-pill is-left">Shelby GT500 &middot; Gloss PPF</span>
            <span class="akb-corner-pill is-right">Audi R8 V10 &middot; Ceramic Shield</span>
            <div class="akb-divider" aria-hidden="true">
              <div class="akb-knob">&#8596;</div>
            </div>
          </div>

          <!-- Scroll-Triggered 3-Layer Armor Reveal + Live 0 -> 200um Counter -->
          <div class="akb-armor-sec" id="akb-armor-sec">
            <div class="akb-armor-top">
              <span>Multi-Layer Paint Armor Architecture</span>
              <div class="akb-micron-counter" id="akb-micron-counter">0&mu;m</div>
            </div>
            <div class="akb-armor-bar-bg">
              <div class="akb-armor-bar-fill" id="akb-armor-bar-fill"></div>
            </div>
            <div class="akb-armor-grid">
              <div class="akb-armor-step">
                <strong>01 Bare Paint</strong>
                <p>Inspection &amp; decontamination</p>
              </div>
              <div class="akb-armor-step">
                <strong>02 200&mu;m TPU Armor</strong>
                <p>Self-healing stone-chip guard</p>
              </div>
              <div class="akb-armor-step">
                <strong>03 9H Mirror Gloss</strong>
                <p>Hydrophobic ceramic finish</p>
              </div>
            </div>
          </div>

          <div class="akb-quote-row">
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="akb-btn-primary">Book Studio Inspection</a>
            <a id="akb-wa-quote" href="https://wa.me/918905759381?text=Hi%20AK%20PPF%20Shield%20Jaipur%2C%20I%20want%20a%20quote%20for%20Ford%20Mustang%20Shelby%20GT500%20(Gloss%20Sky%20Blue%20PPF)." target="_blank" rel="noopener" class="akb-btn-wa">WhatsApp Quote &rarr;</a>
          </div>
        </div>
      </section>

      <!-- Scroll-Velocity-Reactive Horizontal Craftsmanship Marquee -->
      <section class="aka-vel-bar" aria-label="Studio standards">
        <div class="aka-vel-track" id="aka-vel-track">
          <span>200<em style="font-style:normal;text-transform:none">&mu;m</em> Aliphatic TPU</span><i>&bull;</i>
          <span>Dust-Controlled Clean Bay</span><i>&bull;</i>
          <span>IR Thermal Curing</span><i>&bull;</i>
          <span>6500K CRI Inspection</span><i>&bull;</i>
          <span>Zero Blade Contact</span><i>&bull;</i>
          <span>200<em style="font-style:normal;text-transform:none">&mu;m</em> Aliphatic TPU</span><i>&bull;</i>
          <span>Dust-Controlled Clean Bay</span><i>&bull;</i>
          <span>IR Thermal Curing</span><i>&bull;</i>
          <span>6500K CRI Inspection</span><i>&bull;</i>
          <span>Zero Blade Contact</span><i>&bull;</i>
        </div>
      </section>

      <!-- Sandstone Cream Counters + 3D Mouse-Tilt Pillar Cards -->
      <section class="aka-story">
        <div class="ake-in">
          <div class="aka-counters" data-ak-stagger>
            <div class="aka-cnt"><strong><span data-ak-count="500" data-ak-suffix="+">500+</span></strong><span>Luxury Vehicles Shielded</span></div>
            <div class="aka-cnt"><strong><span data-ak-count="10" data-ak-suffix=" Yrs">10 Yrs</span></strong><span>Maximum TPU Warranty</span></div>
            <div class="aka-cnt"><strong><span data-ak-count="6500" data-ak-suffix="K">6500K</span></strong><span>CRI Inspection Lighting</span></div>
            <div class="aka-cnt"><strong><span data-ak-count="15" data-ak-suffix="km">15km</span></strong><span>Complimentary Jaipur Pickup</span></div>
          </div>

          <div class="aka-pillars" data-ak-stagger>
            <article class="aka-pillar" data-aka-tilt><b>PILLAR 01</b><h3 class="ak-h3-lock">Optical Clarity</h3><p>Non-yellowing adhesives with zero orange peel and computer-plotted edge wrapping on every panel.</p></article>
            <article class="aka-pillar" data-aka-tilt><b>PILLAR 02</b><h3 class="ak-h3-lock">Controlled Environment</h3><p>Sealed positive-pressure bays prevent fine Jaipur dust from contaminating fresh TPU or ceramic layers.</p></article>
            <article class="aka-pillar" data-aka-tilt><b>PILLAR 03</b><h3 class="ak-h3-lock">Verified Authenticity</h3><p>Batch-tracked film rolls, registered digital warranties, and VIN-matched genuine OEM parts.</p></article>
          </div>
        </div>
      </section>

      <!-- GSAP ScrollTrigger Pinned Horizontal Scroll Milestone Timeline -->
      <section class="aka-htl-sec" id="aka-htl-sec">
        <div class="aka-htl-sticky" id="aka-htl-sticky">
          <div class="ake-in aka-htl-head">
            <span class="ak-eyebrow aka-gold">JAIPUR STUDIO MILESTONES</span>
            <h2 class="ak-h2-lock">Scroll Through Our Craft</h2>
          </div>
          <div class="aka-htl-track" id="aka-htl-track">
            <article class="aka-htl-card">
              <span class="aka-htl-num">01</span>
              <h3>Dust-Controlled Bay</h3>
              <p>Built positive-pressure clean bays under 6500K hexagonal LED lighting so every panel undergoes microscopic defect checks before wrapping.</p>
              <img src="<?php echo esc_url( $up . 'ak-06-porsche-stealth.webp' ); ?>" alt="Dust-controlled bay at AK PPF Shield" loading="lazy" />
            </article>
            <article class="aka-htl-card">
              <span class="aka-htl-num">02</span>
              <h3>200&mu;m Aliphatic TPU Lab</h3>
              <p>Adopted optical-grade self-healing 200&mu;m aliphatic TPU tested specifically against Rajasthan UV heat and expressway stone chips.</p>
              <img src="<?php echo esc_url( $up . 'ak-01-ferrari-ppf.webp' ); ?>" alt="200um Aliphatic TPU installation" loading="lazy" />
            </article>
            <article class="aka-htl-card">
              <span class="aka-htl-num">03</span>
              <h3>IR Curing Precision</h3>
              <p>Integrated short-wave infrared curing rigs to bake dual-layer 9H/10H SiO2 coatings for 118&deg; hydrophobic durability.</p>
              <img src="<?php echo esc_url( $up . 'ak-05-ir-curing.webp' ); ?>" alt="Infrared ceramic curing precision" loading="lazy" />
            </article>
            <article class="aka-htl-card">
              <span class="aka-htl-num">04</span>
              <h3>500+ Luxury Cars Protected</h3>
              <p>Over 500 BMWs, Porsches, Mercedes-AMGs, Audis, and SUVs delivered across Jaipur with digital warranty registration.</p>
              <img src="<?php echo esc_url( $st . 'bmw_m4_carbon.webp' ); ?>" alt="BMW M4 Carbon Black 9H finish" loading="lazy" />
            </article>
          </div>
        </div>
      </section>
    </main>
    <?php
    ak_ed_footer();
}

function ak_render_blog_page() {
    ak_ed_header( 'blog' );
    $q  = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 12 ) );
    $up = content_url( '/uploads/2026/12/' );
    $st = AK_SUITE_URL . 'assets/studio/';
    $posts = array();
    if ( $q->have_posts() ) {
        while ( $q->have_posts() ) {
            $q->the_post();
            if ( get_post_field( 'post_name', get_the_ID() ) === 'hello-world' ) {
                continue;
            }
            $raw_cat = get_the_category();
            $cname   = $raw_cat ? $raw_cat[0]->name : 'Jaipur Care';
            $slug    = 'jaipur-care';
            if ( stripos( $cname, 'jaipur' ) !== false ) {
                $slug = 'jaipur-care';
            } elseif ( stripos( $cname, 'ceramic' ) !== false || stripos( get_the_title(), 'ceramic' ) !== false ) {
                $slug = 'ceramic-tech';
            } elseif ( stripos( $cname, 'ppf' ) !== false || stripos( get_the_title(), 'ppf' ) !== false || stripos( get_the_title(), 'tpu' ) !== false ) {
                $slug = 'ppf-science';
            }
            if ( strcasecmp( $cname, 'Uncategorized' ) === 0 ) {
                $cname = ( $slug === 'ppf-science' ) ? 'PPF Science' : ( ( $slug === 'ceramic-tech' ) ? 'Ceramic Tech' : 'Jaipur Care' );
            }
            $hero = get_post_meta( get_the_ID(), '_ak_hero_img', true ) ?: ( $st . 'bmw-740d-gloss-ppf.webp' );
            $posts[] = array(
                'title' => get_the_title(),
                'link'  => get_permalink(),
                'hero'  => $hero,
                'cat'   => $cname,
                'slug'  => $slug,
                'mins'  => max( 2, ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 180 ) ),
                'exc'   => wp_trim_words( get_the_excerpt() ?: get_the_content(), 26 ),
            );
        }
        wp_reset_postdata();
    }
    $featured = ! empty( $posts ) ? array_shift( $posts ) : null;
    ?>
    <div class="akb-progress" id="ak-blog-progress" aria-hidden="true"></div>
    <div class="akb-preview" id="akb-preview" aria-hidden="true"><img alt="" id="akb-preview-img" /></div>
    <main class="akb-page" id="ak-blog-v4">
      <div class="ake-in">
        <div class="akb-head" data-ak-reveal="up">
          <span class="ak-eyebrow akb-eye">CAR CARE JOURNAL</span>
          <h1 class="ak-h1-lock">PPF &amp; Ceramic Insights</h1>
          <p class="ak-body-lock akb-lead">Field-tested guides on Self-Healing PPF, 9H/10H Ceramic Shield, and paint preservation written for Indian roads and Jaipur heat.</p>
        </div>

        <div class="akb-filters" role="tablist" aria-label="Filter articles">
          <button type="button" class="akb-pill is-on" data-akb-filter="all">All</button>
          <button type="button" class="akb-pill" data-akb-filter="ppf-science">PPF Science</button>
          <button type="button" class="akb-pill" data-akb-filter="ceramic-tech">Ceramic Tech</button>
          <button type="button" class="akb-pill" data-akb-filter="jaipur-care">Jaipur Care</button>
        </div>

        <?php if ( $featured ) : ?>
          <article class="akb-featured" data-akb-cat="<?php echo esc_attr( $featured['slug'] ); ?>" data-category="<?php echo esc_attr( $featured['slug'] ); ?>" data-akb-thumb="<?php echo esc_url( $featured['hero'] ); ?>">
            <a href="<?php echo esc_url( $featured['link'] ); ?>" class="akb-feat-media" id="akb-feat-curtain">
              <img src="<?php echo esc_url( $featured['hero'] ); ?>" alt="<?php echo esc_attr( $featured['title'] ); ?>" loading="eager" />
            </a>
            <div class="akb-feat-body">
              <span class="akb-chip">FEATURED &bull; <?php echo esc_html( $featured['cat'] ); ?> &bull; <?php echo intval( $featured['mins'] ); ?> min read</span>
              <h2 class="ak-h2-lock"><a href="<?php echo esc_url( $featured['link'] ); ?>"><?php echo esc_html( $featured['title'] ); ?></a></h2>
              <p><?php echo esc_html( $featured['exc'] ); ?></p>
              <a href="<?php echo esc_url( $featured['link'] ); ?>" class="akb-read">Read Featured Guide &rarr;</a>
            </div>
          </article>
        <?php endif; ?>

        <div class="akb-grid">
          <?php foreach ( $posts as $p ) : ?>
            <article class="akb-card" data-akb-cat="<?php echo esc_attr( $p['slug'] ); ?>" data-category="<?php echo esc_attr( $p['slug'] ); ?>" data-akb-thumb="<?php echo esc_url( $p['hero'] ); ?>">
              <a href="<?php echo esc_url( $p['link'] ); ?>" class="akb-media" data-akb-zoom>
                <img src="<?php echo esc_url( $p['hero'] ); ?>" alt="<?php echo esc_attr( $p['title'] ); ?>" loading="lazy" />
              </a>
              <div class="akb-body">
                <span class="akb-chip"><?php echo esc_html( $p['cat'] ); ?> &bull; <?php echo intval( $p['mins'] ); ?> min read</span>
                <h2 class="ak-h3-lock"><a href="<?php echo esc_url( $p['link'] ); ?>"><?php echo esc_html( $p['title'] ); ?></a></h2>
                <p><?php echo esc_html( $p['exc'] ); ?></p>
                <a href="<?php echo esc_url( $p['link'] ); ?>" class="akb-read">Read Article &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </main>
    <?php
    ak_ed_footer();
}

function ak_render_contact_page() {
    $s   = AK_PPF_Settings::get();
    $wa  = preg_replace( '/\D+/', '', $s['whatsapp_number'] );
    ak_ed_header( 'contact' );
    ?>
    <main class="akc-page" id="ak-contact-v4">
      <script>document.body.classList.add('ak-hide-wa');</script>
      <section class="akc-split">
        <div class="akc-left">
          <div class="akc-left-in" data-ak-reveal="up">
            <div class="akc-radar-row">
              <span class="akc-radar" aria-hidden="true"><i></i><b></b></span>
              <span class="akc-open-badge" id="akc-ist-status"><em class="ak-pulse-dot" id="akc-ist-dot" aria-hidden="true"></em><span id="akc-ist-text">Studio Open Now &bull; Jaipur</span></span>
            </div>
            <h1 class="ak-h1-lock">Visit Our Jaipur Studio</h1>
            <p class="ak-body-lock akc-lead">Book a digital paint micron thickness audit, explore real Gloss vs Stealth Satin panels, or lock a bay slot over WhatsApp.</p>

            <div class="akc-info">
              <div><small>Studio Address</small><strong><?php echo esc_html( $s['address'] ); ?></strong></div>
              <div><small>Daily Hours (IST)</small><strong>9:30 AM &ndash; 8:30 PM IST &bull; Mon&ndash;Sun</strong></div>
              <div><small>Direct Email</small><strong>studio@akppfsheild.com</strong></div>
            </div>

            <div class="akc-btns">
              <a href="<?php echo esc_url( 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'Hi AK PPF Shield, I want to book a studio inspection.' ) ); ?>" target="_blank" rel="noopener" class="akc-btn-wa" data-ak-mag>WhatsApp Quick-Chat</a>
              <a href="tel:+<?php echo esc_attr( $wa ); ?>" class="akc-btn-call" data-ak-mag>Call <?php echo esc_html( $s['phone_display'] ); ?></a>
            </div>

            <?php if ( ! empty( $s['map_embed_url'] ) ) : ?>
              <iframe src="<?php echo esc_url( $s['map_embed_url'] ); ?>" width="100%" height="240" class="akc-map" loading="lazy" title="AK PPF Shield Jaipur Map"></iframe>
            <?php endif; ?>
          </div>
        </div>

        <div class="akc-right">
          <div class="akc-card-wrap" data-ak-reveal="up">
            <div class="akc-card">
              <span class="ak-eyebrow aka-gold">INSTANT CALLBACK</span>
              <h2 class="ak-h2-lock">Request an Instant Callback</h2>
              <p class="akc-rsub">Synced instantly to Email &amp; Google Sheets. Expect a specialist call within 15 minutes during studio hours.</p>

              <div class="akc-chips" aria-label="Quick car brand select">
                <?php foreach ( array( 'BMW', 'Mercedes', 'Porsche', 'Audi', 'SUV' ) as $br ) : ?>
                  <button type="button" class="akc-chip" data-akc-brand="<?php echo esc_attr( $br ); ?>"><?php echo esc_html( $br ); ?></button>
                <?php endforeach; ?>
              </div>

              <form id="ake-cb-form" data-cb-url="<?php echo esc_url( rest_url( 'ak-ppf/v1/quick-callback' ) ); ?>" novalidate>
                <div class="akc-fl">
                  <input type="text" name="name" id="akc-name" placeholder=" " required />
                  <label for="akc-name">Full Name *</label>
                  <i class="akc-u"></i>
                </div>
                <div class="akc-fl">
                  <input type="tel" name="phone" id="akc-phone" placeholder=" " required />
                  <label for="akc-phone">Phone / WhatsApp (+91) *</label>
                  <i class="akc-u"></i>
                </div>
                <div class="akc-fl">
                  <input type="email" name="email" id="akc-email" placeholder=" " />
                  <label for="akc-email">Email Address</label>
                  <i class="akc-u"></i>
                </div>
                <div class="akc-fl">
                  <input type="text" name="car_model" id="akc-car" placeholder=" " />
                  <label for="akc-car">Car Model (e.g., BMW M4, Porsche 911)</label>
                  <i class="akc-u"></i>
                </div>
                <div class="akc-fl">
                  <select name="service" id="akc-srv">
                    <option value="200um Gloss Clear PPF">200&mu;m Gloss Clear PPF</option>
                    <option value="Stealth Satin Matte PPF">Stealth Satin Matte PPF</option>
                    <option value="9H/10H Ceramic Shield">9H/10H Ceramic Shield</option>
                    <option value="Curved Display & Interior Guard">Curved Display &amp; Interior Guard</option>
                    <option value="High-Tech Snow Foam Wash">High-Tech Snow Foam Wash</option>
                    <option value="OEM Parts & Diagnostics">OEM Parts &amp; Diagnostics</option>
                  </select>
                </div>
                <div class="akc-fl">
                  <textarea name="message" id="akc-msg" rows="3" placeholder=" "></textarea>
                  <label for="akc-msg">Preferred date or questions</label>
                  <i class="akc-u"></i>
                </div>
                <button type="submit" class="akc-submit" data-ak-mag>Send Inquiry &amp; Request Callback</button>
              </form>

              <div class="akc-ok" id="akc-ok" hidden>
                <svg class="akc-shield-svg" viewBox="0 0 64 72" aria-hidden="true">
                  <path class="akc-sh-out" d="M32 4 L58 14 V34 C58 51 46 62 32 68 C18 62 6 51 6 34 V14 Z" />
                  <path class="akc-sh-chk" d="M21 36 L29 44 L44 27" />
                </svg>
                <h3>Shield-Verified Request Received</h3>
                <p id="ake-cb-msg">Our Jaipur specialist will contact you shortly.</p>
              </div>
              <p class="akc-alt">Ready to pay or book a paid consultation? <a href="<?php echo esc_url( home_url( '/payment/' ) ); ?>">Open Payment Scanner &rarr;</a></p>
            </div>
          </div>
        </div>
      </section>
    </main>
    <?php
    ak_ed_footer();
}
