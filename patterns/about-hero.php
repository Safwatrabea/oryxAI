<?php
/**
 * Title: About Hero
 * Slug: oryx-ai/about-hero
 * Description: Full-width hero for the About Us page with team SVG illustration and animated orbit.
 * Categories: oryx-ai
 * Keywords: about, hero, team, oryx
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-about-hero" aria-labelledby="about-hero-heading">
  <div class="oryx-about-hero__bg-glow"></div>
  <div class="oryx-container oryx-about-hero__inner">

    <!-- Left: Text -->
    <div class="oryx-about-hero__text">
      <span class="oryx-label"><?php esc_html_e( 'Who We Are', 'oryx-ai' ); ?></span>
      <h1 id="about-hero-heading" class="oryx-about-hero__heading">
        <?php esc_html_e( 'The team behind your AI transformation', 'oryx-ai' ); ?>
      </h1>
      <p class="oryx-about-hero__sub">
        <?php esc_html_e( 'We are a collective of AI engineers, automation architects, and product thinkers based in Riyadh. We don\'t just build software — we reshape how businesses operate in the age of artificial intelligence.', 'oryx-ai' ); ?>
      </p>
      <div class="oryx-about-hero__ctas">
        <a href="#about-team" class="oryx-btn oryx-btn--primary">
          <?php esc_html_e( 'Meet The Team', 'oryx-ai' ); ?>
        </a>
      </div>
    </div>

    <!-- Right: SVG Illustration -->
    <div class="oryx-about-hero__illustration" aria-hidden="true">
      <div class="oryx-about-hero__orbit-ring"></div>
      <svg class="oryx-about-hero__svg" viewBox="0 0 420 360" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Central hub -->
        <circle cx="210" cy="180" r="36" fill="rgba(124,58,237,0.18)" stroke="#7C3AED" stroke-width="2"/>
        <circle cx="210" cy="180" r="20" fill="#7C3AED" opacity="0.7"/>
        <text x="210" y="185" text-anchor="middle" font-size="14" fill="#fff" font-family="Inter,sans-serif">AI</text>
        <!-- Satellite nodes -->
        <circle cx="90"  cy="90"  r="22" fill="rgba(0,245,255,0.12)" stroke="#00F5FF" stroke-width="1.5"/>
        <circle cx="90"  cy="90"  r="10" fill="#00F5FF" opacity="0.6"/>
        <circle cx="330" cy="90"  r="22" fill="rgba(124,58,237,0.12)" stroke="#7C3AED" stroke-width="1.5"/>
        <circle cx="330" cy="90"  r="10" fill="#7C3AED" opacity="0.6"/>
        <circle cx="60"  cy="260" r="22" fill="rgba(0,245,255,0.12)" stroke="#00F5FF" stroke-width="1.5"/>
        <circle cx="60"  cy="260" r="10" fill="#00F5FF" opacity="0.6"/>
        <circle cx="360" cy="260" r="22" fill="rgba(124,58,237,0.12)" stroke="#7C3AED" stroke-width="1.5"/>
        <circle cx="360" cy="260" r="10" fill="#7C3AED" opacity="0.6"/>
        <circle cx="210" cy="310" r="18" fill="rgba(0,245,255,0.12)" stroke="#00F5FF" stroke-width="1.5"/>
        <circle cx="210" cy="310" r="8"  fill="#00F5FF" opacity="0.6"/>
        <!-- Connecting lines -->
        <line x1="210" y1="180" x2="90"  y2="90"  stroke="#7C3AED" stroke-width="1" stroke-dasharray="6 4" opacity="0.5"/>
        <line x1="210" y1="180" x2="330" y2="90"  stroke="#7C3AED" stroke-width="1" stroke-dasharray="6 4" opacity="0.5"/>
        <line x1="210" y1="180" x2="60"  y2="260" stroke="#00F5FF" stroke-width="1" stroke-dasharray="6 4" opacity="0.5"/>
        <line x1="210" y1="180" x2="360" y2="260" stroke="#00F5FF" stroke-width="1" stroke-dasharray="6 4" opacity="0.5"/>
        <line x1="210" y1="180" x2="210" y2="310" stroke="#7C3AED" stroke-width="1" stroke-dasharray="6 4" opacity="0.5"/>
        <!-- Sub-node labels -->
        <text x="90"  y="94"  text-anchor="middle" font-size="8" fill="#00F5FF" font-family="Inter,sans-serif">Dev</text>
        <text x="330" y="94"  text-anchor="middle" font-size="8" fill="#9333EA" font-family="Inter,sans-serif">ML</text>
        <text x="60"  y="264" text-anchor="middle" font-size="8" fill="#00F5FF" font-family="Inter,sans-serif">UX</text>
        <text x="360" y="264" text-anchor="middle" font-size="8" fill="#9333EA" font-family="Inter,sans-serif">Ops</text>
        <text x="210" y="314" text-anchor="middle" font-size="8" fill="#00F5FF" font-family="Inter,sans-serif">You</text>
        <!-- Outer ring dots -->
        <circle cx="210" cy="44"  r="4" fill="#7C3AED" opacity="0.4"/>
        <circle cx="376" cy="180" r="4" fill="#00F5FF" opacity="0.4"/>
        <circle cx="44"  cy="180" r="4" fill="#00F5FF" opacity="0.4"/>
      </svg>
    </div>

  </div>
</section>
<!-- /wp:html -->
