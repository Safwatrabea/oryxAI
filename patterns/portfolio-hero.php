<?php
/**
 * Title: Portfolio Hero
 * Slug: oryx-ai/portfolio-hero
 * Description: Centered hero for the portfolio page with bilingual text and gradient glow.
 * Categories: oryx-ai
 * Keywords: portfolio, hero, work, cases
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-portfolio-hero" aria-labelledby="portfolio-hero-heading">
  <div class="oryx-portfolio-hero__glow" aria-hidden="true"></div>
  <div class="oryx-container oryx-portfolio-hero__inner">

    <span class="oryx-label"><?php esc_html_e( 'Portfolio', 'oryx-ai' ); ?></span>
    <h1 id="portfolio-hero-heading" class="oryx-portfolio-hero__heading">
      <?php esc_html_e( 'Our ', 'oryx-ai' ); ?><span class="oryx-gradient-text"><?php esc_html_e( 'Case Studies', 'oryx-ai' ); ?></span>
    </h1>
    <p class="oryx-portfolio-hero__sub">
      <?php esc_html_e( 'See how we\'ve helped businesses transform with AI automation', 'oryx-ai' ); ?>
    </p>

  </div>
</section>
<!-- /wp:html -->
