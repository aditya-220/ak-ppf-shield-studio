<?php
/**
 * VANTA R 4-Step Configurator View (NO Hero Video).
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$brand_lbl = AK_PPF_Settings::opt( 'brand_name', 'AK PPF SHIELD' );
if ( function_exists( 'ak_render_navbar' ) ) {
    ak_render_navbar( 'home' );
}
?>
<section id="ak-vanta-root" class="vr-root" aria-label="VANTA R Car Configurator">
  <div id="vr-app" class="vr-app">
    <header class="vr-topbar" id="vr-topbar">
      <div class="vr-tabs" role="tablist">
        <button type="button" class="vr-tab is-active" data-step="0" role="tab">Colours</button>
        <button type="button" class="vr-tab" data-step="1" role="tab">Wheels</button>
        <button type="button" class="vr-tab" data-step="2" role="tab">Interior</button>
        <button type="button" class="vr-tab is-deco" disabled tabindex="-1">Power</button>
        <button type="button" class="vr-tab is-deco" disabled tabindex="-1">Aero</button>
        <button type="button" class="vr-tab" data-step="3" role="tab">Finish</button>
      </div>
      <div class="vr-top-right">
        <span class="vr-model-tag">VANTA R</span>
        <button type="button" class="vr-next-btn" id="vr-next-btn">Next step</button>
      </div>
    </header>
    <div class="vr-stage" id="vr-stage">
      <div class="vr-bg-base" id="vr-bg-base"></div>
      <div class="vr-bg-reveal" id="vr-bg-reveal"></div>
      <div class="vr-cam" id="vr-cam">
        <div class="vr-car-layer" id="vr-car-base"></div>
        <div class="vr-car-layer vr-car-reveal" id="vr-car-reveal"></div>
        <div class="vr-wheel-slot" id="vr-wheel-slot" aria-hidden="true">
          <div class="vr-rim-wrap" id="vr-rim-old"></div>
          <div class="vr-rim-wrap" id="vr-rim-new"></div>
          <div class="vr-dip-disc" id="vr-dip-disc"></div>
          <div class="vr-caliper-static" id="vr-caliper-static"></div>
        </div>
      </div>
      <div class="vr-interior-wrap" id="vr-interior-wrap" aria-hidden="true">
        <div class="vr-frame" id="vr-frame">
          <div class="vr-int-img" id="vr-int-base"></div>
          <div class="vr-int-img vr-int-reveal" id="vr-int-reveal"></div>
        </div>
      </div>
      <div class="vr-colour-ticker" id="vr-colour-ticker"><div class="vr-ticker-track" id="vr-ticker-track"></div></div>
      <aside class="vr-wheel-cards" id="vr-wheel-cards"></aside>
      <aside class="vr-mat-cards" id="vr-mat-cards"></aside>
      <div class="vr-summary" id="vr-summary" aria-hidden="true">
        <div class="vr-sum-inner" id="vr-sum-inner">
          <div class="vr-sum-left">
            <span class="vr-sum-kicker">CONFIGURATION COMPLETE</span>
            <h1 class="vr-sum-title">VANTA R</h1>
            <div class="vr-sum-topcar" id="vr-sum-topcar"></div>
          </div>
          <div class="vr-sum-right">
            <div class="vr-sum-cards">
              <div class="vr-sum-card"><small>Range</small><strong>620 km (est.)</strong></div>
              <div class="vr-sum-card"><small>Upgrades</small><strong>Track Handling Package +15 hp / -20 kg</strong></div>
              <div class="vr-sum-card"><small>Colour</small><strong id="vr-sum-col">Crimson</strong></div>
              <div class="vr-sum-card"><small>Wheels</small><strong id="vr-sum-whl">01 Aero Spoke</strong></div>
              <div class="vr-sum-card"><small>Interior</small><strong id="vr-sum-int">01 Carbon Fibre</strong></div>
            </div>
            <div class="vr-sum-actions">
              <button type="button" class="vr-sum-back" id="vr-sum-back">Back to edit</button>
              <a href="<?php echo esc_url( home_url( '/services/?service=matte-ppf' ) ); ?>" class="vr-sum-cta">Protect with AK PPF Shield</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="vr-cursor" id="vr-cursor" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="#c42a2a"><path d="M4 2l16 9-7 2-3 8z"/></svg></div>
    <button type="button" class="vr-explore-btn" id="vr-explore-btn">Explore Studio</button>
  </div>
  <div class="vr-loader" id="vr-loader"><span>VANTA R</span><div class="vr-loader-bar"><i id="vr-loader-fill"></i></div></div>
</section>
