<?php
/**
 * AK PPF Shield Suite — Native Elementor Widgets.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AK_PPF_Widget_Vanta_Hero extends \Elementor\Widget_Base {
    public function get_name() { return 'ak_vanta_hero'; }
    public function get_title() { return 'AK VANTA R Hero (NO Video)'; }
    public function get_icon() { return 'eicon-slider-full-screen'; }
    public function get_categories() { return array( 'general' ); }
    protected function render() { echo do_shortcode( '[ak_vanta_hero]' ); }
}

class AK_PPF_Widget_Falcon_Signin extends \Elementor\Widget_Base {
    public function get_name() { return 'ak_falcon_signin'; }
    public function get_title() { return 'AK Falcon Video Sign-In'; }
    public function get_icon() { return 'eicon-lock-user'; }
    public function get_categories() { return array( 'general' ); }
    protected function render() { echo do_shortcode( '[ak_falcon_signin]' ); }
}

class AK_PPF_Widget_Aero_Stage extends \Elementor\Widget_Base {
    public function get_name() { return 'ak_service_payment_stage'; }
    public function get_title() { return 'AK Aero Drift Service & Payment'; }
    public function get_icon() { return 'eicon-products'; }
    public function get_categories() { return array( 'general' ); }
    protected function render() { echo do_shortcode( '[ak_service_payment_stage]' ); }
}

class AK_PPF_Widget_Home_Sections extends \Elementor\Widget_Base {
    public function get_name() { return 'ak_studio_home_sections'; }
    public function get_title() { return 'AK Studio Home Sections'; }
    public function get_icon() { return 'eicon-gallery-grid'; }
    public function get_categories() { return array( 'general' ); }
    protected function render() { echo do_shortcode( '[ak_studio_home_sections]' ); }
}
