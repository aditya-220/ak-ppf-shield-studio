<?php
/**
 * Plugin Name: AK PPF Shield Suite
 * Plugin URI: https://akppfsheild.com
 * Description: Complete AK PPF SHIELD interactive suite — Exact VANTA R 4-Step Car Configurator Hero (NO video), Three.js 3D Shield Lab, Exact Aero Drift Service Picker, Distill Laser Payment Stage, Elementor Widgets, LocalBusiness JSON-LD Schema, and Google Sheets Auto-Sync.
 * Version: 4.8.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: AK PPF Shield
 * Text Domain: ak-ppf-shield-suite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'AK_SUITE_VER', '4.8.1' );
define( 'AK_SUITE_DIR', plugin_dir_path( __FILE__ ) );
define( 'AK_SUITE_URL', plugin_dir_url( __FILE__ ) );

// Optional Analytics & Search Console Constants (guarded so Site Kit never duplicates)
if ( ! defined( 'AK_GSC_VERIFICATION_TAG' ) ) {
    define( 'AK_GSC_VERIFICATION_TAG', '' ); // Optional: Google Search Console verification token
}
if ( ! defined( 'AK_GA4_MEASUREMENT_ID' ) ) {
    define( 'AK_GA4_MEASUREMENT_ID', '' ); // Optional: 'G-XXXXXXXXXX' (auto-skipped if Site Kit is active)
}
if ( ! defined( 'AK_CLARITY_PROJECT_ID' ) ) {
    define( 'AK_CLARITY_PROJECT_ID', '' ); // Optional: Microsoft Clarity Project ID
}
// Highlighted Editable Studio Street Address (update with exact shop no, road, area)
if ( ! defined( 'AK_STUDIO_STREET_ADDRESS' ) ) {
    define( 'AK_STUDIO_STREET_ADDRESS', '[ADD EXACT SHOP NO, ROAD, AREA, JAIPUR 3020XX]' );
}

require_once AK_SUITE_DIR . 'includes/class-ak-settings.php';
require_once AK_SUITE_DIR . 'includes/class-ak-rest.php';
require_once AK_SUITE_DIR . 'includes/class-ak-shortcodes.php';
require_once AK_SUITE_DIR . 'includes/class-ak-schema.php';
require_once AK_SUITE_DIR . 'includes/class-ak-provision.php';
require_once AK_SUITE_DIR . 'templates/unified-chrome.php';

// Sign-In page removed: cleanly 301 redirect legacy /sign-in/ hits straight to Home (no login wall on site)
add_action( 'template_redirect', function () {
    if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
        return;
    }
    $path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
    if ( $path && preg_match( '#^/sign-in/?$#i', $path ) ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
}, 5 );

// Elementor Widgets (registered cleanly if Elementor is loaded)
add_action( 'elementor/widgets/register', function ( $widgets_manager ) {
    if ( file_exists( AK_SUITE_DIR . 'includes/class-ak-elementor.php' ) ) {
        require_once AK_SUITE_DIR . 'includes/class-ak-elementor.php';
        $widgets_manager->register( new \AK_PPF_Widget_Vanta_Hero() );
        $widgets_manager->register( new \AK_PPF_Widget_Falcon_Signin() );
        $widgets_manager->register( new \AK_PPF_Widget_Aero_Stage() );
        $widgets_manager->register( new \AK_PPF_Widget_Home_Sections() );
    }
} );

// Full-screen blank canvas page template for Sign In & standalone interactive pages
add_filter( 'theme_page_templates', function ( $templates ) {
    $templates['ak-suite-blank-canvas.php'] = 'AK PPF Shield — Full-Screen Canvas';
    return $templates;
} );

add_filter( 'template_include', function ( $template ) {
    if ( is_page() ) {
        $chosen = get_post_meta( get_queried_object_id(), '_wp_page_template', true );
        if ( $chosen === 'ak-suite-blank-canvas.php' ) {
            $file = AK_SUITE_DIR . 'templates/blank-canvas.php';
            if ( file_exists( $file ) ) {
                return $file;
            }
        }
    }
    return $template;
}, 99 );

// Ensure core pages exist on plugin activation (without overwriting existing user copy)
register_activation_hook( __FILE__, function () {
    $pages = array(
        'home'     => array( 'title' => 'Home',              'content' => '[ak_vanta_hero][ak_studio_home_sections]', 'tpl' => 'ak-suite-blank-canvas.php' ),
        'services' => array( 'title' => 'Services',          'content' => '[ak_service_payment_stage][ak_services_faq]', 'tpl' => 'ak-suite-blank-canvas.php' ),
        'payment'  => array( 'title' => 'Payment',           'content' => '[ak_distill_payment]',                     'tpl' => 'ak-suite-blank-canvas.php' ),
        'about-us' => array( 'title' => 'About Us',          'content' => '[ak_about_page]',                          'tpl' => 'ak-suite-blank-canvas.php' ),
        'blog'     => array( 'title' => 'Blog',              'content' => '[ak_blog_page]',                           'tpl' => 'ak-suite-blank-canvas.php' ),
        'contact'  => array( 'title' => 'Contact',           'content' => '[ak_contact_page]',                        'tpl' => 'ak-suite-blank-canvas.php' ),
    );
    $ids = array();
    foreach ( $pages as $slug => $meta ) {
        $found = get_page_by_path( $slug );
        if ( $found ) {
            $ids[ $slug ] = $found->ID;
        } else {
            $ids[ $slug ] = wp_insert_post( array(
                'post_title'   => $meta['title'],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => $meta['content'],
            ) );
        }
        if ( ! empty( $ids[ $slug ] ) && ! is_wp_error( $ids[ $slug ] ) && ! empty( $meta['tpl'] ) ) {
            update_post_meta( $ids[ $slug ], '_wp_page_template', $meta['tpl'] );
        }
    }
    flush_rewrite_rules();
} );
