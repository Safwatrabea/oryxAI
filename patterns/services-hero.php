<?php
/**
 * Title: Services Hero
 * Slug: oryx-ai/services-hero
 * Description: Hero for the Services archive page with animated dot grid, tag strip.
 * Categories: oryx-ai
 * Keywords: services, hero, filter, categories
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-services-hero" aria-labelledby="services-hero-heading">
  <div class="oryx-services-hero__dot-grid" aria-hidden="true"></div>
  <div class="oryx-container oryx-services-hero__inner">

    <span class="oryx-label"><?php esc_html_e( 'What We Do', 'oryx-ai' ); ?></span>
    <h1 id="services-hero-heading" class="oryx-services-hero__heading">
      <?php esc_html_e( 'AI Services built for real business problems', 'oryx-ai' ); ?>
    </h1>
    <p class="oryx-services-hero__sub">
      <?php esc_html_e( 'From intelligent chatbots to full-stack AI automation — every solution we deliver is production-ready, Arabic-first, and designed to generate ROI within 30 days.', 'oryx-ai' ); ?>
    </p>

    <div class="oryx-services-hero__ctas">
      <a href="#services-grid" class="oryx-btn oryx-btn--primary">
        <?php esc_html_e( 'See All Services', 'oryx-ai' ); ?>
      </a>
      <a href="<?php echo esc_url( '/contact' ); ?>" class="oryx-btn oryx-btn--outline">
        <?php esc_html_e( 'Book a Call', 'oryx-ai' ); ?>
      </a>
    </div>

    <!-- Tag Strip -->
    <div class="oryx-services-hero__tags" role="list" aria-label="<?php esc_attr_e( 'Service categories', 'oryx-ai' ); ?>">
      <span class="oryx-tag" role="listitem"><?php esc_html_e( 'AI Agents', 'oryx-ai' ); ?></span>
      <span class="oryx-tag" role="listitem"><?php esc_html_e( 'Chatbots', 'oryx-ai' ); ?></span>
      <span class="oryx-tag" role="listitem"><?php esc_html_e( 'Workflows', 'oryx-ai' ); ?></span>
      <span class="oryx-tag" role="listitem"><?php esc_html_e( 'Custom GPT', 'oryx-ai' ); ?></span>
      <span class="oryx-tag" role="listitem"><?php esc_html_e( 'Voice AI', 'oryx-ai' ); ?></span>
    </div>

  </div>
</section>
<!-- /wp:html -->
