<?php
/**
 * AK PPF Shield Suite — True Full-Screen Blank Canvas Template.
 * Used for Sign In ([ak_falcon_signin]), Aero Stage (/services/), and Home ([ak_vanta_hero]).
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <style>html,body{margin:0;padding:0;background:#08080A;}</style>
</head>
<body <?php body_class( 'ak-blank-canvas' ); ?>>
<?php wp_body_open(); ?>
<?php
while ( have_posts() ) :
    the_post();
    the_content();
endwhile;
?>
<?php wp_footer(); ?>
</body>
</html>
