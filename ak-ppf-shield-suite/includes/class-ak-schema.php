<?php
/**
 * AK PPF Shield Suite — AutoRepair + LocalBusiness JSON-LD Schema.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Priority 1: Critical Above-the-Fold CSS + Font Preconnects + LCP Preload (Kills FOUC & CLS)
add_action( 'wp_head', function () {
    $fav = AK_SUITE_URL . 'assets/studio/';
    echo "\n<link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">\n";
    echo "<link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>\n";
    if ( is_front_page() ) {
        echo "<link rel=\"preload\" as=\"image\" href=\"" . esc_url( $fav . 'bmw_m4_gloss.webp' ) . "\" fetchpriority=\"high\">\n";
    }
    echo "<style id=\"ak-critical-css\">";
    echo "html,body,body.ak-obsidian-body,#page,.site,.elementor{background:#08080A!important;color:#F7F5F0;margin:0;padding:0;overflow-x:clip!important;overflow-y:visible!important;font-family:'Inter',-apple-system,BlinkMacSystemFont,sans-serif;-webkit-font-smoothing:antialiased;}";
    echo "body{padding-top:68px!important;}";
    echo "#ak-unified-nav{display:block!important;visibility:visible!important;opacity:1!important;position:fixed!important;top:0!important;left:0!important;right:0!important;width:100%!important;height:68px;z-index:1000!important;background:rgba(8,8,10,0.86);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);border-bottom:1px solid rgba(255,255,255,0.08);}";
    echo "#ak-unified-nav .ak-nav-in{width:100%;max-width:100%;height:100%;padding:0 clamp(20px,3vw,48px);display:flex;align-items:center;justify-content:space-between;gap:16px;box-sizing:border-box;}";
    echo ".ak-scroll-laser{position:fixed;top:68px!important;left:0;height:2px;width:0;z-index:1001!important;background:linear-gradient(90deg,#B58D42,#DFC07D,#F2DAA0);pointer-events:none;}";
    echo "#ak-m4-cinema{position:relative;width:100%;background:#08080A;min-height:calc(100dvh - 68px);}";
    echo "#ak-m4-cinema .cinema-viewport{position:sticky!important;top:68px!important;width:100%;height:calc(100dvh - 68px)!important;overflow:hidden;background:#08080A;}";
    echo "#ak-m4-cinema .minimal-topbar{display:none!important;}";
    echo "@media(min-width:992px){.ak-mob-drawer,#ak-mob-drawer{display:none!important;pointer-events:none!important;visibility:hidden!important;}}";
    echo "#ak-preloader{position:fixed;inset:0;z-index:10050;display:grid;place-items:center;overflow:hidden;}";
    echo ".ak-pre-half{position:absolute;left:0;right:0;height:50.5%;background:#08080A;}";
    echo ".ak-pre-top{top:0;}.ak-pre-bot{bottom:0;}";
    echo "html.ak-pre-skip #ak-preloader{display:none!important;}";
    echo "</style>\n";
    echo "<script>try{if(window.matchMedia('(prefers-reduced-motion:reduce)').matches){document.documentElement.classList.add('ak-pre-skip');}}catch(e){}</script>\n";
}, 1 );

function ak_get_seo_page_meta() {
    return array(
        'home' => array(
            'title' => 'AK PPF Shield Jaipur | Best Car PPF Coating Near Me',
            'desc'  => '200um self-healing car paint protection film & PPF coating in Jaipur. Best PPF for cars with up to 10-year warranty. Book free inspection today.',
        ),
        'services' => array(
            'title' => 'Car PPF Coating & Wrap Cost in Jaipur | AK PPF Shield',
            'desc'  => 'Compare PPF cost for car, gloss & matte PPF wrap cost, and 10H ceramic coating in Jaipur. Certified PPF installers near you. Get instant quote.',
        ),
        'gloss-ppf' => array(
            'title' => 'Gloss PPF Coating Jaipur & Car Price | AK PPF Shield',
            'desc'  => 'Mirror-finish 200um gloss PPF car paint protection film in Jaipur. Transparent PPF car price, wrapped edges & 10-year warranty. Book studio bay.',
        ),
        'matte-ppf' => array(
            'title' => 'Stealth Matte & Satin PPF Cost Jaipur | AK PPF Shield',
            'desc'  => 'Convert gloss paint to stealth matte PPF or satin PPF in Jaipur. Self-healing 200um TPU armor with transparent matte PPF cost & warranty.',
        ),
        'ceramic-shield-10h' => array(
            'title' => '10H Ceramic Coating & PPF in Jaipur | AK PPF Shield',
            'desc'  => 'IR-cured 10H ceramic coating in Jaipur for deep gloss and hydrophobic protection. Combine PPF and ceramic coating for ultimate car defense.',
        ),
        'luxury-detailing' => array(
            'title' => 'Luxury Car Detailing & Interior PPF Jaipur | AK PPF',
            'desc'  => 'Luxury car detailing in Jaipur with interior PPF, pH-neutral foam wash, steam sanitization & leather care. Zero-swirl studio care.',
        ),
        'window-film' => array(
            'title' => 'Ceramic Window Film Jaipur | Heat Rejection Sun Film',
            'desc'  => 'Nano-ceramic window film in Jaipur for 99% UV & IR heat rejection sun film for cars. Zero GPS/FASTag interference. Book installation.',
        ),
        'gallery' => array(
            'title' => 'BMW PPF Installation Jaipur & Before/After | AK PPF',
            'desc'  => 'Explore BMW PPF installation in Jaipur and gloss vs matte PPF before after studio results at AK PPF Shield. Real 200um TPU finishes.',
        ),
        'contact' => array(
            'title' => 'PPF Studio Jaipur | PPF Installers Near Me | AK PPF',
            'desc'  => 'Visit AK PPF Shield, trusted PPF installers near you in Jaipur. Serving C-Scheme, Vaishali Nagar, Malviya Nagar & Mansarovar. Call +91 89057 59381.',
        ),
        'about-us' => array(
            'title' => 'Best PPF Studio in Jaipur | Self-Healing TPU | AK PPF',
            'desc'  => 'Discover why AK PPF Shield is the best PPF studio in Jaipur. Dust-controlled bay, digital micron gauges & self-healing TPU PPF.',
        ),
        'blog' => array(
            'title' => 'PPF Buying Guide Jaipur & Car Care Tips | AK PPF Shield',
            'desc'  => 'Read our PPF buying guide for Jaipur and expert car paint protection tips: gloss vs matte PPF, pricing, ceramic coating & interior PPF.',
        ),
    );
}

function ak_current_seo_slug() {
    if ( is_front_page() ) {
        return 'home';
    }
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
    $parts = $path ? explode( '/', $path ) : array();
    $last  = end( $parts );
    return $last ?: 'home';
}

add_filter( 'language_attributes', function ( $output ) {
    if ( is_admin() ) {
        return $output;
    }
    return preg_replace( '/lang="[^"]*"/', 'lang="en-IN"', $output );
}, 20 );

add_filter( 'document_title_separator', function () {
    return '|';
}, 20 );

add_filter( 'wp_robots', function ( array $robots ) {
    $host = strtolower( $_SERVER['HTTP_HOST'] ?? '' );
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
    if ( in_array( $host, array( 'aditya.akppfsheild.com', 'practise.akppfsheild.com' ), true ) || $path === 'landing-page' ) {
        $robots['noindex']  = true;
        $robots['nofollow'] = true;
        unset( $robots['index'], $robots['follow'] );
        return $robots;
    }
    $robots['index']             = true;
    $robots['follow']            = true;
    $robots['max-image-preview'] = 'large';
    unset( $robots['noindex'], $robots['nofollow'] );
    return $robots;
}, 20 );

add_filter( 'pre_get_document_title', function ( $title ) {
    if ( defined( 'RANK_MATH_VERSION' ) && get_post_meta( get_queried_object_id(), 'rank_math_title', true ) ) {
        return $title;
    }
    $map  = ak_get_seo_page_meta();
    $slug = ak_current_seo_slug();
    return isset( $map[ $slug ] ) ? $map[ $slug ]['title'] : $title;
}, 20 );

add_action( 'wp_head', function () {
    $host = strtolower( $_SERVER['HTTP_HOST'] ?? '' );
    $path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
    if ( in_array( $host, array( 'aditya.akppfsheild.com', 'practise.akppfsheild.com' ), true ) || $path === 'landing-page' ) {
        echo "<meta name=\"robots\" content=\"noindex, nofollow\" />\n";
    }

    $sitekit_active = defined( 'GOOGLESITEKIT_VERSION' );
    if ( defined( 'AK_GSC_VERIFICATION_TAG' ) && AK_GSC_VERIFICATION_TAG !== '' && ! $sitekit_active ) {
        echo '<meta name="google-site-verification" content="' . esc_attr( AK_GSC_VERIFICATION_TAG ) . "\" />\n";
    }
    if ( defined( 'AK_GA4_MEASUREMENT_ID' ) && AK_GA4_MEASUREMENT_ID !== '' && ! $sitekit_active ) {
        $ga4 = esc_attr( AK_GA4_MEASUREMENT_ID );
        echo "<script async src=\"https://www.googletagmanager.com/gtag/js?id={$ga4}\"></script>\n";
        echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{$ga4}');</script>\n";
    }
    if ( defined( 'AK_CLARITY_PROJECT_ID' ) && AK_CLARITY_PROJECT_ID !== '' ) {
        $cid = esc_js( AK_CLARITY_PROJECT_ID );
        echo "<script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src=\"https://www.clarity.ms/tag/\"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,\"clarity\",\"script\",\"{$cid}\");</script>\n";
    }
}, 2 );

add_action( 'wp_head', function () {
    $s     = AK_PPF_Settings::get();
    $map   = ak_get_seo_page_meta();
    $slug  = ak_current_seo_slug();
    $title = isset( $map[ $slug ] ) ? $map[ $slug ]['title'] : wp_get_document_title();
    $desc  = get_post_meta( get_queried_object_id(), 'rank_math_description', true );
    if ( ! $desc ) {
        $desc = isset( $map[ $slug ] )
            ? $map[ $slug ]['desc']
            : '200um Self-Healing PPF, 9H/10H Ceramic Coating, Paint Correction & Luxury Car Detailing in Jaipur, Rajasthan. Up to 10-year warranty & free 15km pickup.';
        if ( ! defined( 'RANK_MATH_VERSION' ) ) {
            echo '<meta name="description" content="' . esc_attr( $desc ) . "\" />\n";
        }
    }
    $img   = AK_SUITE_URL . 'assets/studio/bmw_m4_gloss.webp';
    $fav   = AK_SUITE_URL . 'assets/studio/';

    echo "\n<link rel=\"icon\" href=\"" . esc_url( $fav . 'favicon.ico' ) . "\" sizes=\"any\">\n";
    echo "<link rel=\"icon\" type=\"image/png\" sizes=\"512x512\" href=\"" . esc_url( $fav . 'favicon-512.png' ) . "\">\n";
    echo "<link rel=\"apple-touch-icon\" href=\"" . esc_url( $fav . 'favicon-512.png' ) . "\">\n";
    echo "\n<meta property=\"og:type\" content=\"website\" />\n";
    echo "<meta property=\"og:site_name\" content=\"" . esc_attr( $s['brand_name'] ) . "\" />\n";
    echo "<meta property=\"og:title\" content=\"" . esc_attr( $title ) . "\" />\n";
    echo "<meta property=\"og:description\" content=\"" . esc_attr( $desc ) . "\" />\n";
    echo "<meta property=\"og:image\" content=\"" . esc_url( $img ) . "\" />\n";
    echo "<meta property=\"og:image:width\" content=\"1200\" />\n";
    echo "<meta property=\"og:image:height\" content=\"630\" />\n";
    echo "<meta name=\"twitter:card\" content=\"summary_large_image\" />\n";

    $offers = array();
    foreach ( $s['services'] as $svc ) {
        $offers[] = array(
            '@type'         => 'Offer',
            'priceCurrency' => 'INR',
            'price'         => intval( $svc['price'] ),
            'itemOffered'   => array( '@type' => 'Service', 'name' => $svc['name'], 'description' => $svc['subtitle'] ),
        );
    }
    $local_business = array(
        '@context'   => 'https://schema.org',
        '@type'      => array( 'AutoRepair', 'LocalBusiness' ),
        'name'       => $s['brand_name'],
        'url'        => home_url( '/' ),
        'telephone'  => $s['phone_display'],
        'email'      => 'studio@akppfsheild.com',
        'image'      => $img,
        'address'    => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => defined( 'AK_STUDIO_STREET_ADDRESS' ) ? AK_STUDIO_STREET_ADDRESS : '[ADD EXACT SHOP NO, ROAD, AREA, JAIPUR 3020XX]',
            'addressLocality' => 'Jaipur',
            'addressRegion'   => 'Rajasthan',
            'postalCode'      => '3020XX',
            'addressCountry'  => 'IN',
        ),
        'areaServed' => array(
            'C-Scheme', 'Vaishali Nagar', 'Malviya Nagar', 'Mansarovar', 'Bani Park', 'Raja Park', 'Tonk Road', 'Jaipur',
        ),
        'openingHours'    => 'Mo-Su 09:30-20:30',
        'priceRange'      => '₹₹₹',
        'hasOfferCatalog' => array( '@type' => 'OfferCatalog', 'name' => 'PPF & Ceramic Services in Jaipur', 'itemListElement' => $offers ),
        'description'     => 'Luxury car protection studio in Jaipur specializing in 200um Self-Healing PPF, 9H/10H Ceramic Shield, Paint Correction, High-Tech Foam Washing, and Window Film.',
    );
    $website = array(
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => $s['brand_name'],
        'url'      => home_url( '/' ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $local_business ) . "</script>\n";
    echo '<script type="application/ld+json">' . wp_json_encode( $website ) . "</script>\n";

    // BreadcrumbList schema on all inner pages
    if ( ! is_front_page() ) {
        $bc_items = array(
            array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
        );
        $req_path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ), '/' );
        $segs     = $req_path ? explode( '/', $req_path ) : array();
        $accum    = '';
        $pos      = 2;
        foreach ( $segs as $seg ) {
            $accum .= '/' . $seg;
            $bc_items[] = array(
                '@type'    => 'ListItem',
                'position' => $pos++,
                'name'     => ucwords( str_replace( '-', ' ', $seg ) ),
                'item'     => home_url( $accum . '/' ),
            );
        }
        echo '<script type="application/ld+json">' . wp_json_encode( array(
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $bc_items,
        ) ) . "</script>\n";
    }

    // Service + FAQPage schema on /services/* detail pages
    $svc_slug = ak_current_seo_slug();
    if ( function_exists( 'ak_service_detail_catalog' ) && strpos( $_SERVER['REQUEST_URI'] ?? '', '/services/' ) !== false && $svc_slug !== 'services' ) {
        $cat = ak_service_detail_catalog();
        if ( isset( $cat[ $svc_slug ] ) ) {
            $d = $cat[ $svc_slug ];
            $svc_schema = array(
                '@context'    => 'https://schema.org',
                '@type'       => 'Service',
                'name'        => $d['title'],
                'description' => $d['what'],
                'provider'    => array( '@type' => 'AutoRepair', 'name' => $s['brand_name'], 'telephone' => $s['phone_display'] ),
                'areaServed'  => array( 'Jaipur', 'C-Scheme', 'Vaishali Nagar', 'Malviya Nagar', 'Mansarovar' ),
                'offers'      => array(
                    array( '@type' => 'Offer', 'name' => 'Hatchback', 'priceCurrency' => 'INR', 'price' => preg_replace( '/\D+/', '', $d['h'] ) ),
                    array( '@type' => 'Offer', 'name' => 'Sedan / Executive', 'priceCurrency' => 'INR', 'price' => preg_replace( '/\D+/', '', $d['sd'] ) ),
                    array( '@type' => 'Offer', 'name' => 'Luxury SUV', 'priceCurrency' => 'INR', 'price' => preg_replace( '/\D+/', '', $d['suv'] ) ),
                ),
            );
            echo '<script type="application/ld+json">' . wp_json_encode( $svc_schema ) . "</script>\n";
            if ( ! empty( $d['faq'] ) ) {
                $svc_faq = array();
                foreach ( $d['faq'] as $fq ) {
                    $svc_faq[] = array( '@type' => 'Question', 'name' => $fq[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $fq[1] ) );
                }
                echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $svc_faq ) ) . "</script>\n";
            }
        }
    }

    if ( is_front_page() ) {
        $faq_items = array(
            array( 'How long does Self-Healing PPF last in Jaipur heat?', 'Our 200um aliphatic TPU Self-Healing PPF is UV-stabilized for intense Rajasthan summers and carries up to a 10-year warranty against yellowing, bubbling, cracking, and peeling.' ),
            array( 'What is the difference between PPF and 9H/10H Ceramic Coating?', 'Ceramic Shield bonds chemically for deep gloss and easy water and dust shedding. PPF is a thick 200um physical armor that absorbs real stone chips, key scuffs, and swirl marks.' ),
            array( 'How should I wash my car after PPF or Ceramic installation?', 'Use pH-neutral High-Tech Foam Washing and plush microfiber mitts. Avoid dry dusting and harsh automated brush washes.' ),
            array( 'Do you offer EMI or flexible payment options?', 'Yes. Pay securely via UPI Express (0% fee), Credit/Debit Cards, Razorpay EMI plans, Net Banking, or Pay at Studio.' ),
            array( 'Which areas of Jaipur do you serve?', 'C-Scheme, Vaishali Nagar, Malviya Nagar, Mansarovar, Tonk Road, Jagatpura, Jhotwara, Sanganer, Vidyadhar Nagar, Bani Park, and Raja Park with free 15km pickup and drop.' ),
            array( 'What is included in your full-body PPF price?', 'High-Tech Foam Washing, clay decontamination, paint thickness reading, 1-2 stage correction, wrapped-edge installation, IR sealing, and registered warranty card.' ),
            array( 'How long does PPF or Ceramic installation take?', 'Full-body PPF takes 3 to 4 days; 9H/10H Ceramic Shield takes 1 to 2 days including IR baking.' ),
            array( 'When is the best time to protect a brand-new car?', 'Immediately after showroom delivery, ideally within the first week, before gravel or wash swirls mark the factory clear coat.' ),
        );
        $main_ent = array();
        foreach ( $faq_items as $fq ) {
            $main_ent[] = array(
                '@type'          => 'Question',
                'name'           => $fq[0],
                'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $fq[1] ),
            );
        }
        $faq_schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $main_ent );
        echo '<script type="application/ld+json">' . wp_json_encode( $faq_schema ) . "</script>\n";
    }
}, 5 );

// Modern Contact Form 7 -> WhatsApp Redirect (wpcf7mailsent, NOT deprecated on_sent_ok) + GA4 form_submit
add_action( 'wp_footer', function () {
    $wa = preg_replace( '/\D+/', '', AK_PPF_Settings::opt( 'whatsapp_number', '918905759381' ) );
    ?>
    <script>
    document.addEventListener('wpcf7mailsent', function(ev) {
      if (typeof window.gtag === 'function') window.gtag('event', 'form_submit', { form_id: ev.detail ? ev.detail.contactFormId : '' });
      var inputs = (ev.detail && ev.detail.inputs) ? ev.detail.inputs : [];
      var lines = ['Hi AK PPF Shield, new booking inquiry:'];
      inputs.forEach(function(it) { if (it.value) lines.push(it.name + ': ' + it.value); });
      window.open('https://wa.me/<?php echo esc_js( $wa ); ?>?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
    }, false);
    </script>
    <?php
}, 30 );
