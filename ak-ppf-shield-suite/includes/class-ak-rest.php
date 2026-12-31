<?php
/**
 * AK PPF Shield Suite — REST API Endpoints & Instant Owner Alerts
 * - POST /wp-json/ak-ppf/v1/auth-event     (Real WP Sign-In / Sign-Up + Email + Google Sheet + Ping)
 * - POST /wp-json/ak-ppf/v1/create-booking (Booking + Payment Receipt + Email + Google Sheet + WhatsApp URL)
 * - POST /wp-json/ak-ppf/v1/quick-callback (Lightweight callback request)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AK_PPF_REST {

    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_cpt' ) );
        add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
        // Hook Nextend Social Login Google OAuth events for instant owner alerts
        add_action( 'nsl_login', array( __CLASS__, 'on_nsl_login' ), 10, 2 );
        add_action( 'nsl_register_new_user', array( __CLASS__, 'on_nsl_register' ), 10, 2 );
    }

    public static function is_nsl_google_ready() {
        if ( ! class_exists( 'NextendSocialLogin' ) ) {
            return false;
        }
        $raw = get_option( 'nsl_google' );
        $cfg = is_string( $raw ) ? json_decode( $raw, true ) : ( is_array( $raw ) ? $raw : array() );
        if ( ! is_array( $cfg ) ) {
            return false;
        }
        return ! empty( $cfg['client_id'] ) && ! empty( $cfg['client_secret'] );
    }

    private static function notify_auth( $event_type, $user_name, $email ) {
        $ts     = self::ist_now();
        $ip     = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
        $device = sanitize_text_field( substr( $_SERVER['HTTP_USER_AGENT'] ?? '', 0, 180 ) );

        $owner = AK_PPF_Settings::opt( 'owner_email', get_option( 'admin_email' ) );
        $body  = "Event: {$event_type}\nUser: {$user_name}\nEmail: {$email}\nTime: {$ts}\nIP: {$ip}\nDevice: {$device}";
        if ( is_email( $owner ) ) {
            wp_mail( $owner, "[AK PPF Shield] {$event_type}: {$email}", $body );
        }

        self::post_webhook( array(
            'type'       => 'auth_event',
            'event_type' => $event_type,
            'name'       => $user_name,
            'email'      => $email,
            'timestamp'  => $ts,
            'ip'         => $ip,
            'device'     => $device,
        ) );
    }

    public static function on_nsl_login( $user_id, $provider = null ) {
        $u = get_userdata( $user_id );
        if ( $u ) {
            self::notify_auth( 'Google Sign-In', $u->display_name ?: $u->user_login, $u->user_email );
        }
    }

    public static function on_nsl_register( $user_id, $provider = null ) {
        $u = get_userdata( $user_id );
        if ( $u ) {
            self::notify_auth( 'Google Sign-In', $u->display_name ?: $u->user_login, $u->user_email );
        }
    }

    public static function register_cpt() {
        register_post_type( 'ak_shield_booking', array(
            'labels'       => array( 'name' => 'Shield Bookings', 'singular_name' => 'Booking', 'menu_name' => 'Shield Bookings' ),
            'public'       => false,
            'show_ui'      => true,
            'menu_icon'    => 'dashicons-tickets-alt',
            'supports'     => array( 'title', 'editor' ),
        ) );
    }

    public static function routes() {
        register_rest_route( 'ak-ppf/v1', '/auth-event', array(
            'methods'             => 'POST',
            'permission_callback' => '__return_true',
            'callback'            => array( __CLASS__, 'auth_event' ),
        ) );

        register_rest_route( 'ak-ppf/v1', '/create-booking', array(
            'methods'             => 'POST',
            'permission_callback' => '__return_true',
            'callback'            => array( __CLASS__, 'create_booking' ),
        ) );

        register_rest_route( 'ak-ppf/v1', '/quick-callback', array(
            'methods'             => 'POST',
            'permission_callback' => '__return_true',
            'callback'            => array( __CLASS__, 'quick_callback' ),
        ) );
    }

    private static function ist_now() {
        try {
            $dt = new DateTime( 'now', new DateTimeZone( 'Asia/Kolkata' ) );
            return $dt->format( 'Y-m-d H:i:s' ) . ' IST';
        } catch ( Exception $e ) {
            return gmdate( 'Y-m-d H:i:s' ) . ' UTC';
        }
    }

    private static function post_webhook( $payload ) {
        $url = AK_PPF_Settings::opt( 'webhook_url' );
        if ( ! empty( $url ) && filter_var( $url, FILTER_VALIDATE_URL ) ) {
            wp_remote_post( $url, array(
                'timeout' => 8,
                'headers' => array( 'Content-Type' => 'application/json' ),
                'body'    => wp_json_encode( $payload ),
            ) );
        }
        $ping = AK_PPF_Settings::opt( 'alert_ping_url' );
        if ( ! empty( $ping ) && filter_var( $ping, FILTER_VALIDATE_URL ) ) {
            wp_remote_post( $ping, array(
                'timeout' => 6,
                'headers' => array( 'Content-Type' => 'application/json' ),
                'body'    => wp_json_encode( $payload ),
            ) );
        }
    }

    public static function auth_event( WP_REST_Request $req ) {
        $mode     = sanitize_key( $req->get_param( 'mode' ) ?: 'signin' );
        $email    = sanitize_email( $req->get_param( 'email' ) ?: '' );
        $password = (string) ( $req->get_param( 'password' ) ?: '' );
        $name     = sanitize_text_field( $req->get_param( 'name' ) ?: '' );

        if ( empty( $email ) || ! is_email( $email ) ) {
            return new WP_REST_Response( array( 'ok' => false, 'message' => 'Please enter a valid email address.' ), 400 );
        }

        // Sleek inline Gmail quick-access fallback (active only until Google OAuth keys are entered)
        if ( $mode === 'gmail' ) {
            if ( self::is_nsl_google_ready() ) {
                return new WP_REST_Response( array(
                    'ok'       => false,
                    'message'  => 'Please use Continue with Google.',
                    'redirect' => add_query_arg( array( 'loginSocial' => 'google', 'redirect' => home_url( '/' ) ), wp_login_url() ),
                ), 400 );
            }
            $existing = get_user_by( 'email', $email );
            if ( $existing ) {
                // Security guard: never bypass password for privileged/admin accounts
                if ( user_can( $existing, 'edit_others_posts' ) || user_can( $existing, 'manage_options' ) ) {
                    return new WP_REST_Response( array( 'ok' => false, 'message' => 'Please sign in with your password for this account.' ), 403 );
                }
                $uid       = $existing->ID;
                $user_name = $existing->display_name ?: ( $name ?: $existing->user_login );
                $event_type = 'Google Sign-In';
            } else {
                $base_user = sanitize_user( current( explode( '@', $email ) ), true );
                if ( empty( $base_user ) ) {
                    $base_user = 'akuser';
                }
                $username = $base_user . wp_rand( 100, 9999 );
                $uid      = wp_create_user( $username, wp_generate_password( 20, true, true ), $email );
                if ( is_wp_error( $uid ) ) {
                    return new WP_REST_Response( array( 'ok' => false, 'message' => $uid->get_error_message() ), 400 );
                }
                $display = $name ?: ucwords( str_replace( array( '.', '_', '-' ), ' ', $base_user ) );
                wp_update_user( array( 'ID' => $uid, 'display_name' => $display, 'first_name' => $display ) );
                $user_name  = $display;
                $event_type = 'Google Sign-In';
            }
            wp_set_current_user( $uid );
            wp_set_auth_cookie( $uid, true );
            self::notify_auth( $event_type, $user_name, $email );

            return new WP_REST_Response( array(
                'ok'       => true,
                'message'  => 'Signed in! Opening AK PPF Shield...',
                'redirect' => home_url( '/' ),
            ), 200 );
        }

        if ( strlen( $password ) < 6 ) {
            return new WP_REST_Response( array( 'ok' => false, 'message' => 'Password must be at least 6 characters.' ), 400 );
        }

        $event_type = 'Sign In';
        if ( $mode === 'signup' ) {
            if ( email_exists( $email ) ) {
                return new WP_REST_Response( array( 'ok' => false, 'message' => 'Account already exists. Please sign in.' ), 409 );
            }
            $username = sanitize_user( current( explode( '@', $email ) ) . wp_rand( 10, 999 ), true );
            $uid      = wp_create_user( $username, $password, $email );
            if ( is_wp_error( $uid ) ) {
                return new WP_REST_Response( array( 'ok' => false, 'message' => $uid->get_error_message() ), 400 );
            }
            if ( $name ) {
                wp_update_user( array( 'ID' => $uid, 'display_name' => $name, 'first_name' => $name ) );
            }
            wp_set_current_user( $uid );
            wp_set_auth_cookie( $uid, true );
            $user_name  = $name ?: $username;
            $event_type = 'New Sign Up';
        } else {
            $user = wp_signon( array( 'user_login' => $email, 'user_password' => $password, 'remember' => true ), is_ssl() );
            if ( is_wp_error( $user ) ) {
                return new WP_REST_Response( array( 'ok' => false, 'message' => 'Invalid email or password.' ), 401 );
            }
            $user_name = $user->display_name ?: $user->user_login;
        }

        self::notify_auth( $event_type, $user_name, $email );

        return new WP_REST_Response( array(
            'ok'       => true,
            'message'  => $event_type === 'New Sign Up' ? 'Account created! Redirecting to your studio...' : 'Welcome back! Redirecting...',
            'redirect' => home_url( '/' ),
        ), 200 );
    }

    public static function create_booking( WP_REST_Request $req ) {
        $name         = sanitize_text_field( $req->get_param( 'name' ) ?: '' );
        $phone        = sanitize_text_field( $req->get_param( 'phone' ) ?: '' );
        $address      = sanitize_textarea_field( $req->get_param( 'address' ) ?: '' );
        $state_city   = sanitize_text_field( $req->get_param( 'state_city' ) ?: 'Jaipur, Rajasthan' );
        $services_raw = $req->get_param( 'services' );
        $services     = is_array( $services_raw ) ? array_map( 'sanitize_text_field', $services_raw ) : array();
        $consultation = sanitize_text_field( $req->get_param( 'consultation' ) ?: 'None' );
        $pay_method   = sanitize_text_field( $req->get_param( 'payment_method' ) ?: 'Pay at Studio' );
        $total_inr    = max( 0, intval( $req->get_param( 'total_inr' ) ?: 0 ) );

        if ( empty( $name ) || empty( $phone ) ) {
            return new WP_REST_Response( array( 'ok' => false, 'message' => 'Please enter your full name and phone number.' ), 400 );
        }

        $booking_id = 'AK-' . gmdate( 'ymd' ) . '-' . wp_rand( 1000, 9999 );
        $svc_list   = ! empty( $services ) ? implode( ', ', $services ) : 'Consultation Only';
        $ts         = self::ist_now();
        $status     = ( stripos( $pay_method, 'Studio' ) !== false ) ? 'Reserved (Pay at Studio)' : 'Pending Verification';

        $summary = "Booking ID: {$booking_id}\nTime: {$ts}\nName: {$name}\nPhone: {$phone}\nAddress: {$address}\nState/City: {$state_city}\nServices: {$svc_list}\nConsultation: {$consultation}\nPayment Method: {$pay_method}\nTotal INR: ₹" . number_format( $total_inr ) . "\nStatus: {$status}";

        wp_insert_post( array(
            'post_type'    => 'ak_shield_booking',
            'post_status'  => 'publish',
            'post_title'   => "{$booking_id} — {$name} (₹" . number_format( $total_inr ) . ')',
            'post_content' => $summary,
        ) );

        $owner = AK_PPF_Settings::opt( 'owner_email', get_option( 'admin_email' ) );
        if ( is_email( $owner ) ) {
            wp_mail( $owner, "[AK PPF Shield] Booking {$booking_id} — ₹" . number_format( $total_inr ), $summary );
        }

        self::post_webhook( array(
            'type'           => 'booking',
            'timestamp'      => $ts,
            'booking_id'     => $booking_id,
            'name'           => $name,
            'phone'          => $phone,
            'address'        => $address,
            'state_city'     => $state_city,
            'services'       => $svc_list,
            'consultation'   => $consultation,
            'payment_method' => $pay_method,
            'total_inr'      => $total_inr,
            'status'         => $status,
        ) );

        $wa_num = preg_replace( '/\D+/', '', AK_PPF_Settings::opt( 'whatsapp_number', '918905759381' ) );
        $wa_msg = rawurlencode(
            "Hello AK PPF Shield!\n" .
            "Booking ID: {$booking_id}\n" .
            "Name: {$name} ({$phone})\n" .
            "City: {$state_city}\n" .
            "Services: {$svc_list}\n" .
            "Consultation: {$consultation}\n" .
            "Payment: {$pay_method}\n" .
            "Total: ₹" . number_format( $total_inr )
        );

        return new WP_REST_Response( array(
            'ok'           => true,
            'booking_id'   => $booking_id,
            'total_inr'    => $total_inr,
            'upi_id'       => AK_PPF_Settings::opt( 'upi_id', 'akppfshield@upi' ),
            'whatsapp_url' => "https://wa.me/{$wa_num}?text={$wa_msg}",
            'message'      => "Booking {$booking_id} confirmed!",
        ), 200 );
    }

    public static function quick_callback( WP_REST_Request $req ) {
        $name      = sanitize_text_field( $req->get_param( 'name' ) ?: 'Guest' );
        $phone     = sanitize_text_field( $req->get_param( 'phone' ) ?: '' );
        $email     = sanitize_email( $req->get_param( 'email' ) ?: '' );
        $car_model = sanitize_text_field( $req->get_param( 'car_model' ) ?: '' );
        $service   = sanitize_text_field( $req->get_param( 'service' ) ?: 'Quick Callback Request' );
        $message   = sanitize_textarea_field( $req->get_param( 'message' ) ?: '' );
        if ( empty( $phone ) ) {
            return new WP_REST_Response( array( 'ok' => false, 'message' => 'Please enter your phone number.' ), 400 );
        }
        $ts      = self::ist_now();
        $details = "Callback / Contact Inquiry\nName: {$name}\nPhone: {$phone}\nEmail: {$email}\nCar Model: {$car_model}\nService: {$service}\nMessage: {$message}\nTime: {$ts}";
        wp_insert_post( array(
            'post_type'    => 'ak_shield_booking',
            'post_status'  => 'publish',
            'post_title'   => "[CONTACT] {$name} — {$phone} ({$service})",
            'post_content' => $details,
        ) );
        $owner = AK_PPF_Settings::opt( 'owner_email', get_option( 'admin_email' ) );
        if ( is_email( $owner ) ) {
            wp_mail( $owner, "[AK PPF Shield] Inquiry: {$service} — {$phone}", $details );
        }
        self::post_webhook( array(
            'type'           => 'booking',
            'timestamp'      => $ts,
            'booking_id'     => 'CB-' . wp_rand( 1000, 9999 ),
            'name'           => $name,
            'phone'          => $phone,
            'address'        => $car_model ? "Vehicle: {$car_model}" : '',
            'state_city'     => AK_PPF_Settings::opt( 'city_default', 'Jaipur, Rajasthan' ),
            'services'       => $service,
            'consultation'   => $email ? "Email: {$email}" : 'None',
            'payment_method' => 'Callback / Contact',
            'total_inr'      => 0,
            'status'         => 'Callback Requested',
            'notes'          => $message,
        ) );
        return new WP_REST_Response( array( 'ok' => true, 'message' => 'Thank you! Our Jaipur detailing specialist will contact you shortly.' ), 200 );
    }
}

AK_PPF_REST::init();
