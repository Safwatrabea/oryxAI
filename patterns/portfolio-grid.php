<?php
/**
 * Title: Portfolio Grid
 * Slug: oryx-ai/portfolio-grid
 * Description: Filterable portfolio grid displaying case studies.
 * Categories: oryx-ai
 * Keywords: portfolio, grid, cases, work
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-portfolio-section" id="portfolio-grid">
  <div class="oryx-container">

    <!-- Filter Bar -->
    <div class="oryx-portfolio-filter" role="group" aria-label="<?php esc_attr_e( 'Filter portfolio by category', 'oryx-ai' ); ?>">
      <button class="oryx-portfolio-filter__btn oryx-portfolio-filter__btn--active" data-filter="all"><?php esc_html_e( 'All', 'oryx-ai' ); ?></button>
      <button class="oryx-portfolio-filter__btn" data-filter="agents"><?php esc_html_e( 'Agents', 'oryx-ai' ); ?></button>
      <button class="oryx-portfolio-filter__btn" data-filter="chatbots"><?php esc_html_e( 'Chatbots', 'oryx-ai' ); ?></button>
      <button class="oryx-portfolio-filter__btn" data-filter="workflows"><?php esc_html_e( 'Workflows', 'oryx-ai' ); ?></button>
      <button class="oryx-portfolio-filter__btn" data-filter="voice"><?php esc_html_e( 'Voice AI', 'oryx-ai' ); ?></button>
    </div>

    <!-- Portfolio Grid -->
    <div class="oryx-portfolio__grid" id="portfolio-items">

      <!-- Case 1 -->
      <div class="oryx-portfolio-card" data-category="agents">
        <div class="oryx-portfolio-card__bg" style="background:linear-gradient(135deg,#1a1035,#12121A)"></div>
        <div class="oryx-portfolio-card__overlay">
          <span class="oryx-portfolio-card__tag"><?php esc_html_e( 'AI Agents', 'oryx-ai' ); ?></span>
          <h3 class="oryx-portfolio-card__name"><?php esc_html_e( 'E-commerce AI Support Agent', 'oryx-ai' ); ?></h3>
          <div class="oryx-portfolio-card__stat">↑ <?php esc_html_e( '85% faster response time', 'oryx-ai' ); ?></div>
          <a href="#" class="oryx-portfolio-card__link"><?php esc_html_e( 'View Case', 'oryx-ai' ); ?> →</a>
        </div>
      </div>

      <!-- Case 2 -->
      <div class="oryx-portfolio-card" data-category="chatbots">
        <div class="oryx-portfolio-card__bg" style="background:linear-gradient(135deg,#0d2137,#12121A)"></div>
        <div class="oryx-portfolio-card__overlay">
          <span class="oryx-portfolio-card__tag"><?php esc_html_e( 'Chatbot', 'oryx-ai' ); ?></span>
          <h3 class="oryx-portfolio-card__name"><?php esc_html_e( 'Banking Virtual Assistant', 'oryx-ai' ); ?></h3>
          <div class="oryx-portfolio-card__stat">↑ <?php esc_html_e( '60% lead conversion', 'oryx-ai' ); ?></div>
          <a href="#" class="oryx-portfolio-card__link"><?php esc_html_e( 'View Case', 'oryx-ai' ); ?> →</a>
        </div>
      </div>

      <!-- Case 3 -->
      <div class="oryx-portfolio-card" data-category="workflows">
        <div class="oryx-portfolio-card__bg" style="background:linear-gradient(135deg,#1a0d2e,#12121A)"></div>
        <div class="oryx-portfolio-card__overlay">
          <span class="oryx-portfolio-card__tag"><?php esc_html_e( 'Workflow', 'oryx-ai' ); ?></span>
          <h3 class="oryx-portfolio-card__name"><?php esc_html_e( 'HR Onboarding Automation', 'oryx-ai' ); ?></h3>
          <div class="oryx-portfolio-card__stat">↓ <?php esc_html_e( '200 hrs/month saved', 'oryx-ai' ); ?></div>
          <a href="#" class="oryx-portfolio-card__link"><?php esc_html_e( 'View Case', 'oryx-ai' ); ?> →</a>
        </div>
      </div>

      <!-- Case 4 -->
      <div class="oryx-portfolio-card" data-category="voice">
        <div class="oryx-portfolio-card__bg" style="background:linear-gradient(135deg,#0d2e2e,#12121A)"></div>
        <div class="oryx-portfolio-card__overlay">
          <span class="oryx-portfolio-card__tag"><?php esc_html_e( 'Voice AI', 'oryx-ai' ); ?></span>
          <h3 class="oryx-portfolio-card__name"><?php esc_html_e( 'Call Center Voice Bot', 'oryx-ai' ); ?></h3>
          <div class="oryx-portfolio-card__stat">↑ <?php esc_html_e( '90% call resolution', 'oryx-ai' ); ?></div>
          <a href="#" class="oryx-portfolio-card__link"><?php esc_html_e( 'View Case', 'oryx-ai' ); ?> →</a>
        </div>
      </div>

      <!-- Case 5 -->
      <div class="oryx-portfolio-card" data-category="agents">
        <div class="oryx-portfolio-card__bg" style="background:linear-gradient(135deg,#2e1a0d,#12121A)"></div>
        <div class="oryx-portfolio-card__overlay">
          <span class="oryx-portfolio-card__tag"><?php esc_html_e( 'AI Agents', 'oryx-ai' ); ?></span>
          <h3 class="oryx-portfolio-card__name"><?php esc_html_e( 'Real Estate Lead Qualifier', 'oryx-ai' ); ?></h3>
          <div class="oryx-portfolio-card__stat">↑ <?php esc_html_e( '45% qualified leads', 'oryx-ai' ); ?></div>
          <a href="#" class="oryx-portfolio-card__link"><?php esc_html_e( 'View Case', 'oryx-ai' ); ?> →</a>
        </div>
      </div>

      <!-- Case 6 -->
      <div class="oryx-portfolio-card" data-category="chatbots">
        <div class="oryx-portfolio-card__bg" style="background:linear-gradient(135deg,#0d1a2e,#12121A)"></div>
        <div class="oryx-portfolio-card__overlay">
          <span class="oryx-portfolio-card__tag"><?php esc_html_e( 'Chatbot', 'oryx-ai' ); ?></span>
          <h3 class="oryx-portfolio-card__name"><?php esc_html_e( 'Healthcare Triage Bot', 'oryx-ai' ); ?></h3>
          <div class="oryx-portfolio-card__stat">↓ <?php esc_html_e( '70% wait times', 'oryx-ai' ); ?></div>
          <a href="#" class="oryx-portfolio-card__link"><?php esc_html_e( 'View Case', 'oryx-ai' ); ?> →</a>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- /wp:html -->
