<?php
/**
 * AK PPF Shield Suite — Idempotent Live Site Provisioner (v7).
 * Runs automatically ONCE on init when option ak_ppf_prov_v7 != 'done'.
 * Configures all 6 pages, static front page, nav menu, permalinks,
 * 2 SEO blog posts, and Rank Math SEO meta tags + Jaipur keywords.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AK_PPF_Provision {

    const FLAG = 'ak_ppf_prov_v11';

    public static function init() {
        add_action( 'init', array( __CLASS__, 'maybe_run' ), 30 );
    }

    public static function maybe_run() {
        if ( get_option( self::FLAG ) === 'done' ) {
            return;
        }
        self::run();
        update_option( self::FLAG, 'done' );
    }

    public static function run() {
        // 1. Clean SEO Permalinks + Ensure main domain is ALWAYS indexable (blog_public = 1)
        update_option( 'permalink_structure', '/%postname%/' );
        update_option( 'blog_public', 1 );
        update_option( 'blogname', 'AK PPF Shield' );
        update_option( 'blogdescription', 'Self-Healing PPF, 9H/10H Ceramic Shield & Luxury Detailing in Jaipur' );

        // 2. Ensure all 6 core pages exist & have exact templates + shortcodes
        $pages_spec = array(
            'home' => array(
                'title'   => 'Home',
                'content' => '[ak_home_seo]',
                'tpl'     => 'ak-suite-blank-canvas.php',
                'seo_t'   => 'AK PPF Shield | Best Car PPF & Ceramic Coating Studio in Jaipur',
                'seo_d'   => '200um Self-Healing PPF, 9H/10H Ceramic Coating, Paint Correction & Luxury Car Detailing in Jaipur, Rajasthan. Up to 10-year warranty & free 15km pickup.',
                'seo_kw'  => 'Car PPF Coating in Jaipur',
            ),
            'gallery' => array(
                'title'   => 'Gallery',
                'content' => '[ak_gallery_page]',
                'tpl'     => 'ak-suite-blank-canvas.php',
                'seo_t'   => 'Studio Gallery | Real PPF & Ceramic Installs — AK PPF Shield Jaipur',
                'seo_d'   => 'Explore full-body PPF, Matte Stealth wraps, 9H/10H Ceramic Shield, High-Tech Foam Washing & Screen Protection installs at AK PPF Shield Jaipur.',
                'seo_kw'  => 'PPF Gallery Jaipur',
            ),
            'services' => array(
                'title'   => 'Services',
                'content' => '[ak_services_luxury]',
                'tpl'     => 'ak-suite-blank-canvas.php',
                'seo_t'   => 'Services & Direct Booking | Matte & Gloss PPF, Ceramic Shield Jaipur',
                'seo_d'   => 'Choose Matte PPF, Gloss PPF, 9H/10H Ceramic Shield, Scratch-Free Screen Protector, High-Tech Snow Foam Jet Wash, OEM Parts, OBD Health & Oil Service.',
                'seo_kw'  => 'Matte and Gloss PPF Jaipur',
            ),
            'payment' => array(
                'title'   => 'Payment',
                'content' => '[ak_distill_payment]',
                'tpl'     => 'ak-suite-blank-canvas.php',
                'seo_t'   => 'Secure Payment & Checkout | AK PPF Shield Jaipur',
                'seo_d'   => 'Book and pay securely via UPI Express (0% fee), Cards, Razorpay, Net Banking, Paid Consultation (₹299/₹499/₹999), or Pay at Studio (₹0 advance).',
                'seo_kw'  => 'AK PPF Shield Payment Booking',
            ),
            'about-us' => array(
                'title'   => 'About Us',
                'content' => '[ak_about_page]',
                'tpl'     => 'ak-suite-blank-canvas.php',
                'seo_t'   => 'About AK PPF Shield | Dust-Controlled Car Detailing Studio Jaipur',
                'seo_d'   => 'Meet AK PPF Shield — Jaipur luxury car protection studio featuring dust-controlled hexagonal LED bays, genuine OEM parts warranty, and certified installers.',
                'seo_kw'  => 'Car Detailing Studio Jaipur',
            ),
            'blog' => array(
                'title'   => 'Blog',
                'content' => '[ak_blog_page]',
                'tpl'     => 'ak-suite-blank-canvas.php',
                'seo_t'   => 'Car Care Blog | PPF Guides, Ceramic Coating & Detailing Tips India',
                'seo_d'   => 'Expert guides on Self-Healing PPF, 9H Ceramic Coating vs PPF, car maintenance, and detailing tips crafted for Indian roads.',
                'seo_kw'  => '9H Ceramic Coating Jaipur',
            ),
            'contact' => array(
                'title'   => 'Contact',
                'content' => '[ak_contact_page]',
                'tpl'     => 'ak-suite-blank-canvas.php',
                'seo_t'   => 'Contact AK PPF Shield | Jaipur Detailing Studio & WhatsApp Booking',
                'seo_d'   => 'Visit AK PPF Shield in Jaipur, Rajasthan. Call or WhatsApp +91 89057 59381 for PPF quotes, ceramic shield bookings, screen protectors, or instant callback.',
                'seo_kw'  => 'AK PPF Shield Jaipur',
            ),
        );

        $page_ids = array();
        foreach ( $pages_spec as $slug => $meta ) {
            $existing = get_page_by_path( $slug );
            if ( $existing ) {
                $pid = $existing->ID;
                wp_update_post( array(
                    'ID'           => $pid,
                    'post_title'   => $meta['title'],
                    'post_status'  => 'publish',
                    'post_content' => $meta['content'],
                ) );
            } else {
                $pid = wp_insert_post( array(
                    'post_title'   => $meta['title'],
                    'post_name'    => $slug,
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                    'post_content' => $meta['content'],
                ) );
            }
            if ( $pid && ! is_wp_error( $pid ) ) {
                $page_ids[ $slug ] = $pid;
                update_post_meta( $pid, '_wp_page_template', $meta['tpl'] );
                // Remove ALL stale Elementor data so old layouts can NEVER override shortcodes
                delete_post_meta( $pid, '_elementor_edit_mode' );
                delete_post_meta( $pid, '_elementor_data' );
                delete_post_meta( $pid, '_elementor_css' );
                delete_post_meta( $pid, '_elementor_page_assets' );
                delete_post_meta( $pid, '_elementor_template_type' );
                update_post_meta( $pid, 'rank_math_title', $meta['seo_t'] );
                update_post_meta( $pid, 'rank_math_description', $meta['seo_d'] );
                update_post_meta( $pid, 'rank_math_focus_keyword', $meta['seo_kw'] );
            }
        }

        // Unpublish/trash legacy pages (landing-page, sign-in) so they never appear in menus/sitemaps
        foreach ( array( 'landing-page', 'sign-in' ) as $legacy_slug ) {
            $old_pg = get_page_by_path( $legacy_slug );
            if ( $old_pg && $old_pg->post_status !== 'trash' ) {
                wp_trash_post( $old_pg->ID );
            }
        }

        // Delete any duplicate Jaipur Heat posts (-2 slug or same decoded title)
        $dup_slug = get_page_by_path( 'protecting-flagship-paint-jaipur-heat-dust-2', OBJECT, 'post' );
        if ( $dup_slug && ! is_wp_error( $dup_slug ) ) {
            wp_delete_post( $dup_slug->ID, true );
        }
        $all_posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1 ) );
        $seen_titles = array();
        foreach ( $all_posts as $ap ) {
            if ( preg_match( '/-\d+$/', $ap->post_name ) ) {
                wp_delete_post( $ap->ID, true );
                continue;
            }
            $t_key = sanitize_title( wp_strip_all_tags( html_entity_decode( $ap->post_title, ENT_QUOTES, 'UTF-8' ) ) );
            if ( isset( $seen_titles[ $t_key ] ) ) {
                wp_delete_post( $ap->ID, true );
            } else {
                $seen_titles[ $t_key ] = $ap->ID;
            }
        }
        $hello_post = get_page_by_path( 'hello-world', OBJECT, 'post' );
        if ( $hello_post && ! is_wp_error( $hello_post ) ) {
            wp_delete_post( $hello_post->ID, true );
        }

        // Create / update 9 SEO Service & Comparison child pages under /services/
        $svc_parent_id = ! empty( $page_ids['services'] ) ? intval( $page_ids['services'] ) : 0;
        $child_pages   = array(
            'ppf'                => array( 'Self-Healing PPF',      'Self-Healing PPF in Jaipur | 200um TPU — AK PPF Shield' ),
            'matte-ppf'          => array( 'Matte PPF',             'Matte Stealth PPF in Jaipur | Satin Finish — AK PPF Shield' ),
            'gloss-ppf'          => array( 'Gloss PPF',             'Mirror Gloss PPF in Jaipur | Liquid Glass — AK PPF Shield' ),
            'ceramic-coating'    => array( 'Ceramic Coating 9H',    '9H Ceramic Coating in Jaipur | Hydrophobic Shield — AK PPF Shield' ),
            'ceramic-shield-10h' => array( 'Ceramic Shield 10H',    '10H Ceramic Shield in Jaipur | IR Cured — AK PPF Shield' ),
            'paint-correction'   => array( 'Paint Correction',      'Paint Correction in Jaipur | Swirl Removal — AK PPF Shield' ),
            'luxury-detailing'   => array( 'Luxury Detailing',      'Luxury Car Detailing & Foam Washing Jaipur — AK PPF Shield' ),
            'window-film'        => array( 'Window Film',           'Heat Rejection Window Film in Jaipur — AK PPF Shield' ),
            'ppf-vs-ceramic'     => array( 'PPF vs Ceramic',        'PPF vs Ceramic Coating in Jaipur | Guide — AK PPF Shield' ),
        );
        if ( $svc_parent_id ) {
            foreach ( $child_pages as $cslug => $cmeta ) {
                $existing_c = get_page_by_path( 'services/' . $cslug );
                $c_args     = array(
                    'post_title'   => $cmeta[0],
                    'post_name'    => $cslug,
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                    'post_parent'  => $svc_parent_id,
                    'post_content' => '[ak_service_detail slug="' . $cslug . '"]',
                );
                if ( $existing_c ) {
                    $c_args['ID'] = $existing_c->ID;
                    $cid = wp_update_post( $c_args );
                } else {
                    $cid = wp_insert_post( $c_args );
                }
                if ( $cid && ! is_wp_error( $cid ) ) {
                    update_post_meta( $cid, '_wp_page_template', 'ak-suite-blank-canvas.php' );
                    update_post_meta( $cid, 'rank_math_title', $cmeta[1] );
                    delete_post_meta( $cid, '_elementor_edit_mode' );
                    delete_post_meta( $cid, '_elementor_data' );
                }
            }
        }

        // Force-disable legacy entry gate flag in saved settings
        $ak_opts = get_option( AK_PPF_Settings::OPTION_KEY, array() );
        if ( is_array( $ak_opts ) ) {
            $ak_opts['entry_gate_enabled'] = '0';
            update_option( AK_PPF_Settings::OPTION_KEY, $ak_opts );
        }

        // 3. Static Front Page = Home (and keep /blog/ using our clean [ak_blog_page] template)
        if ( ! empty( $page_ids['home'] ) ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $page_ids['home'] );
            update_option( 'page_for_posts', 0 );
        }

        // Flush Elementor CSS cache, WP Object Cache & LiteSpeed Cache
        if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }
        if ( function_exists( 'wp_cache_flush' ) ) {
            wp_cache_flush();
        }
        if ( has_action( 'litespeed_purge_all' ) ) {
            do_action( 'litespeed_purge_all' );
        }

        // 4. Clean Navigation Menu (ONLY Home, Services, Payment, About Us, Blog, Contact)
        // First purge any legacy Landing Page / Gallery / Sign In / Account items from ALL existing menus
        $all_menus = wp_get_nav_menus();
        if ( is_array( $all_menus ) ) {
            foreach ( $all_menus as $m ) {
                $m_items = wp_get_nav_menu_items( $m->term_id );
                if ( is_array( $m_items ) ) {
                    foreach ( $m_items as $it ) {
                        $t_low = strtolower( trim( $it->title ) );
                        if ( strpos( $t_low, 'landing' ) !== false || $t_low === 'gallery' || preg_match( '/^(sign\s*in|log\s*in|login|logout|account)$/i', $t_low ) ) {
                            wp_delete_post( $it->ID, true );
                        }
                    }
                }
            }
        }
        $menu_name = 'AK PPF Primary';
        $menu_obj  = wp_get_nav_menu_object( $menu_name );
        if ( $menu_obj ) {
            $menu_id = $menu_obj->term_id;
            $items   = wp_get_nav_menu_items( $menu_id );
            if ( is_array( $items ) ) {
                foreach ( $items as $it ) {
                    wp_delete_post( $it->ID, true );
                }
            }
        } else {
            $menu_id = wp_create_nav_menu( $menu_name );
        }
        if ( ! is_wp_error( $menu_id ) ) {
            foreach ( array( 'home', 'services', 'gallery', 'payment', 'blog', 'about-us', 'contact' ) as $slug ) {
                if ( ! empty( $page_ids[ $slug ] ) ) {
                    wp_update_nav_menu_item( $menu_id, 0, array(
                        'menu-item-title'     => $pages_spec[ $slug ]['title'],
                        'menu-item-object'    => 'page',
                        'menu-item-object-id' => $page_ids[ $slug ],
                        'menu-item-type'      => 'post_type',
                        'menu-item-status'    => 'publish',
                    ) );
                }
            }
            $locs       = get_theme_mod( 'nav_menu_locations', array() );
            $registered = get_registered_nav_menus();
            $locs['primary'] = $menu_id;
            foreach ( array_keys( $registered ) as $loc_key ) {
                if ( preg_match( '/primary|header|main|menu-1|top/i', $loc_key ) ) {
                    $locs[ $loc_key ] = $menu_id;
                }
            }
            set_theme_mod( 'nav_menu_locations', $locs );
        }

        // 5. Publish / update 6 SEO-optimized blog posts across ALL 3 categories (2x PPF Science, 2x Ceramic Tech, 2x Jaipur Care)
        $get_cat = function ( $name ) {
            $t = term_exists( $name, 'category' );
            if ( $t ) {
                return is_array( $t ) ? intval( $t['term_id'] ) : intval( $t );
            }
            $new = wp_insert_term( $name, 'category' );
            return is_wp_error( $new ) ? 0 : intval( $new['term_id'] );
        };
        $cat_ppf    = $get_cat( 'PPF Science' );
        $cat_cer    = $get_cat( 'Ceramic Tech' );
        $cat_jaipur = $get_cat( 'Jaipur Care' );
        $studio_url = AK_SUITE_URL . 'assets/studio/';

        $posts_spec = array(
            array(
                'slug'    => 'protecting-flagship-paint-jaipur-heat-dust',
                'title'   => 'Protecting Flagship Paint from 46°C Jaipur Heat & Fine Desert Dust',
                'cat'     => $cat_jaipur,
                'img'     => $studio_url . 'maybach-gls600-ceramic.webp',
                'seo_t'   => 'Protecting Flagship Paint from Jaipur Heat & Dust | AK PPF Shield',
                'seo_d'   => 'How UV-stabilized 200um PPF and 9H Ceramic Shield protect flagship SUVs like the Maybach GLS 600 in Jaipur 46C heat and desert dust.',
                'seo_kw'  => 'Car Protection Jaipur Heat',
                'content' => '<p>Summer temperatures in Jaipur routinely touch 46&deg;C while fine quartz desert dust settles onto clear coats daily. Flagship two-tone finishes like the <strong>Mercedes-Maybach GLS 600</strong> require engineered protection rather than generic waxes.</p><h2>Why Wax Melts &amp; Dust Swirls Clear Coat</h2><p>Traditional carnauba waxes soften above 55&deg;C panel temperatures on dark hoods, trapping fine sand that creates spiderweb swirls during wiping. High-solids <strong>9H/10H Ceramic Shield</strong> chemically bonds to create an extreme hydrophobic surface that sheds dry dust and washes clean with pH-neutral snow foam.</p><h2>Pairing High-Impact PPF with Ceramic</h2><p>Inside our dust-controlled Jaipur studio bay, we seal front bumpers, bonnets, and two-tone edges with UV-stabilized 200&mu;m TPU and lock the entire body under IR-cured ceramic chemistry.</p><p><a href="/services/">Explore Jaipur Protection Packages &rarr;</a></p>',
            ),
            array(
                'slug'    => 'jaipur-delhi-expressway-stone-chip-ppf-bmw-740d',
                'title'   => 'Jaipur–Delhi Expressway Stone-Chip Survival Guide: 200µm PPF on BMW 740d',
                'cat'     => $cat_jaipur,
                'img'     => $studio_url . 'bmw-740d-gloss-ppf.webp',
                'seo_t'   => 'Jaipur Delhi Expressway Stone Chip PPF Guide | BMW 740d',
                'seo_d'   => 'Prevent highway rock chips on your BMW 740d on the Jaipur-Delhi Expressway with 200um self-healing aliphatic TPU.',
                'seo_kw'  => 'PPF Coating Jaipur Delhi Expressway',
                'content' => '<p>High-speed cruising on the Jaipur&ndash;Delhi Expressway exposes low front grilles, headlights, and long bonnets like the <strong>BMW 740d</strong> to gravel kick-up at 120+ km/h.</p><h2>200&mu;m Physical Impact Absorption</h2><p>Unlike liquid sealants, 200&mu;m optical-grade aliphatic TPU absorbs kinetic gravel strikes before they reach factory clear coat, preserving OEM paint depth and resale value.</p><h2>Zero-Edge Visibility &amp; Free 15km Studio Pickup</h2><p>Our computer-plotted wrapped edges disappear cleanly into panel gaps, backed by up to 10 years of anti-yellowing coverage and complimentary enclosed pickup within Jaipur.</p><p><a href="/contact/">Schedule Your Jaipur Studio Audit &rarr;</a></p>',
            ),
            array(
                'slug'    => 'gloss-vs-matte-ppf-indian-roads',
                'title'   => 'Gloss vs Matte PPF: Which is Best for Indian Roads?',
                'cat'     => $cat_ppf,
                'img'     => $studio_url . 'bmw-m340i-stealth-matte-ppf.webp',
                'seo_t'   => 'Gloss vs Matte PPF for Indian Roads | AK PPF Shield Jaipur',
                'seo_d'   => 'Compare 200um Gloss PPF vs Stealth Matte Self-Healing PPF for Jaipur dust, UV heat, and highway stone chips.',
                'seo_kw'  => 'Gloss vs Matte PPF India',
                'content' => '<p>Indian highways throw gravel, tar, UV heat, and monsoon grime at your clear coat every week. Choosing between <strong>Gloss Self-Healing PPF</strong> and <strong>Stealth Matte PPF</strong> comes down to visual character and maintenance preference.</p><h2>1. Gloss Self-Healing PPF</h2><p>Gloss 200&mu;m aliphatic TPU intensifies factory clear-coat depth like wet liquid glass. Light swirl marks vanish automatically at 60&deg;C in sunlight or warm water.</p><h2>2. Stealth Matte PPF</h2><p>Matte (Satin) PPF converts any gloss car like the BMW M340i into a bespoke satin finish while offering the same stone-chip absorption and hydrophobic protection.</p><p><a href="/services/?service=matte-ppf">Book a PPF Consultation at AK PPF Shield &rarr;</a></p>',
            ),
            array(
                'slug'    => '200um-aliphatic-tpu-vs-tph-self-healing-science',
                'title'   => 'Aliphatic TPU vs Cheap TPH Films: Why 200µm Clarity Never Yellows',
                'cat'     => $cat_ppf,
                'img'     => $studio_url . 'bmw-630d-white-gloss-ppf.webp',
                'seo_t'   => 'Aliphatic TPU vs TPH PPF Film | Why White Cars Stay Pure',
                'seo_d'   => 'Why cheap PVC/TPH films turn yellow on Pearl White cars like BMW 630d GT and why 200um aliphatic TPU stays crystal clear for 10 years.',
                'seo_kw'  => 'Aliphatic TPU PPF Jaipur',
                'content' => '<p>Pearl White vehicles such as the <strong>BMW 630d GT</strong> expose low-grade TPH films within months as UV radiation turns cheap plasticizers yellow and brittle.</p><h2>Aliphatic vs Aromatic Chemistry</h2><p>True optical aliphatic TPU contains UV-stable molecular chains and elastomeric self-healing topcoats that close wash swirls at 60&deg;C without cracking or adhesive staining.</p><p><a href="/services/gloss-ppf/">See 200&mu;m Gloss Clear Specs &rarr;</a></p>',
            ),
            array(
                'slug'    => '9h-ceramic-coating-vs-ppf-guide',
                'title'   => '9H Ceramic Coating vs PPF — Complete Car Protection Guide',
                'cat'     => $cat_cer,
                'img'     => $studio_url . 'bmw-530d-tanzanite-ceramic.webp',
                'seo_t'   => '9H Ceramic Coating vs PPF | Complete Guide by AK PPF Shield',
                'seo_d'   => 'Understand the real difference between 9H/10H Ceramic Shield and 200um Self-Healing PPF so you pick the right protection for your car.',
                'seo_kw'  => '9H Ceramic Coating vs PPF',
                'content' => '<p>Car owners often ask whether to invest in a <strong>9H/10H Ceramic Shield</strong> or <strong>200&mu;m Self-Healing PPF</strong>. While both protect paintwork, they solve completely different problems.</p><h2>What 9H/10H Ceramic Shield Does Best</h2><p>Ceramic coating bonds chemically to deep metallic paint like Tanzanite Blue on the BMW 530d, creating an extreme 118&deg; hydrophobic barrier.</p><h2>What Self-Healing PPF Does Best</h2><p>Paint Protection Film is a thick 200&mu;m physical polyurethane barrier that absorbs real stone chips, key scuffs, and wash swirls.</p><p><a href="/services/?service=ceramic-shield">Explore Ceramic &amp; PPF Packages &rarr;</a></p>',
            ),
            array(
                'slug'    => 'ir-cured-10h-ceramic-hydrophobic-science',
                'title'   => 'IR-Cured 10H Ceramic Chemistry: How 118° Hydrophobic Beading Works',
                'cat'     => $cat_cer,
                'img'     => $studio_url . 'bmw-x7-40d-carbon-ppf.webp',
                'seo_t'   => 'IR-Cured 10H Ceramic Coating Science | AK PPF Shield Jaipur',
                'seo_d'   => 'Learn how short-wave infrared curing cross-links SiO2 ceramic layers for maximum chemical resistance and gloss.',
                'seo_kw'  => '10H Ceramic Coating Jaipur',
                'content' => '<p>Applying liquid SiO2 without controlled heat curing leaves coatings vulnerable to early water-spotting. Inside our Jaipur bay, short-wave <strong>infrared curing lamps</strong> cross-link every layer evenly across large SUVs like the BMW X7 40d.</p><h2>118&deg; Contact Angle Benefits</h2><p>High surface tension forces muddy water, acid rain, and tar droplets to bead up and roll straight off during touchless snow-foam washes.</p><p><a href="/services/ceramic-shield-10h/">Book 10H Ceramic Shield &rarr;</a></p>',
            ),
            array(
                'slug'    => 'ppf-car-price-jaipur-2027-guide',
                'title'   => 'PPF Car Price in Jaipur (2027 Guide): Gloss vs Matte vs Satin Costs',
                'cat'     => $cat_ppf,
                'img'     => $studio_url . 'bmw-740d-gloss-ppf.webp',
                'seo_t'   => 'PPF Car Price in Jaipur (2027 Guide) | AK PPF Shield',
                'seo_d'   => 'Complete 2027 breakdown of PPF car price, PPF cost for car, and gloss vs matte vs satin PPF wrap cost in Jaipur.',
                'seo_kw'  => 'ppf car price',
                'content' => '<p>If you are researching <strong>PPF car price</strong> in Jaipur for 2027, pricing depends on vehicle size (Hatchback, Sedan, or Luxury SUV), film thickness (190&mu;m&ndash;200&mu;m aliphatic TPU), and finish.</p><h2>2027 PPF Cost for Car in Jaipur (INR)</h2><ul><li><strong>Mirror Gloss PPF:</strong> Hatchbacks from &#8377;74,999 | Sedans from &#8377;89,999 | SUVs from &#8377;1,14,999.</li><li><strong>Stealth Matte / Satin PPF:</strong> Hatchbacks from &#8377;79,999 | Sedans from &#8377;94,999 | SUVs from &#8377;1,19,999.</li></ul><h2>What Drives PPF Wrap Cost?</h2><p>Computer-plotted edge wrapping, 6500K LED paint correction, and genuine 10-year anti-yellowing TPU warranty separate studio-grade installations from cheap PVC wraps.</p><p><a href="/services/gloss-ppf/">View Gloss PPF Pricing</a> | <a href="/services/matte-ppf/">View Satin Matte PPF Pricing</a> | <a href="/contact/">Book Free Inspection &rarr;</a></p>',
            ),
            array(
                'slug'    => 'ppf-and-ceramic-coating-jaipur-guide',
                'title'   => 'PPF and Ceramic Coating: Which Is Best for Your Car in Jaipur?',
                'cat'     => $cat_cer,
                'img'     => $studio_url . 'bmw-530d-tanzanite-ceramic.webp',
                'seo_t'   => 'PPF and Ceramic Coating in Jaipur | Best PPF for Cars',
                'seo_d'   => 'Compare PPF and ceramic coating for Jaipur roads. Learn which is the best PPF for cars and when to combine both.',
                'seo_kw'  => 'ppf and ceramic coating',
                'content' => '<p>Choosing between <strong>PPF and ceramic coating</strong> in Jaipur comes down to what you want to stop: physical stone chips or chemical/UV staining.</p><h2>When to Choose 200&mu;m Self-Healing PPF</h2><p>If you drive on the Jaipur&ndash;Delhi Expressway or park in tight city spots, 200&mu;m aliphatic TPU is the <strong>best PPF for cars</strong> to absorb gravel, key scuffs, and wash swirls.</p><h2>When to Choose 10H Ceramic Coating &amp; Combo</h2><p>For effortless 118&deg; water beading and UV gloss, 10H Ceramic Shield excels. Many Jaipur owners combine Front-Kit PPF with Full-Body Ceramic.</p><p><a href="/services/ceramic-shield-10h/">Explore 10H Ceramic Shield</a> | <a href="/services/">Compare All Packages &rarr;</a></p>',
            ),
            array(
                'slug'    => 'interior-ppf-display-screen-protection-guide',
                'title'   => 'Interior PPF & Display Screen Protection: Worth It for Modern Cars?',
                'cat'     => $cat_jaipur,
                'img'     => $studio_url . 'bmw_m4_interior.webp',
                'seo_t'   => 'Interior PPF & Car Screen Protector Jaipur | AK PPF Shield',
                'seo_d'   => 'Protect piano-black consoles and curved touchscreens with self-healing interior PPF and anti-glare car screen protector in Jaipur.',
                'seo_kw'  => 'interior ppf',
                'content' => '<p>Modern luxury cabins feature sprawling curved displays and high-gloss piano-black center consoles that scratch from rings, keys, and microfiber wiping within weeks.</p><h2>Why Interior PPF Beats Generic Plastic Films</h2><p>Optical-grade <strong>interior PPF</strong> self-heals fine fingernail marks while preserving factory touch sensitivity and clarity.</p><h2>Anti-Glare Car Screen Protector</h2><p>Our precision-cut <strong>car screen protector</strong> films reduce Jaipur afternoon glare and fingerprints without dulling OLED contrast.</p><p><a href="/services/luxury-detailing/">Explore Luxury Detailing &amp; Interior PPF &rarr;</a></p>',
            ),
        );

        foreach ( $posts_spec as $ps ) {
            $found = get_page_by_path( $ps['slug'], OBJECT, 'post' );
            if ( $found ) {
                $post_id = $found->ID;
                wp_update_post( array(
                    'ID'            => $post_id,
                    'post_title'    => $ps['title'],
                    'post_status'   => 'publish',
                    'post_content'  => $ps['content'],
                    'post_category' => array( intval( $ps['cat'] ) ),
                ) );
            } else {
                $post_id = wp_insert_post( array(
                    'post_title'    => $ps['title'],
                    'post_name'     => $ps['slug'],
                    'post_status'   => 'publish',
                    'post_type'     => 'post',
                    'post_content'  => $ps['content'],
                    'post_category' => array( intval( $ps['cat'] ) ),
                ) );
            }
            if ( $post_id && ! is_wp_error( $post_id ) ) {
                update_post_meta( $post_id, '_ak_hero_img', $ps['img'] );
                update_post_meta( $post_id, 'rank_math_title', $ps['seo_t'] );
                update_post_meta( $post_id, 'rank_math_description', $ps['seo_d'] );
                update_post_meta( $post_id, 'rank_math_focus_keyword', $ps['seo_kw'] );
            }
        }

        // 6. Register studio service images into WordPress Media Library (WebP + SEO ALT tags)
        $archive_dir = WP_CONTENT_DIR . '/themes/ak-ppf-shield/assets/images/archive/';
        $media_map   = array(
            '01-ferrari-ppf.jpg'     => array( 'title' => 'Gloss Self-Healing PPF Ferrari',        'alt' => 'Mirror Gloss 200 micron Self-Healing PPF installation on red Ferrari at AK PPF Shield Jaipur' ),
            '02-g63-matte.jpg'       => array( 'title' => 'Matte PPF Mercedes G63',                'alt' => 'Stealth Matte Paint Protection Film applied on olive Mercedes G-Class at AK PPF Shield' ),
            '03-audi-ppf.jpg'        => array( 'title' => 'Front End PPF Audi',                    'alt' => 'Two-technician precision PPF installation with heat gun on blue Audi at AK PPF Shield' ),
            '04-ceramic-amg.jpg'     => array( 'title' => '9H 10H Ceramic Shield AMG',             'alt' => '9H/10H hydrophobic Ceramic Shield coating application on black Mercedes AMG in Jaipur' ),
            '05-ir-curing.jpg'       => array( 'title' => 'IR Curing Ceramic Bay',                 'alt' => 'Infrared thermal curing lamps baking 9H/10H Ceramic Shield on luxury coupe at AK PPF Shield' ),
            '06-porsche-stealth.jpg' => array( 'title' => 'Matte Stealth PPF Porsche 911',         'alt' => 'Technicians installing Stealth Matte Self-Healing PPF on Porsche 911 under hexagonal LED lights' ),
            '07-foam-cannon.jpg'     => array( 'title' => 'High-Tech Foam Jet Washing',            'alt' => 'pH-neutral snow foam cannon pre-wash on Porsche 911 inside AK PPF Shield wash bay' ),
            '08-touchless-wash.jpg'  => array( 'title' => 'Automated Touchless Jet Gantry',        'alt' => 'Automated 160-bar touchless jet gantry washing Mercedes G-Class at AK PPF Shield' ),
            '09-jet-spray.jpg'       => array( 'title' => 'High-Pressure Jet Rinse Lamborghini',   'alt' => 'Precision high-pressure jet spray rinse on yellow Lamborghini Huracan in Jaipur studio' ),
            '10-bmw-screen.jpg'      => array( 'title' => 'Scratch-Free Screen Protector BMW',     'alt' => 'Bubble-free 9H Scratch-Free Screen Protector installed on curved BMW infotainment display' ),
            '11-screen-detail.jpg'   => array( 'title' => 'Automotive Display Guard',              'alt' => 'Anti-glare oleophobic infotainment display protection installation at AK PPF Shield' ),
            '12-oem-parts.jpg'       => array( 'title' => '100 Percent Genuine OEM Spare Parts',   'alt' => 'Genuine VIN-matched OEM brake rotors, pads, and filters at AK PPF Shield Jaipur' ),
            '13-obd-diag.jpg'        => array( 'title' => 'Digital OBD Engine Diagnostics',        'alt' => 'Digital OBD ECU diagnostic car health scan at AK PPF Shield studio Jaipur' ),
            '14-oil-service.jpg'     => array( 'title' => 'Full Synthetic Oil and Brake Service',  'alt' => 'Precision full-synthetic oil change and brake service bay at AK PPF Shield' ),
        );

        if ( is_dir( $archive_dir ) ) {
            if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
                require_once ABSPATH . 'wp-admin/includes/image.php';
            }
            $upload_dir  = wp_upload_dir();
            $file_to_url = array();
            if ( empty( $upload_dir['error'] ) && ! empty( $upload_dir['path'] ) ) {
                $can_webp = function_exists( 'imagecreatefromjpeg' ) && function_exists( 'imagewebp' );
                foreach ( $media_map as $fname => $meta_info ) {
                    $src = $archive_dir . $fname;
                    if ( ! file_exists( $src ) ) {
                        continue;
                    }
                    $existing_att = get_posts( array(
                        'post_type'      => 'attachment',
                        'post_status'    => 'any',
                        'posts_per_page' => 1,
                        'fields'         => 'ids',
                        'meta_key'       => '_ak_source_file',
                        'meta_value'     => $fname,
                    ) );
                    if ( ! empty( $existing_att ) ) {
                        $att_id = intval( $existing_att[0] );
                        $url    = wp_get_attachment_url( $att_id );
                        if ( $url ) {
                            $file_to_url[ $fname ] = $url;
                        }
                        continue;
                    }

                    $base      = pathinfo( $fname, PATHINFO_FILENAME );
                    $dest_name = 'ak-' . $base . ( $can_webp ? '.webp' : '.jpg' );
                    $dest_path = trailingslashit( $upload_dir['path'] ) . $dest_name;
                    $mime      = $can_webp ? 'image/webp' : 'image/jpeg';
                    $ok        = false;

                    if ( $can_webp ) {
                        $im = @imagecreatefromjpeg( $src );
                        if ( $im ) {
                            $ok = @imagewebp( $im, $dest_path, 82 );
                            @imagedestroy( $im );
                        }
                    }
                    if ( ! $ok ) {
                        $dest_name = 'ak-' . $base . '.jpg';
                        $dest_path = trailingslashit( $upload_dir['path'] ) . $dest_name;
                        $mime      = 'image/jpeg';
                        $ok        = @copy( $src, $dest_path );
                    }
                    if ( ! $ok || ! file_exists( $dest_path ) ) {
                        continue;
                    }

                    $att_id = wp_insert_attachment( array(
                        'guid'           => trailingslashit( $upload_dir['url'] ) . $dest_name,
                        'post_mime_type' => $mime,
                        'post_title'     => $meta_info['title'],
                        'post_content'   => '',
                        'post_status'    => 'inherit',
                    ), $dest_path );

                    if ( $att_id && ! is_wp_error( $att_id ) ) {
                        $att_meta = @wp_generate_attachment_metadata( $att_id, $dest_path );
                        if ( is_array( $att_meta ) ) {
                            wp_update_attachment_metadata( $att_id, $att_meta );
                        }
                        update_post_meta( $att_id, '_wp_attachment_image_alt', $meta_info['alt'] );
                        update_post_meta( $att_id, '_ak_source_file', $fname );
                        $url = wp_get_attachment_url( $att_id );
                        if ( $url ) {
                            $file_to_url[ $fname ] = $url;
                        }
                    }
                }
            }

            if ( ! empty( $file_to_url ) ) {
                $settings = AK_PPF_Settings::get();
                $changed  = false;
                if ( ! empty( $settings['services'] ) && is_array( $settings['services'] ) ) {
                    foreach ( $settings['services'] as &$svc ) {
                        if ( empty( $svc['img'] ) ) {
                            continue;
                        }
                        $bn = basename( parse_url( $svc['img'], PHP_URL_PATH ) );
                        if ( isset( $file_to_url[ $bn ] ) && strpos( $svc['img'], '/themes/ak-ppf-shield/assets/images/archive/' ) !== false ) {
                            $svc['img'] = $file_to_url[ $bn ];
                            $changed    = true;
                        }
                    }
                    unset( $svc );
                }
                if ( $changed ) {
                    update_option( AK_PPF_Settings::OPTION_KEY, $settings );
                }
            }
        }

        flush_rewrite_rules();

        // Final cache purge after all mutations
        if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }
        if ( function_exists( 'wp_cache_flush' ) ) {
            wp_cache_flush();
        }
        if ( has_action( 'litespeed_purge_all' ) ) {
            do_action( 'litespeed_purge_all' );
        }
    }
}

AK_PPF_Provision::init();
