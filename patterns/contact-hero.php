<?php
/**
 * Title: Contact Hero
 * Slug: oryx-ai/contact-hero
 * Description: Split-layout contact hero with SVG envelope/AI illustration and trust icons.
 * Categories: oryx-ai
 * Keywords: contact, hero, get in touch
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-contact-hero" aria-labelledby="contact-hero-heading">
  <div class="oryx-contact-hero__glow" aria-hidden="true"></div>
  <div class="oryx-container oryx-contact-hero__inner">

    <!-- Left: Text -->
    <div class="oryx-contact-hero__text">
      <span class="oryx-label"><?php esc_html_e( 'Get In Touch', 'oryx-ai' ); ?></span>
      <h1 id="contact-hero-heading" class="oryx-contact-hero__heading">
        <?php esc_html_e( 'Let\'s build your AI system together', 'oryx-ai' ); ?>
      </h1>
      <p class="oryx-contact-hero__sub">
        <?php esc_html_e( 'Tell us about your project and we\'ll get back to you within 24 hours with a personalised plan. No sales pitch — just an honest conversation about what AI can do for your business.', 'oryx-ai' ); ?>
      </p>
      <div class="oryx-contact-hero__trust">
        <div class="oryx-trust-icon-item">
          <span class="oryx-trust-icon-item__emoji" aria-hidden="true">🕐</span>
          <span><?php esc_html_e( 'Reply within 24 hours', 'oryx-ai' ); ?></span>
        </div>
        <div class="oryx-trust-icon-item">
          <span class="oryx-trust-icon-item__emoji" aria-hidden="true">🌍</span>
          <span><?php esc_html_e( 'Arabic & English support', 'oryx-ai' ); ?></span>
        </div>
        <div class="oryx-trust-icon-item">
          <span class="oryx-trust-icon-item__emoji" aria-hidden="true">🔒</span>
          <span><?php esc_html_e( 'NDA available on request', 'oryx-ai' ); ?></span>
        </div>
      </div>
    </div>

    <!-- Right: SVG Illustration -->
    <div class="oryx-contact-hero__illustration" aria-hidden="true">
      <svg class="oryx-contact-hero__svg" viewBox="0 0 380 300" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Envelope body -->
        <rect x="40" y="80" width="300" height="160" rx="16" fill="rgba(12,12,26,0.8)" stroke="#7C3AED" stroke-width="1.5"/>
        <!-- Envelope flap -->
        <polyline points="40,80 190,180 340,80" stroke="#7C3AED" stroke-width="1.5" fill="none"/>
        <!-- Circuit nodes inside -->
        <circle cx="120" cy="210" r="6" fill="#00F5FF" opacity="0.7"/>
        <circle cx="190" cy="220" r="8" fill="rgba(124,58,237,0.4)" stroke="#7C3AED" stroke-width="1.5"/>
        <circle cx="260" cy="210" r="6" fill="#00F5FF" opacity="0.7"/>
        <line x1="126" y1="210" x2="182" y2="220" stroke="#7C3AED" stroke-width="1" stroke-dasharray="4 3"/>
        <line x1="198" y1="220" x2="254" y2="210" stroke="#00F5FF" stroke-width="1" stroke-dasharray="4 3"/>
        <!-- Floating AI chip above envelope -->
        <rect x="155" y="30" width="70" height="36" rx="6" fill="rgba(124,58,237,0.2)" stroke="#7C3AED" stroke-width="1.5"/>
        <text x="190" y="52" text-anchor="middle" font-size="11" fill="#fff" font-family="monospace">AI</text>
        <line x1="190" y1="66" x2="190" y2="80" stroke="#7C3AED" stroke-width="1" stroke-dasharray="3 2"/>
        <!-- Glow dots -->
        <circle cx="50"  cy="70"  r="4" fill="#00F5FF" opacity="0.5"><animate attributeName="opacity" values="0.5;1;0.5" dur="2s" repeatCount="indefinite"/></circle>
        <circle cx="330" cy="70"  r="4" fill="#7C3AED" opacity="0.5"><animate attributeName="opacity" values="0.5;1;0.5" dur="2.5s" repeatCount="indefinite"/></circle>
        <circle cx="50"  cy="250" r="4" fill="#7C3AED" opacity="0.4"><animate attributeName="opacity" values="0.4;0.9;0.4" dur="3s" repeatCount="indefinite"/></circle>
        <circle cx="330" cy="250" r="4" fill="#00F5FF" opacity="0.4"><animate attributeName="opacity" values="0.4;0.9;0.4" dur="1.8s" repeatCount="indefinite"/></circle>
      </svg>
    </div>

  </div>
</section>
<!-- /wp:html -->
