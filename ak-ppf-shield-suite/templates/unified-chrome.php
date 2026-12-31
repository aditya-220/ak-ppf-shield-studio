<?php
/**
 * AK PPF Shield v4.1.0 — Full-Width Edge-to-Edge 68px Sticky Navbar,
 * Audio Toggle Icon (#ak-nav-audio-toggle), Scroll Laser, Curtain Transition
 * & Cinema-Grade Scroll-Driven Footer.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'ak_render_navbar' ) ) {
    function ak_render_navbar( $active = '' ) {
        if ( ! empty( $GLOBALS['ak_navbar_rendered'] ) ) {
            return;
        }
        $GLOBALS['ak_navbar_rendered'] = true;

        $s        = AK_PPF_Settings::get();
        $wa       = preg_replace( '/\D+/', '', $s['whatsapp_number'] );
        $wa_href  = 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'Hi, I want to book a free PPF inspection' );
        $logo_svg = AK_SUITE_URL . 'assets/studio/ak-logo-shield.svg';
        $links    = array(
            'home'     => array( 'Home',     home_url( '/' ) ),
            'services' => array( 'Services', home_url( '/services/' ) ),
            'gallery'  => array( 'Gallery',  home_url( '/gallery/' ) ),
            'payment'  => array( 'Payment',  home_url( '/payment/' ) ),
            'blog'     => array( 'Blog',     home_url( '/blog/' ) ),
            'about'    => array( 'About Us', home_url( '/about-us/' ) ),
            'contact'  => array( 'Contact',  home_url( '/contact/' ) ),
        );
        ?>
        <canvas id="ak-webgl-dust" aria-hidden="true"></canvas>
        <div id="ak-lux-cursor" aria-hidden="true"><span></span></div>

        <header class="ak-nav" id="ak-unified-nav" role="banner">
          <div class="ak-nav-in">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ak-nav-brand">
              <img src="<?php echo esc_url( $logo_svg ); ?>" alt="AK PPF Shield Emblem" class="ak-nav-logo-img" width="34" height="34" loading="eager" />
              <span class="ak-nav-wordmark">AK PPF SHIELD</span>
            </a>

            <nav class="ak-nav-links" aria-label="Primary navigation">
              <?php foreach ( $links as $k => $pair ) : ?>
                <a href="<?php echo esc_url( $pair[1] ); ?>" class="<?php echo $active === $k ? 'is-on' : ''; ?>"><?php echo esc_html( $pair[0] ); ?></a>
              <?php endforeach; ?>
            </nav>

            <div class="ak-nav-actions">
              <a href="tel:+<?php echo esc_attr( $wa ); ?>" class="ak-nav-phone"><?php echo esc_html( $s['phone_display'] ); ?></a>
              <?php if ( $active === 'home' ) : ?>
                <button type="button" class="ak-nav-audio" id="ak-nav-audio-toggle" aria-label="Toggle V8 Exhaust Sound" title="Toggle BMW M4 V8 Sound" aria-pressed="false">
                  <span class="ak-wave" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                </button>
              <?php endif; ?>
              <a href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener" class="ak-nav-cta" data-ak-mag>Book Inspection</a>
              <button type="button" class="ak-nav-burger" id="ak-nav-burger" aria-label="Open menu">
                <i></i><i></i><i></i>
              </button>
            </div>
          </div>
        </header>
        <div class="ak-scroll-laser" id="ak-scroll-laser" aria-hidden="true"></div>
        <div class="ak-curtain" id="ak-curtain" aria-hidden="true"></div>

        <div class="ak-mob-drawer" id="ak-mob-drawer" aria-hidden="true">
          <div class="ak-mob-top">
            <span class="ak-nav-brand">
              <img src="<?php echo esc_url( $logo_svg ); ?>" alt="" class="ak-nav-logo-img" width="30" height="30" />
              <span class="ak-nav-wordmark">AK PPF SHIELD</span>
            </span>
            <button type="button" class="ak-mob-close" id="ak-mob-close" aria-label="Close menu">&times;</button>
          </div>
          <?php foreach ( $links as $k => $pair ) : ?>
            <a href="<?php echo esc_url( $pair[1] ); ?>"><?php echo esc_html( $pair[0] ); ?></a>
          <?php endforeach; ?>
          <a href="<?php echo esc_url( $wa_href ); ?>" target="_blank" rel="noopener" class="is-cta">Book Inspection on WhatsApp</a>
        </div>
        <?php
    }
}

if ( ! function_exists( 'ak_render_footer' ) ) {
    function ak_render_footer() {
        if ( ! empty( $GLOBALS['ak_footer_rendered'] ) ) {
            return;
        }
        $GLOBALS['ak_footer_rendered'] = true;

        $s        = AK_PPF_Settings::get();
        $wa       = preg_replace( '/\D+/', '', $s['whatsapp_number'] );
        $tag      = ! empty( $s['footer_tagline'] ) ? $s['footer_tagline'] : 'Jaipur\'s dust-controlled automotive protection studio specializing in 200um Self-Healing PPF, 9H/10H Ceramic Shield, and genuine OEM care.';
        $ig       = ! empty( $s['social_instagram'] ) ? $s['social_instagram'] : 'https://www.instagram.com/aditya._.khandelwalll/';
        $fb       = ! empty( $s['social_facebook'] ) ? $s['social_facebook'] : 'https://www.facebook.com/aditya.khandelwal.758737';
        $logo_svg = AK_SUITE_URL . 'assets/studio/ak-logo-shield.svg';
        ?>
        <footer class="ak-foot" id="ak-cinema-footer" role="contentinfo">
          <div class="ak-foot-laser" aria-hidden="true"></div>
          <div class="ak-foot-watermark" id="ak-foot-watermark" aria-hidden="true">AK PPF SHIELD</div>
          <div class="ak-foot-spotlight" aria-hidden="true"></div>

          <div class="ak-foot-in">
            <div class="ak-foot-col">
              <div class="ak-foot-brand">
                <img src="<?php echo esc_url( $logo_svg ); ?>" alt="AK PPF Shield" width="32" height="32" loading="lazy" />
                <span>AK PPF SHIELD</span>
              </div>
              <p><?php echo esc_html( $tag ); ?></p>
              <div class="ak-foot-social">
                <a href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener" data-ak-mag>Instagram</a>
                <a href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener" data-ak-mag>Facebook</a>
              </div>
            </div>

            <div class="ak-foot-col">
              <h4>Quick Links</h4>
              <ul class="ak-foot-list">
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                <li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
                <li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>">Gallery</a></li>
                <li><a href="<?php echo esc_url( home_url( '/payment/' ) ); ?>">Payment</a></li>
                <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
                <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a></li>
                <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
              </ul>
            </div>

            <div class="ak-foot-col">
              <h4>Core Services</h4>
              <ul class="ak-foot-list">
                <li><a href="<?php echo esc_url( home_url( '/services/gloss-ppf/' ) ); ?>">200&mu;m Gloss Clear PPF</a></li>
                <li><a href="<?php echo esc_url( home_url( '/services/matte-ppf/' ) ); ?>">Stealth Satin Matte PPF</a></li>
                <li><a href="<?php echo esc_url( home_url( '/services/ceramic-shield-10h/' ) ); ?>">9H/10H Ceramic Shield</a></li>
                <li><a href="<?php echo esc_url( home_url( '/services/luxury-detailing/' ) ); ?>">High-Tech Snow Foam Wash</a></li>
                <li><a href="<?php echo esc_url( home_url( '/services/window-film/' ) ); ?>">Window Film &amp; Screen Guard</a></li>
              </ul>
            </div>

            <div class="ak-foot-col">
              <h4>Jaipur Studio</h4>
              <p><?php echo esc_html( $s['address'] ); ?><br>
                <span class="ak-foot-live"><i class="ak-pulse-dot" aria-hidden="true"></i><?php echo esc_html( $s['hours'] ); ?></span><br>
                studio@akppfsheild.com
              </p>
              <div class="ak-foot-actions">
                <a href="<?php echo esc_url( 'https://wa.me/' . $wa ); ?>" target="_blank" rel="noopener" class="ak-foot-wa" data-ak-mag>WhatsApp</a>
                <a href="tel:+<?php echo esc_attr( $wa ); ?>" class="ak-foot-call" data-ak-mag>Call <?php echo esc_html( $s['phone_display'] ); ?></a>
                <a href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'AK PPF Shield ' . $s['address'] ) ); ?>" target="_blank" rel="noopener" class="ak-foot-call" data-ak-mag>Directions</a>
              </div>
            </div>
          </div>

          <div class="ak-foot-bottom">
            <span>&copy; 2026 AK PPF Shield. All Rights Reserved.</span>
            <span>Engineered in Jaipur, Rajasthan &bull; 100% Genuine Protection</span>
          </div>
        </footer>
        <?php
    }
}
