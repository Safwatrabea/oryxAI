<?php
/**
 * Title: Single Service Hero
 * Slug: oryx-ai/single-service-hero
 * Description: Full-width hero for individual service pages — split layout with circuit SVG illustration.
 * Categories: oryx-ai
 * Keywords: service, hero, single, detail
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-single-svc-hero" aria-labelledby="single-svc-heading">
  <div class="oryx-single-svc-hero__glow" aria-hidden="true"></div>
  <div class="oryx-container oryx-single-svc-hero__inner">

    <!-- Left: Text -->
    <div class="oryx-single-svc-hero__text">
      <!-- Breadcrumb -->
      <nav class="oryx-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb navigation', 'oryx-ai' ); ?>">
        <a href="<?php echo esc_url( '/' ); ?>"><?php esc_html_e( 'Home', 'oryx-ai' ); ?></a>
        <span aria-hidden="true"> › </span>
        <a href="<?php echo esc_url( '/services' ); ?>"><?php esc_html_e( 'Services', 'oryx-ai' ); ?></a>
        <span aria-hidden="true"> › </span>
        <span><?php the_title(); ?></span>
      </nav>

      <!-- Category tag -->
      <span class="oryx-service-cat-pill"><?php the_terms( get_the_ID(), 'service_category', '', ', ' ); ?></span>

      <h1 id="single-svc-heading" class="oryx-single-svc-hero__heading"><?php the_title(); ?></h1>

      <p class="oryx-single-svc-hero__sub"><?php the_excerpt(); ?></p>

      <div class="oryx-single-svc-hero__ctas">
        <a href="<?php echo esc_url( '/contact?service=' . get_the_slug() ); ?>" class="oryx-btn oryx-btn--primary">
          <?php esc_html_e( 'Get This Service', 'oryx-ai' ); ?>
        </a>
        <a href="<?php echo esc_url( '/portfolio' ); ?>" class="oryx-btn oryx-btn--outline">
          <?php esc_html_e( 'See Case Studies', 'oryx-ai' ); ?>
        </a>
      </div>

      <!-- Trust row -->
      <div class="oryx-trust-row" aria-label="<?php esc_attr_e( 'Trust indicators', 'oryx-ai' ); ?>">
        <span class="oryx-trust-item">⚡ <?php esc_html_e( 'Avg. 7-day delivery', 'oryx-ai' ); ?></span>
        <span class="oryx-trust-item">✅ <?php esc_html_e( '98% satisfaction', 'oryx-ai' ); ?></span>
        <span class="oryx-trust-item">🔒 <?php esc_html_e( 'NDA available', 'oryx-ai' ); ?></span>
      </div>
    </div>

    <!-- Right: Circuit Illustration -->
    <div class="oryx-single-svc-hero__illustration" aria-hidden="true">
      <svg class="oryx-single-svc-hero__svg" viewBox="0 0 360 300" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Main board -->
        <rect x="40" y="40" width="280" height="220" rx="12" stroke="#7C3AED" stroke-width="1.5" fill="rgba(124,58,237,0.04)"/>
        <!-- Circuit traces -->
        <path d="M80 100 H140 V140 H200" stroke="#7C3AED" stroke-width="1" stroke-dasharray="4 3" opacity="0.6"/>
        <path d="M200 140 H260 V100 H300" stroke="#00F5FF" stroke-width="1" stroke-dasharray="4 3" opacity="0.6"/>
        <path d="M140 140 V200 H220 V180" stroke="#7C3AED" stroke-width="1" stroke-dasharray="4 3" opacity="0.5"/>
        <path d="M80 180 H120 V200 H180" stroke="#00F5FF" stroke-width="1" stroke-dasharray="4 3" opacity="0.5"/>
        <!-- Nodes -->
        <circle cx="80"  cy="100" r="7" fill="#7C3AED" opacity="0.9"/>
        <circle cx="200" cy="140" r="10" fill="rgba(124,58,237,0.2)" stroke="#7C3AED" stroke-width="1.5"/>
        <circle cx="200" cy="140" r="5" fill="#7C3AED"/>
        <circle cx="300" cy="100" r="7" fill="#00F5FF" opacity="0.8"/>
        <circle cx="80"  cy="180" r="7" fill="#00F5FF" opacity="0.7"/>
        <circle cx="220" cy="180" r="7" fill="#7C3AED" opacity="0.8"/>
        <!-- Central chip -->
        <rect x="155" y="118" width="90" height="44" rx="6" fill="rgba(124,58,237,0.15)" stroke="#7C3AED" stroke-width="1.5"/>
        <text x="200" y="143" text-anchor="middle" font-size="10" fill="#fff" font-family="monospace" opacity="0.9">AI CORE</text>
        <!-- Chip pins -->
        <line x1="155" y1="128" x2="145" y2="128" stroke="#7C3AED" stroke-width="1"/>
        <line x1="155" y1="138" x2="145" y2="138" stroke="#7C3AED" stroke-width="1"/>
        <line x1="155" y1="148" x2="145" y2="148" stroke="#7C3AED" stroke-width="1"/>
        <line x1="245" y1="128" x2="255" y2="128" stroke="#00F5FF" stroke-width="1"/>
        <line x1="245" y1="138" x2="255" y2="138" stroke="#00F5FF" stroke-width="1"/>
        <line x1="245" y1="148" x2="255" y2="148" stroke="#00F5FF" stroke-width="1"/>
        <!-- Glow dots -->
        <circle cx="140" cy="200" r="4" fill="#00F5FF" opacity="0.6"><animate attributeName="opacity" values="0.6;1;0.6" dur="2s" repeatCount="indefinite"/></circle>
        <circle cx="260" cy="200" r="4" fill="#7C3AED" opacity="0.6"><animate attributeName="opacity" values="0.6;1;0.6" dur="2.5s" repeatCount="indefinite"/></circle>
      </svg>
    </div>

  </div>
</section>
<!-- /wp:html -->
