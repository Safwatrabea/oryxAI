<?php
/**
 * Title: About Content
 * Slug: oryx-ai/about-content
 * Description: About page content — Our Story with stat cards, and Our Values with icon cards.
 * Categories: oryx-ai
 * Keywords: about, story, values, stats
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-about-story" id="about-story">
  <div class="oryx-container">

    <!-- Section A: Our Story -->
    <div class="oryx-about-story__grid">
      <div class="oryx-about-story__text">
        <span class="oryx-label"><?php esc_html_e( 'Our Story', 'oryx-ai' ); ?></span>
        <h2 class="oryx-about-story__heading">
          <?php esc_html_e( 'Built by engineers who got tired of manual work', 'oryx-ai' ); ?>
        </h2>
        <p class="oryx-about-story__para">
          <?php esc_html_e( 'Oryx.AI started in 2022 when three engineers — frustrated by the hours lost to repetitive tasks — decided to build the automation infrastructure they always wished existed. What started as internal tooling quickly became a full-service AI agency.', 'oryx-ai' ); ?>
        </p>
        <p class="oryx-about-story__para">
          <?php esc_html_e( 'Today we serve clients across Saudi Arabia, the UAE, and beyond — from early-stage startups to enterprise organisations. Our solutions span AI agents, custom language models, voice interfaces, and end-to-end workflow automation.', 'oryx-ai' ); ?>
        </p>
        <p class="oryx-about-story__para">
          <?php esc_html_e( 'We believe AI should be accessible, practical, and fast to deploy. Every solution we build is designed to go live in days — not months — and to deliver measurable results from week one.', 'oryx-ai' ); ?>
        </p>
      </div>

      <div class="oryx-about-story__stats">
        <div class="oryx-stat-card">
          <span class="oryx-stat-card__number" data-count="120" data-suffix="+">120+</span>
          <span class="oryx-stat-card__label"><?php esc_html_e( 'Projects Delivered', 'oryx-ai' ); ?></span>
        </div>
        <div class="oryx-stat-card">
          <span class="oryx-stat-card__number" data-count="98" data-suffix="%">98%</span>
          <span class="oryx-stat-card__label"><?php esc_html_e( 'Client Satisfaction', 'oryx-ai' ); ?></span>
        </div>
        <div class="oryx-stat-card">
          <span class="oryx-stat-card__number" data-suffix=" days">7</span>
          <span class="oryx-stat-card__label"><?php esc_html_e( 'Avg. Deploy Time', 'oryx-ai' ); ?></span>
        </div>
        <div class="oryx-stat-card">
          <span class="oryx-stat-card__number" data-count="15" data-suffix="+">15+</span>
          <span class="oryx-stat-card__label"><?php esc_html_e( 'Expert Engineers', 'oryx-ai' ); ?></span>
        </div>
      </div>
    </div>

    <!-- Section B: Our Values -->
    <div class="oryx-about-values" id="about-values">
      <h2 class="oryx-section__title"><?php esc_html_e( 'What Drives Us', 'oryx-ai' ); ?></h2>
      <p class="oryx-section__subtitle"><?php esc_html_e( 'Three principles guide every project we take on', 'oryx-ai' ); ?></p>

      <div class="oryx-values__grid">

        <div class="oryx-value-card">
          <div class="oryx-value-card__icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <circle cx="16" cy="16" r="13"/>
              <path d="M10 16l4 4 8-8"/>
            </svg>
          </div>
          <h3 class="oryx-value-card__title"><?php esc_html_e( 'Precision', 'oryx-ai' ); ?></h3>
          <p class="oryx-value-card__text"><?php esc_html_e( 'We build exactly what\'s needed, nothing more. Bloated software slows teams down — we strip every solution to its essential intelligence.', 'oryx-ai' ); ?></p>
        </div>

        <div class="oryx-value-card">
          <div class="oryx-value-card__icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <polygon points="16,3 20,13 31,13 22,19 25,30 16,24 7,30 10,19 1,13 12,13"/>
            </svg>
          </div>
          <h3 class="oryx-value-card__title"><?php esc_html_e( 'Speed', 'oryx-ai' ); ?></h3>
          <p class="oryx-value-card__text"><?php esc_html_e( 'From brief to live in days, not months. We use battle-tested stacks and clear processes so your AI system is generating value faster than you expected.', 'oryx-ai' ); ?></p>
        </div>

        <div class="oryx-value-card">
          <div class="oryx-value-card__icon">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path d="M5 17c0-6.627 4.925-12 11-12s11 5.373 11 12c0 3.5-1.5 6.5-4 8.5L16 30l-7-4.5C6.5 23.5 5 20.5 5 17z"/>
              <circle cx="16" cy="17" r="4"/>
            </svg>
          </div>
          <h3 class="oryx-value-card__title"><?php esc_html_e( 'Partnership', 'oryx-ai' ); ?></h3>
          <p class="oryx-value-card__text"><?php esc_html_e( 'We\'re your AI team, not just a vendor. We embed into your goals, speak your language, and measure our success by your results — not just delivery milestones.', 'oryx-ai' ); ?></p>
        </div>

      </div>
    </div>

  </div>
</section>
<!-- /wp:html -->
