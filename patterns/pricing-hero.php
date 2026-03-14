<?php
/**
 * Title: Pricing Hero
 * Slug: oryx-ai/pricing-hero
 * Description: Centered pricing page hero with radial gradient background and monthly/annual toggle.
 * Categories: oryx-ai
 * Keywords: pricing, hero, toggle, plans
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-pricing-hero" aria-labelledby="pricing-hero-heading">
  <div class="oryx-pricing-hero__glow" aria-hidden="true"></div>
  <div class="oryx-container oryx-pricing-hero__inner">

    <span class="oryx-label"><?php esc_html_e( 'Transparent Pricing', 'oryx-ai' ); ?></span>
    <h1 id="pricing-hero-heading" class="oryx-pricing-hero__heading">
      <?php esc_html_e( 'Simple plans. Serious AI.', 'oryx-ai' ); ?>
    </h1>
    <p class="oryx-pricing-hero__sub">
      <?php esc_html_e( 'No hidden fees. No lock-in contracts. Cancel anytime.', 'oryx-ai' ); ?>
    </p>

    <!-- Monthly / Annual Toggle -->
    <div class="oryx-pricing-toggle" id="pricing-toggle" aria-label="<?php esc_attr_e( 'Pricing period selector', 'oryx-ai' ); ?>">
      <button class="oryx-pricing-toggle__option oryx-pricing-toggle__option--active" id="toggle-monthly" aria-pressed="true">
        <?php esc_html_e( 'Monthly', 'oryx-ai' ); ?>
      </button>
      <div class="oryx-pricing-toggle__track" role="presentation">
        <div class="oryx-pricing-toggle__thumb"></div>
      </div>
      <button class="oryx-pricing-toggle__option" id="toggle-annual" aria-pressed="false">
        <?php esc_html_e( 'Annual', 'oryx-ai' ); ?>
        <span class="oryx-pricing-toggle__badge"><?php esc_html_e( 'Save 20%', 'oryx-ai' ); ?></span>
      </button>
    </div>

  </div>
</section>
<!-- /wp:html -->
