<?php
/**
 * AK PPF Shield Suite — Centralized Editable Settings & WP Admin Panel.
 * Every price, image, fee, phone, webhook, UPI ID, email, and text is editable here.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AK_PPF_Settings {

    const OPTION_KEY = 'ak_ppf_suite_settings';

    public static function defaults() {
        $archive_base = content_url( '/themes/ak-ppf-shield/assets/images/archive/' );
        return array(
            // Business & Contact
            'brand_name'       => 'AK PPF SHIELD',
            'owner_email'      => 'guptaaditt@gmail.com',
            'whatsapp_number'  => '918905759381',
            'phone_display'    => '+91 89057 59381',
            'address'          => 'D-223, Near Shyam Mandir, Old Vidyadhar Nagar, Sector-8, Jaipur, Rajasthan 302039',
            'city_default'     => 'Jaipur, Rajasthan',
            'hours'            => 'Mon – Sun: 9:30 AM – 8:30 PM',
            'map_embed_url'    => '',
            'pickup_milestone' => 25000,
            'loyalty_points'   => 2400,

            // Integrations
            'webhook_url'      => '',
            'alert_ping_url'   => '',
            'upi_id'             => 'akppfshield@upi',
            'razorpay_key'       => '',
            'entry_gate_enabled' => '0',
            'footer_tagline'     => 'Jaipur’s dust-controlled automotive protection studio specializing in 200μm Self-Healing PPF, 9H/10H Ceramic Shield, and genuine OEM care.',
            'social_instagram'   => 'https://www.instagram.com/aditya._.khandelwalll/',
            'social_facebook'    => 'https://www.facebook.com/aditya.khandelwal.758737',

            // Paid Consultation Tiers
            'consultations'    => array(
                array( 'id' => 'video',  'name' => 'Video Paint Inspection',      'price' => 299, 'desc' => '15-min live HD walkaround assessment with paint specialist.' ),
                array( 'id' => 'studio', 'name' => 'In-Studio Thickness Check',   'price' => 499, 'desc' => 'Digital micron gauge reading + swirl & defect map report.' ),
                array( 'id' => 'master', 'name' => 'Master PPF + Ceramic Plan',   'price' => 999, 'desc' => 'Full vehicle protection blueprint, adjusted against final booking.' ),
            ),

            // Mode 1: 8 Direct Services (Aero Drift Stage)
            'services' => array(
                array(
                    'num' => '01', 'id' => 'matte-ppf', 'theme' => 'volt', 'badge' => 'NEW',
                    'name' => 'Matte PPF', 'subtitle' => 'Stealth Satin 200μm TPU',
                    'desc' => 'Self-healing matte polyurethane armor transforming gloss paint into satin stealth finish with 10-year warranty.',
                    'price' => 94999, 'img' => $archive_base . '06-porsche-stealth.jpg',
                    'f1' => '200μm TPU', 'f2' => 'Self-Healing', 'f3' => '10-Yr Warranty',
                ),
                array(
                    'num' => '02', 'id' => 'gloss-ppf', 'theme' => 'ember', 'badge' => '',
                    'name' => 'Gloss PPF', 'subtitle' => 'Mirror Liquid-Glass TPU',
                    'desc' => 'Optical-grade anti-yellowing clear film with edge-wrapped seams for invisible stone-chip and scratch immunity.',
                    'price' => 89999, 'img' => $archive_base . '01-ferrari-ppf.jpg',
                    'f1' => 'Liquid Glass', 'f2' => 'Anti-Yellow', 'f3' => 'Edge-Wrapped',
                ),
                array(
                    'num' => '03', 'id' => 'ceramic-shield', 'theme' => 'navy', 'badge' => 'PRO',
                    'name' => 'Ceramic Shield', 'subtitle' => '9H / 10H Hydrophobic Coat',
                    'desc' => 'IR-cured dual-layer SiO2 nano-ceramic armor with 118° water contact angle and deep showroom reflection.',
                    'price' => 24999, 'img' => $archive_base . '04-ceramic-amg.jpg',
                    'f1' => '9H / 10H SiO2', 'f2' => 'IR Cured', 'f3' => '118° Hydrophobic',
                ),
                array(
                    'num' => '04', 'id' => 'screen-shield', 'theme' => 'glacier', 'badge' => '',
                    'name' => 'Screen Shield', 'subtitle' => 'Scratch-Free Screen Protector',
                    'desc' => 'Precision-cut anti-glare 9H glass and optical film for curved infotainment displays and digital clusters.',
                    'price' => 4999, 'img' => $archive_base . '10-bmw-screen.jpg',
                    'f1' => 'Anti-Glare', 'f2' => '9H Hardness', 'f3' => 'Bubble-Free',
                ),
                array(
                    'num' => '05', 'id' => 'foam-jet-wash', 'theme' => 'aqua', 'badge' => '',
                    'name' => 'Foam Jet Wash', 'subtitle' => 'High-Tech Foam Jet Washing',
                    'desc' => 'pH-neutral snow foam blanket paired with automated touchless 160-bar jet gantry for zero-swirl cleaning.',
                    'price' => 2499, 'img' => $archive_base . '07-foam-cannon.jpg',
                    'f1' => 'pH 7.0 Foam', 'f2' => '160-Bar Jet', 'f3' => '0 PPM Rinse',
                ),
                array(
                    'num' => '06', 'id' => 'oem-parts', 'theme' => 'sandstone', 'badge' => '',
                    'name' => 'OEM Parts', 'subtitle' => '100% Genuine Spare Parts',
                    'desc' => 'VIN-matched brake rotors, performance pads, air/cabin filters, and authentic factory accessories.',
                    'price' => 6500, 'img' => $archive_base . '12-oem-parts.jpg',
                    'f1' => '100% Genuine', 'f2' => 'VIN Matched', 'f3' => 'Rotors & Pads',
                ),
                array(
                    'num' => '07', 'id' => 'car-health', 'theme' => 'olive', 'badge' => '',
                    'name' => 'Car Health', 'subtitle' => 'Digital OBD Diagnostics',
                    'desc' => 'Tablet-grade ECU scan across engine, gearbox, ABS, and sensors with a full multi-point health report.',
                    'price' => 1499, 'img' => $archive_base . '13-obd-diag.jpg',
                    'f1' => 'OBD ECU Scan', 'f2' => 'Sensor Check', 'f3' => 'Health Report',
                ),
                array(
                    'num' => '08', 'id' => 'oil-repair', 'theme' => 'burgundy', 'badge' => '',
                    'name' => 'Oil & Repair', 'subtitle' => 'Synthetic Oil & Brake Care',
                    'desc' => 'Factory-spec full-synthetic oil change, genuine filter swap, and precision brake pad & rotor servicing.',
                    'price' => 4499, 'img' => $archive_base . '14-oil-service.jpg',
                    'f1' => 'Full Synthetic', 'f2' => 'Filter Swap', 'f3' => 'Brake Service',
                ),
            ),

            // Mode 2: 6 Animated Payment Methods
            'payments' => array(
                array(
                    'num' => '01', 'id' => 'upi', 'theme' => 'aqua', 'badge' => '0% FEE',
                    'name' => 'UPI Express', 'subtitle' => 'GPay / PhonePe / Paytm QR',
                    'desc' => 'Instant zero-fee dynamic UPI checkout compatible with every Indian banking and UPI app.',
                    'f1' => 'Instant QR', 'f2' => 'Zero Fee', 'f3' => 'Auto Receipt',
                ),
                array(
                    'num' => '02', 'id' => 'card', 'theme' => 'navy', 'badge' => 'SSL',
                    'name' => 'Card Payment', 'subtitle' => 'Visa / Mastercard / RuPay',
                    'desc' => 'Floating 3D metallic card checkout secured with 256-bit bank-grade encryption and instant SMS receipt.',
                    'f1' => 'Credit/Debit', 'f2' => '256-Bit SSL', 'f3' => 'All Networks',
                ),
                array(
                    'num' => '03', 'id' => 'razorpay', 'theme' => 'lavender', 'badge' => 'ALL',
                    'name' => 'Razorpay Pay', 'subtitle' => 'Cards, UPI, Wallets & EMI',
                    'desc' => 'All-in-one payment gateway supporting no-cost EMI plans, wallets, net banking, and instant refunds.',
                    'f1' => 'EMI Ready', 'f2' => 'Wallets + UPI', 'f3' => 'Verified Safe',
                ),
                array(
                    'num' => '04', 'id' => 'netbanking', 'theme' => 'glacier', 'badge' => 'BANK',
                    'name' => 'Net Banking', 'subtitle' => 'All Major Indian Banks',
                    'desc' => 'Direct bank-to-bank checkout across HDFC, ICICI, SBI, Axis, Kotak, and 50+ supported Indian banks.',
                    'f1' => '50+ Banks', 'f2' => 'Direct Debit', 'f3' => 'Instant Confirm',
                ),
                array(
                    'num' => '05', 'id' => 'consult', 'theme' => 'ember', 'badge' => '₹299+',
                    'name' => 'Consult First', 'subtitle' => 'Lock ₹299 / ₹499 / ₹999 Slot',
                    'desc' => 'Pay a small refundable consultation fee first to book your expert paint inspection & custom quote.',
                    'f1' => 'Video / Bay', 'f2' => 'Micron Report', 'f3' => 'Fee Adjusted',
                ),
                array(
                    'num' => '06', 'id' => 'studio', 'theme' => 'olive', 'badge' => '₹0',
                    'name' => 'Pay at Studio', 'subtitle' => 'Zero Advance Token Booking',
                    'desc' => 'Reserve your bay slot right now with zero advance payment — settle comfortably after live vehicle inspection.',
                    'f1' => 'No Advance', 'f2' => 'Live Inspect', 'f3' => 'Flexible Pay',
                ),
            ),
        );
    }

    public static function get() {
        $saved = get_option( self::OPTION_KEY, array() );
        if ( ! is_array( $saved ) ) {
            $saved = array();
        }
        return array_replace_recursive( self::defaults(), $saved );
    }

    public static function opt( $key, $fallback = '' ) {
        $all = self::get();
        return isset( $all[ $key ] ) && $all[ $key ] !== '' ? $all[ $key ] : $fallback;
    }

    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_media' ) );
        add_action( 'admin_post_ak_suite_save', array( __CLASS__, 'handle_save' ) );
    }

    public static function menu() {
        add_menu_page(
            'AK PPF Shield Settings',
            'AK Shield Suite',
            'manage_options',
            'ak-shield-settings',
            array( __CLASS__, 'render_page' ),
            'dashicons-car',
            4
        );
    }

    public static function enqueue_media( $hook ) {
        if ( $hook === 'toplevel_page_ak-shield-settings' ) {
            wp_enqueue_media();
        }
    }

    public static function handle_save() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Unauthorized' );
        }
        check_admin_referer( 'ak_suite_save' );

        $current = self::get();
        $in      = isset( $_POST['ak'] ) && is_array( $_POST['ak'] ) ? wp_unslash( $_POST['ak'] ) : array();

        $text_fields = array(
            'brand_name', 'whatsapp_number', 'phone_display', 'address', 'city_default',
            'hours', 'upi_id', 'razorpay_key', 'footer_tagline',
        );
        foreach ( $text_fields as $k ) {
            if ( isset( $in[ $k ] ) ) {
                $current[ $k ] = sanitize_text_field( $in[ $k ] );
            }
        }
        $current['entry_gate_enabled'] = ! empty( $in['entry_gate_enabled'] ) ? '1' : '0';
        if ( isset( $in['owner_email'] ) ) {
            $current['owner_email'] = sanitize_email( $in['owner_email'] );
        }
        foreach ( array( 'webhook_url', 'alert_ping_url', 'map_embed_url', 'social_instagram', 'social_facebook' ) as $k ) {
            if ( isset( $in[ $k ] ) ) {
                $current[ $k ] = esc_url_raw( $in[ $k ] );
            }
        }
        foreach ( array( 'pickup_milestone', 'loyalty_points' ) as $k ) {
            if ( isset( $in[ $k ] ) ) {
                $current[ $k ] = max( 0, intval( $in[ $k ] ) );
            }
        }

        if ( isset( $in['services'] ) && is_array( $in['services'] ) ) {
            $svcs = array();
            foreach ( $in['services'] as $i => $row ) {
                $base   = $current['services'][ $i ] ?? array();
                $svcs[] = array(
                    'num'      => sanitize_text_field( $row['num'] ?? ( $base['num'] ?? sprintf( '%02d', $i + 1 ) ) ),
                    'id'       => sanitize_key( $base['id'] ?? 'svc-' . $i ),
                    'theme'    => sanitize_key( $row['theme'] ?? ( $base['theme'] ?? 'volt' ) ),
                    'badge'    => sanitize_text_field( $row['badge'] ?? '' ),
                    'name'     => sanitize_text_field( $row['name'] ?? '' ),
                    'subtitle' => sanitize_text_field( $row['subtitle'] ?? '' ),
                    'desc'     => sanitize_textarea_field( $row['desc'] ?? '' ),
                    'price'    => max( 0, intval( $row['price'] ?? 0 ) ),
                    'img'      => esc_url_raw( $row['img'] ?? '' ),
                    'f1'       => sanitize_text_field( $row['f1'] ?? '' ),
                    'f2'       => sanitize_text_field( $row['f2'] ?? '' ),
                    'f3'       => sanitize_text_field( $row['f3'] ?? '' ),
                );
            }
            $current['services'] = $svcs;
        }

        if ( isset( $in['consultations'] ) && is_array( $in['consultations'] ) ) {
            $cons = array();
            foreach ( $in['consultations'] as $i => $row ) {
                $base   = $current['consultations'][ $i ] ?? array();
                $cons[] = array(
                    'id'    => sanitize_key( $base['id'] ?? 'tier-' . $i ),
                    'name'  => sanitize_text_field( $row['name'] ?? '' ),
                    'price' => max( 0, intval( $row['price'] ?? 0 ) ),
                    'desc'  => sanitize_text_field( $row['desc'] ?? '' ),
                );
            }
            $current['consultations'] = $cons;
        }

        update_option( self::OPTION_KEY, $current );
        if ( has_action( 'litespeed_purge_all' ) ) {
            do_action( 'litespeed_purge_all' );
        }
        wp_safe_redirect( add_query_arg( array( 'page' => 'ak-shield-settings', 'saved' => '1' ), admin_url( 'admin.php' ) ) );
        exit;
    }

    public static function render_page() {
        $s = self::get();
        ?>
        <div class="wrap" style="max-width:1160px;background:#0e0f12;color:#f1f5f9;padding:26px 30px;border-radius:14px;margin:20px 20px 40px 0;">
            <h1 style="color:#fff;margin:0 0 6px;">AK PPF Shield Suite — Settings</h1>
            <p style="color:#94a3b8;margin:0 0 22px;">Edit all business contacts, Google Sheets Webhook URL, UPI / Razorpay details, Paid Consultation tiers, and all 8 Aero Drift Service items (with Media Library images). Shortcodes: <code>[ak_vanta_hero]</code>, <code>[ak_falcon_signin]</code>, <code>[ak_service_payment_stage]</code>, <code>[ak_studio_home_sections]</code>.</p>
            <?php if ( isset( $_GET['saved'] ) ) : ?>
                <div style="background:#064e3b;border:1px solid #10b981;color:#fff;padding:12px 16px;border-radius:8px;margin-bottom:18px;">Saved and cache cleared.</div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="ak_suite_save" />
                <?php wp_nonce_field( 'ak_suite_save' ); ?>
                <style>
                    .aks-box{background:#15171c;border:1px solid #262933;border-radius:12px;padding:20px;margin-bottom:18px;}
                    .aks-box h2{color:#38bdf8;margin:0 0 14px;font-size:16px;}
                    .aks-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px;}
                    .aks-f label{display:block;font-size:11px;text-transform:uppercase;color:#cbd5e1;margin-bottom:4px;font-weight:600;}
                    .aks-f input,.aks-f textarea,.aks-f select{width:100%;background:#0e0f12;color:#fff;border:1px solid #303440;border-radius:6px;padding:8px 10px;}
                    .aks-sub{background:#101116;border:1px solid #2a2e38;border-radius:8px;padding:14px;margin-bottom:12px;}
                </style>

                <div class="aks-box">
                    <h2>1. Studio Contact, Alerts &amp; Integrations</h2>
                    <div class="aks-grid">
                        <div class="aks-f"><label>Brand Name</label><input name="ak[brand_name]" value="<?php echo esc_attr( $s['brand_name'] ); ?>" /></div>
                        <div class="aks-f"><label>Owner Alert Email</label><input type="email" name="ak[owner_email]" value="<?php echo esc_attr( $s['owner_email'] ); ?>" /></div>
                        <div class="aks-f"><label>WhatsApp (digits w/ country code)</label><input name="ak[whatsapp_number]" value="<?php echo esc_attr( $s['whatsapp_number'] ); ?>" /></div>
                        <div class="aks-f"><label>Phone Display</label><input name="ak[phone_display]" value="<?php echo esc_attr( $s['phone_display'] ); ?>" /></div>
                        <div class="aks-f"><label>UPI ID (for UPI QR Pass)</label><input name="ak[upi_id]" value="<?php echo esc_attr( $s['upi_id'] ); ?>" /></div>
                        <div class="aks-f"><label>Razorpay Key ID (optional)</label><input name="ak[razorpay_key]" value="<?php echo esc_attr( $s['razorpay_key'] ); ?>" /></div>
                        <div class="aks-f"><label>Free Pickup Milestone (INR)</label><input name="ak[pickup_milestone]" value="<?php echo esc_attr( $s['pickup_milestone'] ); ?>" /></div>
                        <div class="aks-f"><label>Operating Hours</label><input name="ak[hours]" value="<?php echo esc_attr( $s['hours'] ); ?>" /></div>
                    </div>
                    <div class="aks-f" style="margin-top:12px;"><label>Google Apps Script Webhook URL (Bookings &amp; Sign-In Alerts)</label><input name="ak[webhook_url]" value="<?php echo esc_attr( $s['webhook_url'] ); ?>" placeholder="https://script.google.com/macros/s/.../exec" /></div>
                    <?php
                    $g_cb_uri  = home_url( '/wp-login.php?loginSocial=google' );
                    $g_ready   = class_exists( 'AK_PPF_REST' ) && AK_PPF_REST::is_nsl_google_ready();
                    $nsl_admin = admin_url( 'admin.php?page=nextend-social-login&view=provider-google' );
                    ?>
                    <div style="margin-top:12px;padding:12px 14px;border-radius:8px;background:#0b0f18;border:1px solid <?php echo $g_ready ? '#10b981' : '#334155'; ?>;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                        <div style="font-size:12.5px;color:#e2e8f0;">
                            <strong style="color:<?php echo $g_ready ? '#34d399' : '#38bdf8'; ?>;">Google OAuth <?php echo $g_ready ? 'Live' : '(Ready to Connect)'; ?>:</strong>
                            Authorized Redirect URI: <code style="background:#1e293b;padding:3px 7px;border-radius:5px;user-select:all;"><?php echo esc_html( $g_cb_uri ); ?></code>
                        </div>
                        <a href="<?php echo esc_url( $nsl_admin ); ?>" class="button" style="background:#2563eb;color:#fff;border-color:#2563eb;">Open Google OAuth Settings</a>
                    </div>
                    <div class="aks-f" style="margin-top:12px;"><label>Optional Alert Ping URL (Zapier / Make / WhatsApp API)</label><input name="ak[alert_ping_url]" value="<?php echo esc_attr( $s['alert_ping_url'] ); ?>" placeholder="https://..." /></div>
                    <div class="aks-f" style="margin-top:12px;"><label>Studio Address</label><input name="ak[address]" value="<?php echo esc_attr( $s['address'] ); ?>" /></div>
                    <div class="aks-f" style="margin-top:12px;"><label>Google Maps Embed URL</label><input name="ak[map_embed_url]" value="<?php echo esc_attr( $s['map_embed_url'] ); ?>" /></div>
                    <div class="aks-grid" style="margin-top:12px;">
                        <div class="aks-f"><label>Footer Brand Tagline</label><input name="ak[footer_tagline]" value="<?php echo esc_attr( $s['footer_tagline'] ); ?>" /></div>
                        <div class="aks-f"><label>Instagram URL</label><input name="ak[social_instagram]" value="<?php echo esc_attr( $s['social_instagram'] ); ?>" /></div>
                        <div class="aks-f"><label>Facebook URL</label><input name="ak[social_facebook]" value="<?php echo esc_attr( $s['social_facebook'] ); ?>" /></div>
                    </div>
                </div>

                <div class="aks-box">
                    <h2>2. Paid Expert Consultation Tiers</h2>
                    <div class="aks-grid">
                        <?php foreach ( $s['consultations'] as $i => $c ) : ?>
                            <div class="aks-sub">
                                <div class="aks-f"><label>Tier Name</label><input name="ak[consultations][<?php echo $i; ?>][name]" value="<?php echo esc_attr( $c['name'] ); ?>" /></div>
                                <div class="aks-f" style="margin-top:8px;"><label>Fee (INR)</label><input name="ak[consultations][<?php echo $i; ?>][price]" value="<?php echo esc_attr( $c['price'] ); ?>" /></div>
                                <div class="aks-f" style="margin-top:8px;"><label>Short Description</label><input name="ak[consultations][<?php echo $i; ?>][desc]" value="<?php echo esc_attr( $c['desc'] ); ?>" /></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="aks-box">
                    <h2>3. Aero Drift Direct Services (8 Editable Slots)</h2>
                    <?php foreach ( $s['services'] as $i => $svc ) : ?>
                        <div class="aks-sub">
                            <div class="aks-grid">
                                <div class="aks-f"><label>Service Name</label><input name="ak[services][<?php echo $i; ?>][name]" value="<?php echo esc_attr( $svc['name'] ); ?>" /></div>
                                <div class="aks-f"><label>Subtitle</label><input name="ak[services][<?php echo $i; ?>][subtitle]" value="<?php echo esc_attr( $svc['subtitle'] ); ?>" /></div>
                                <div class="aks-f"><label>Price (INR)</label><input name="ak[services][<?php echo $i; ?>][price]" value="<?php echo esc_attr( $svc['price'] ); ?>" /></div>
                                <div class="aks-f"><label>Badge</label><input name="ak[services][<?php echo $i; ?>][badge]" value="<?php echo esc_attr( $svc['badge'] ); ?>" /></div>
                                <div class="aks-f"><label>Theme</label>
                                    <select name="ak[services][<?php echo $i; ?>][theme]">
                                        <?php foreach ( array( 'volt', 'ember', 'navy', 'glacier', 'aqua', 'sandstone', 'olive', 'burgundy', 'lavender' ) as $th ) : ?>
                                            <option value="<?php echo esc_attr( $th ); ?>" <?php selected( $svc['theme'], $th ); ?>><?php echo esc_html( ucfirst( $th ) ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="aks-f" style="margin-top:8px;"><label>Description</label><textarea name="ak[services][<?php echo $i; ?>][desc]" rows="2"><?php echo esc_textarea( $svc['desc'] ); ?></textarea></div>
                            <div class="aks-grid" style="margin-top:8px;">
                                <div class="aks-f"><label>Feature 1</label><input name="ak[services][<?php echo $i; ?>][f1]" value="<?php echo esc_attr( $svc['f1'] ); ?>" /></div>
                                <div class="aks-f"><label>Feature 2</label><input name="ak[services][<?php echo $i; ?>][f2]" value="<?php echo esc_attr( $svc['f2'] ); ?>" /></div>
                                <div class="aks-f"><label>Feature 3</label><input name="ak[services][<?php echo $i; ?>][f3]" value="<?php echo esc_attr( $svc['f3'] ); ?>" /></div>
                            </div>
                            <div class="aks-f" style="margin-top:8px;">
                                <label>Service Image</label>
                                <div style="display:flex;gap:8px;">
                                    <input class="aks-media-url" name="ak[services][<?php echo $i; ?>][img]" value="<?php echo esc_attr( $svc['img'] ); ?>" />
                                    <button type="button" class="button aks-media-pick">Media</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="submit" style="background:#0ea5e9;color:#050608;font-weight:800;border:0;border-radius:8px;padding:12px 28px;cursor:pointer;">SAVE ALL SETTINGS</button>
            </form>
        </div>
        <script>
        jQuery(function($){
            $('.aks-media-pick').on('click', function(e){
                e.preventDefault();
                var $in = $(this).siblings('.aks-media-url');
                var frame = wp.media({ title: 'Choose Service Image', multiple: false });
                frame.on('select', function(){ $in.val(frame.state().get('selection').first().toJSON().url); });
                frame.open();
            });
        });
        </script>
        <?php
    }
}

AK_PPF_Settings::init();
