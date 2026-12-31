<?php
/**
 * AK PPF Shield Suite — Shortcodes for VANTA R Hero, Falcon Sign-In,
 * Aero Drift Service & Payment Stage, and Studio Home Sections.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AK_PPF_Shortcodes {

    public static function init() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'head_enqueue' ), 5 );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'dedupe_vendor_scripts' ), 999 );
        add_action( 'wp_print_scripts', array( __CLASS__, 'dedupe_vendor_scripts' ), 1 );
        add_filter( 'script_loader_tag', array( __CLASS__, 'defer_vendor_scripts' ), 10, 2 );
        add_action( 'wp_footer', array( __CLASS__, 'single_post_reading_ring' ), 25 );
        add_shortcode( 'ak_home_seo', array( __CLASS__, 'home_seo' ) );
        add_shortcode( 'ak_bmw_m4_showcase', array( __CLASS__, 'bmw_m4_showcase' ) );
        add_shortcode( 'ak_ppf_visualizer', array( __CLASS__, 'ppf_visualizer' ) );
        add_shortcode( 'ak_services_luxury', array( __CLASS__, 'services_luxury' ) );
        add_shortcode( 'ak_gallery_page', array( __CLASS__, 'gallery_page' ) );
        add_shortcode( 'ak_threejs_gallery', array( __CLASS__, 'threejs_gallery' ) );
        add_shortcode( 'ak_service_detail', array( __CLASS__, 'service_detail' ) );
        add_shortcode( 'ak_vanta_hero', array( __CLASS__, 'vanta_hero' ) );
        add_shortcode( 'ak_falcon_signin', array( __CLASS__, 'falcon_signin' ) );
        add_shortcode( 'ak_service_payment_stage', array( __CLASS__, 'services_luxury' ) );
        add_shortcode( 'ak_distill_payment', array( __CLASS__, 'distill_payment' ) );
        add_shortcode( 'ak_studio_home_sections', array( __CLASS__, 'home_sections' ) );
        add_shortcode( 'ak_services_faq', array( __CLASS__, 'services_faq' ) );
        add_shortcode( 'ak_about_page', array( __CLASS__, 'about_page' ) );
        add_shortcode( 'ak_blog_page', array( __CLASS__, 'blog_page' ) );
        add_shortcode( 'ak_contact_page', array( __CLASS__, 'contact_page' ) );
    }

    public static function head_enqueue() {
        // Enqueue core fonts & stylesheets cleanly in <head> (never late in footer -> zero FOUC)
        self::chrome_assets();
        if ( is_front_page() ) {
            wp_enqueue_style( 'ak-home-seo-css', AK_SUITE_URL . 'assets/home-seo.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        } elseif ( is_page( 'services' ) ) {
            wp_enqueue_style( 'ak-srv-lux-css', AK_SUITE_URL . 'assets/services-luxury.css', array( 'ak-motion-css' ), AK_SUITE_VER );
            wp_enqueue_style( 'ak-ppf-vis-css', AK_SUITE_URL . 'assets/ppf-visualizer.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        } elseif ( is_page( 'about-us' ) ) {
            wp_enqueue_style( 'ak-inspection-bay-css', AK_SUITE_URL . 'assets/studio-inspection-bay.css', array( 'ak-motion-css' ), AK_SUITE_VER );
            wp_enqueue_script( 'ak-inspection-bay-js', AK_SUITE_URL . 'assets/studio-inspection-bay.js', array(), AK_SUITE_VER, true );
        } elseif ( is_page( 'gallery' ) ) {
            wp_enqueue_style( 'ak-gs-css', AK_SUITE_URL . 'assets/gallery-services.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        } elseif ( is_page( array( 'blog', 'about-us', 'contact' ) ) || is_single() ) {
            wp_enqueue_style( 'ak-ed-css', AK_SUITE_URL . 'assets/editorial.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        }
    }

    public static function defer_vendor_scripts( $tag, $handle ) {
        if ( in_array( $handle, array( 'ak-lenis', 'ak-gsap', 'ak-scrolltrigger', 'ak-three', 'ak-motion-js', 'ak-chrome-js', 'ak-awwwards-js', 'ak-bmw-m4-js', 'ak-ppf-vis-js', 'ak-inspection-bay-js', 'ak-ppf-booking', 'ak-ppf-app', 'ak-ppf-webgl', 'contact-form-7', 'ht_ctc_app_js', 'google_gtagjs', 'gtag' ), true ) ) {
            if ( strpos( $tag, ' defer' ) === false ) {
                return str_replace( ' src=', ' defer src=', $tag );
            }
        }
        return $tag;
    }

    public static function single_post_reading_ring() {
        if ( ! is_single() ) {
            return;
        }
        ?>
        <div class="ak-read-ring" id="ak-read-ring" aria-label="Reading progress">
          <svg viewBox="0 0 48 48">
            <circle class="ak-rr-bg" cx="24" cy="24" r="20" />
            <circle class="ak-rr-fg" id="ak-rr-fg" cx="24" cy="24" r="20" />
          </svg>
          <span id="ak-rr-pct">0%</span>
        </div>
        <style>
          .ak-read-ring{position:fixed;bottom:148px;right:24px;width:48px;height:48px;border-radius:50%;background:rgba(12,13,17,.9);backdrop-filter:blur(10px);z-index:94;display:grid;place-items:center;border:1px solid rgba(223,192,125,.35);}
          .ak-read-ring svg{position:absolute;inset:0;width:100%;height:100%;transform:rotate(-90deg);}
          .ak-read-ring circle{fill:none;stroke-width:3;}
          .ak-rr-bg{stroke:rgba(255,255,255,.12);}
          .ak-rr-fg{stroke:#DFC07D;stroke-dasharray:125.66;stroke-dashoffset:125.66;transition:stroke-dashoffset .12s linear;}
          .ak-read-ring span{font-family:'Inter Tight',sans-serif;font-size:10px;font-weight:700;color:#DFC07D;}
        </style>
        <script>
          (function(){var fg=document.getElementById('ak-rr-fg'),pt=document.getElementById('ak-rr-pct'),C=125.66;if(!fg)return;function u(){var d=document.documentElement,m=Math.max(1,d.scrollHeight-window.innerHeight),p=Math.max(0,Math.min(1,window.scrollY/m));fg.style.strokeDashoffset=(C*(1-p)).toFixed(2);if(pt)pt.textContent=Math.round(p*100)+'%';}window.addEventListener('scroll',u,{passive:true});u();})();
        </script>
        <?php
    }

    public static function dedupe_vendor_scripts() {
        // Remove duplicate theme handles so GSAP 3.12.5, ScrollTrigger 3.12.5, Lenis 1.1.18, and Three.js r128 load strictly ONCE
        foreach ( array( 'gsap', 'gsap-scrolltrigger', 'lenis', 'threejs', 'wpr-addons-js', 'jarallax', 'parallax', 'particles', 'vanilla-tilt' ) as $dup ) {
            if ( wp_script_is( $dup, 'enqueued' ) || wp_script_is( $dup, 'registered' ) ) {
                wp_dequeue_script( $dup );
                wp_deregister_script( $dup );
            }
        }
        foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'hostinger-reach-subscription-block', 'wpr-text-animations-css', 'wpr-addons-css' ) as $bloat_css ) {
            if ( wp_style_is( $bloat_css, 'enqueued' ) || wp_style_is( $bloat_css, 'registered' ) ) {
                wp_dequeue_style( $bloat_css );
                wp_deregister_style( $bloat_css );
            }
        }
    }

    private static function chrome_assets() {
        wp_enqueue_style( 'ak-core-fonts', 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap', array(), null );
        wp_enqueue_style( 'ak-chrome-css', AK_SUITE_URL . 'assets/unified-chrome.css', array( 'ak-core-fonts' ), AK_SUITE_VER );
        wp_enqueue_style( 'ak-motion-css', AK_SUITE_URL . 'assets/ak-motion-engine.css', array( 'ak-chrome-css' ), AK_SUITE_VER );
        wp_enqueue_style( 'ak-awwwards-css', AK_SUITE_URL . 'assets/ak-awwwards-layer.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-lenis', 'https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js', array(), '1.1.18', true );
        wp_enqueue_script( 'ak-gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
        wp_enqueue_script( 'ak-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'ak-gsap' ), '3.12.5', true );
        wp_enqueue_script( 'ak-three', 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js', array(), '0.128.0', true );
        wp_enqueue_script( 'ak-chrome-js', AK_SUITE_URL . 'assets/unified-chrome.js', array(), AK_SUITE_VER, true );
        wp_enqueue_script( 'ak-motion-js', AK_SUITE_URL . 'assets/ak-motion-engine.js', array( 'ak-lenis', 'ak-gsap', 'ak-scrolltrigger' ), AK_SUITE_VER, true );
        wp_enqueue_script( 'ak-awwwards-js', AK_SUITE_URL . 'assets/ak-awwwards-layer.js', array( 'ak-gsap', 'ak-scrolltrigger', 'ak-three' ), AK_SUITE_VER, true );
    }

    public static function bmw_m4_showcase() {
        self::chrome_assets();
        wp_enqueue_script( 'ak-bmw-m4-js', AK_SUITE_URL . 'assets/bmw-m4-showcase.js', array(), AK_SUITE_VER, true );
        ob_start();
        include AK_SUITE_DIR . 'templates/bmw-m4-showcase.php';
        return ob_get_clean();
    }

    public static function ppf_visualizer() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-ppf-vis-css', AK_SUITE_URL . 'assets/ppf-visualizer.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-ppf-vis-js', AK_SUITE_URL . 'assets/ppf-visualizer.js', array(), AK_SUITE_VER, true );
        ob_start();
        include AK_SUITE_DIR . 'templates/ppf-visualizer.php';
        return ob_get_clean();
    }

    public static function services_luxury() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-srv-lux-css', AK_SUITE_URL . 'assets/services-luxury.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-srv-lux-js', AK_SUITE_URL . 'assets/services-luxury.js', array( 'ak-motion-js' ), AK_SUITE_VER, true );
        $s = AK_PPF_Settings::get();
        wp_localize_script( 'ak-srv-lux-js', 'AK_SRV_DATA', array(
            'bookingUrl'  => esc_url_raw( rest_url( 'ak-ppf/v1/create-booking' ) ),
            'callbackUrl' => esc_url_raw( rest_url( 'ak-ppf/v1/quick-callback' ) ),
            'whatsapp'    => preg_replace( '/\D+/', '', $s['whatsapp_number'] ),
            'nonce'       => wp_create_nonce( 'wp_rest' ),
        ) );
        ob_start();
        include AK_SUITE_DIR . 'templates/services-luxury.php';
        return ob_get_clean();
    }

    private static function ed_assets() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-ed-css', AK_SUITE_URL . 'assets/editorial.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-ed-js', AK_SUITE_URL . 'assets/editorial.js', array( 'ak-motion-js' ), AK_SUITE_VER, true );
        require_once AK_SUITE_DIR . 'templates/pages-editorial.php';
    }

    public static function home_seo() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-home-seo-css', AK_SUITE_URL . 'assets/home-seo.css', array( 'ak-motion-css' ), AK_SUITE_VER );
        ob_start();
        include AK_SUITE_DIR . 'templates/home-seo.php';
        return ob_get_clean();
    }

    public static function threejs_gallery() {
        self::chrome_assets();
        ob_start();
        include AK_SUITE_DIR . 'templates/threejs-gallery.php';
        return ob_get_clean();
    }

    public static function gallery_page() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-gs-css', AK_SUITE_URL . 'assets/gallery-services.css', array( 'ak-chrome-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-gs-js', AK_SUITE_URL . 'assets/gallery-services.js', array(), AK_SUITE_VER, true );
        require_once AK_SUITE_DIR . 'templates/gallery-and-services.php';
        ob_start();
        ak_render_gallery_page();
        return ob_get_clean();
    }

    public static function service_detail( $atts ) {
        $atts = shortcode_atts( array( 'slug' => 'ppf' ), $atts, 'ak_service_detail' );
        self::chrome_assets();
        wp_enqueue_style( 'ak-home-seo-css', AK_SUITE_URL . 'assets/home-seo.css', array( 'ak-chrome-css' ), AK_SUITE_VER );
        wp_enqueue_style( 'ak-gs-css', AK_SUITE_URL . 'assets/gallery-services.css', array( 'ak-chrome-css', 'ak-home-seo-css' ), AK_SUITE_VER );
        require_once AK_SUITE_DIR . 'templates/gallery-and-services.php';
        ob_start();
        ak_render_service_detail( sanitize_key( $atts['slug'] ) );
        return ob_get_clean();
    }

    public static function services_faq() { self::ed_assets(); ob_start(); ak_render_services_faq(); return ob_get_clean(); }
    public static function about_page()   { self::ed_assets(); ob_start(); ak_render_about_page();   return ob_get_clean(); }
    public static function blog_page()    { self::ed_assets(); ob_start(); ak_render_blog_page();    return ob_get_clean(); }
    public static function contact_page() { self::ed_assets(); ob_start(); ak_render_contact_page(); return ob_get_clean(); }

    public static function vanta_hero() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-vanta-css', AK_SUITE_URL . 'assets/vanta-hero/vanta-hero.css', array( 'ak-chrome-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-vanta-js', AK_SUITE_URL . 'assets/vanta-hero/vanta-hero.js', array(), AK_SUITE_VER, true );
        wp_localize_script( 'ak-vanta-js', 'AK_VANTA_CFG', array(
            'homeUrl'     => home_url( '/' ),
            'servicesUrl' => home_url( '/services/' ),
            'aboutUrl'    => home_url( '/about-us/' ),
            'blogUrl'     => home_url( '/blog/' ),
            'contactUrl'  => home_url( '/contact/' ),
            'brand'       => AK_PPF_Settings::opt( 'brand_name', 'AK PPF SHIELD' ),
        ) );
        ob_start();
        include AK_SUITE_DIR . 'templates/vanta-hero.php';
        return ob_get_clean();
    }

    public static function falcon_signin() {
        // Sign-In screen removed: never enqueue Falcon CSS/JS/video on the frontend
        return '';
    }

    public static function aero_stage() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-aero-font', 'https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;600;700;800;900&display=swap', array(), null );
        wp_enqueue_style( 'ak-aero-css', AK_SUITE_URL . 'assets/aero-service-payment/aero-stage.css', array( 'ak-aero-font', 'ak-chrome-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-aero-js', AK_SUITE_URL . 'assets/aero-service-payment/aero-stage.js', array( 'ak-chrome-js' ), AK_SUITE_VER, true );

        $s = AK_PPF_Settings::get();
        wp_localize_script( 'ak-aero-js', 'AK_AERO_DATA', array(
            'brand'         => $s['brand_name'],
            'milestone'     => intval( $s['pickup_milestone'] ),
            'points'        => intval( $s['loyalty_points'] ),
            'services'      => array_values( $s['services'] ),
            'payments'      => array_values( $s['payments'] ),
            'consultations' => array_values( $s['consultations'] ),
            'upiId'         => $s['upi_id'],
            'razorpayKey'   => $s['razorpay_key'],
            'whatsapp'      => preg_replace( '/\D+/', '', $s['whatsapp_number'] ),
            'defaultCity'   => $s['city_default'],
            'bookingUrl'    => esc_url_raw( rest_url( 'ak-ppf/v1/create-booking' ) ),
            'paymentUrl'    => home_url( '/payment/' ),
            'homeUrl'       => home_url( '/' ),
            'nonce'         => wp_create_nonce( 'wp_rest' ),
            'preselect'     => sanitize_key( wp_unslash( $_GET['service'] ?? '' ) ),
        ) );
        ob_start();
        include AK_SUITE_DIR . 'templates/aero-stage.php';
        return ob_get_clean();
    }

    public static function distill_payment() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-distill-fonts', 'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&display=swap', array(), null );
        wp_enqueue_style( 'ak-distill-css', AK_SUITE_URL . 'assets/distill-payment/distill-payment.css', array( 'ak-chrome-css', 'ak-distill-fonts' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-distill-js', AK_SUITE_URL . 'assets/distill-payment/distill-payment.js', array( 'ak-chrome-js' ), AK_SUITE_VER, true );

        $s = AK_PPF_Settings::get();
        wp_localize_script( 'ak-distill-js', 'AK_DISTILL_DATA', array(
            'brand'         => $s['brand_name'],
            'upiId'         => $s['upi_id'],
            'defaultCity'   => $s['city_default'],
            'bookingUrl'    => esc_url_raw( rest_url( 'ak-ppf/v1/create-booking' ) ),
            'nonce'         => wp_create_nonce( 'wp_rest' ),
            'consultations' => array_values( $s['consultations'] ),
            'methods'       => array(
                array( 'num' => '01', 'id' => 'upi',        'name' => 'UPI Express',              'badge' => '0% FEE',     'meta' => '0.4s verify',  'desc' => 'Instant GPay, PhonePe & Paytm dynamic QR checkout with zero transaction fee.' ),
                array( 'num' => '02', 'id' => 'card',       'name' => 'Credit & Debit Cards',     'badge' => 'NO-COST EMI','meta' => '256-bit SSL',  'desc' => 'Visa, Mastercard & RuPay cards secured with bank-grade encryption.' ),
                array( 'num' => '03', 'id' => 'razorpay',   'name' => 'Razorpay All-in-One',      'badge' => '99.9% OK',   'meta' => 'GST Invoice',  'desc' => 'Unified gateway supporting cards, UPI, wallets, net banking & PCI-DSS compliance.' ),
                array( 'num' => '04', 'id' => 'netbanking', 'name' => 'Direct Net Banking',       'badge' => '50+ BANKS',  'meta' => 'Direct Debit', 'desc' => 'HDFC, ICICI, SBI, Axis, Kotak and all major Indian banks supported.' ),
                array( 'num' => '05', 'id' => 'consult',    'name' => 'Paid Expert Consultation', 'badge' => '₹299+',      'meta' => 'Fee Adjusted', 'desc' => 'Video Check ₹299 · Thickness Audit ₹499 · Master PPF + Ceramic Plan ₹999.' ),
                array( 'num' => '06', 'id' => 'studio',     'name' => 'Pay at Studio',            'badge' => '₹0 ADVANCE', 'meta' => 'Jaipur Bay',   'desc' => 'Lock your bay slot today, inspect the film live, and pay comfortably on delivery.' ),
            ),
        ) );
        ob_start();
        include AK_SUITE_DIR . 'templates/distill-payment.php';
        return ob_get_clean();
    }

    public static function home_sections() {
        self::chrome_assets();
        wp_enqueue_style( 'ak-home-css', AK_SUITE_URL . 'assets/home-sections.css', array( 'ak-chrome-css' ), AK_SUITE_VER );
        wp_enqueue_script( 'ak-three', 'https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js', array(), '0.160.0', true );
        wp_enqueue_script( 'ak-home-js', AK_SUITE_URL . 'assets/home-sections.js', array( 'ak-three' ), AK_SUITE_VER, true );
        ob_start();
        include AK_SUITE_DIR . 'templates/home-sections.php';
        return ob_get_clean();
    }
}

AK_PPF_Shortcodes::init();
