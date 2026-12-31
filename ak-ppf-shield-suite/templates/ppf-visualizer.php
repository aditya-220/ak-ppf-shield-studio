<?php
/**
 * AK PPF Shield v4.6.0 — Interactive Car Photo Upload -> Live Before/After PPF Visualizer.
 * Shortcode: [ak_ppf_visualizer]
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$st = AK_SUITE_URL . 'assets/studio/';
$s  = AK_PPF_Settings::get();
$wa = preg_replace( '/\D+/', '', $s['whatsapp_number'] );
?>
<section id="try-ppf-visualizer" class="akv-sec" aria-label="Interactive Car PPF Visualizer">
  <div class="akv-in">
    <div class="akv-head" data-ak-reveal="up">
      <span class="ak-eyebrow akv-eye">INTERACTIVE STUDIO PREVIEW</span>
      <h2 class="ak-h2-lock">Try PPF on Your Car</h2>
      <p class="ak-body-lock akv-sub">Upload a photo of your own car or pick a studio sample below to preview 200&mu;m Gloss Clear PPF, Stealth Satin Matte PPF, and 9H Carbon Ceramic Shield live.</p>
    </div>

    <!-- Upload Dropzone + 3 Sample Cars -->
    <div class="akv-controls">
      <div class="akv-drop" id="akv-drop" tabindex="0" role="button" aria-label="Upload your car photo">
        <input type="file" id="akv-file" accept="image/jpeg,image/png,image/webp" hidden />
        <div class="akv-drop-ico" aria-hidden="true">&#8679;</div>
        <div>
          <strong>Drop your car photo here or click to upload</strong>
          <span>JPG, PNG or WebP (max 10MB) &bull; Processed privately in your browser &mdash; never stored on our servers.</span>
        </div>
      </div>

      <div class="akv-samples" aria-label="Instant sample cars">
        <span class="akv-samp-lbl">Instant Samples:</span>
        <button type="button" class="akv-samp is-on" data-akv-sample="<?php echo esc_url( $st . 'bmw_m4_gloss.webp' ); ?>">BMW M4</button>
        <button type="button" class="akv-samp" data-akv-sample="<?php echo esc_url( $st . 'bmw-m3-coupe-skyblue-gloss-ppf.webp' ); ?>">BMW M3 Sky Blue</button>
        <button type="button" class="akv-samp" data-akv-sample="<?php echo esc_url( $st . 'maybach-gls600-ceramic.webp' ); ?>">Maybach GLS 600</button>
      </div>
    </div>

    <!-- Finish Selector + Mode Switcher -->
    <div class="akv-bar">
      <div class="akv-finishes" role="tablist" aria-label="PPF finish">
        <button type="button" class="akv-fin is-on" data-akv-fin="gloss" role="tab" aria-selected="true">200&mu;m Gloss Clear PPF</button>
        <button type="button" class="akv-fin" data-akv-fin="matte" role="tab" aria-selected="false">Stealth Satin Matte PPF</button>
        <button type="button" class="akv-fin" data-akv-fin="ceramic" role="tab" aria-selected="false">9H Carbon Ceramic Shield</button>
      </div>
      <div class="akv-modes">
        <button type="button" class="akv-mode is-on" data-akv-mode="split">Drag Slider</button>
        <button type="button" class="akv-mode" data-akv-mode="after">Full After</button>
        <button type="button" class="akv-mode" data-akv-mode="before">Original</button>
        <button type="button" class="akv-upload-new" id="akv-upload-new">Upload New Photo</button>
      </div>
    </div>

    <!-- 60fps Canvas Before/After Comparison Stage -->
    <div class="akv-stage" id="akv-stage" tabindex="0" aria-label="Before and After PPF comparison slider. Use Left and Right arrow keys or drag.">
      <canvas id="akv-canvas"></canvas>
      <div class="akv-line" id="akv-line" aria-hidden="true"><span>&#8596;</span></div>
      <span class="akv-tag is-l" id="akv-tag-l">Original Paint</span>
      <span class="akv-tag is-r" id="akv-tag-r">200&mu;m Gloss Clear PPF</span>
    </div>

    <!-- Lead Conversion Strip -->
    <div class="akv-cta-strip">
      <a href="<?php echo esc_url( 'https://wa.me/' . $wa . '?text=' . rawurlencode( 'Hi AK PPF Shield, I tried the PPF Visualizer (200um Gloss Clear PPF) and want a Free Studio AI Mockup!' ) ); ?>" target="_blank" rel="noopener" class="akv-cta-wa" id="akv-cta-wa" data-ak-mag>Get Free Studio AI Mockup on WhatsApp</a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="akv-cta-book" data-ak-mag>Book Paint-Depth Inspection &rarr;</a>
    </div>
  </div>
</section>
