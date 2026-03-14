<?php
/**
 * Title: Single Service Body
 * Slug: oryx-ai/single-service-body
 * Description: Service detail body — What's Included checklist + sticky summary card, 4-step timeline, 3 result metric cards.
 * Categories: oryx-ai
 * Keywords: service, included, timeline, results, metrics
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<div class="oryx-single-svc-body">

  <!-- Section A: What's Included -->
  <section class="oryx-section oryx-svc-included" aria-labelledby="svc-included-heading">
    <div class="oryx-container">
      <div class="oryx-svc-included__grid">

        <!-- Left: checklist -->
        <div class="oryx-svc-included__left">
          <h2 id="svc-included-heading"><?php esc_html_e( 'What\'s Included', 'oryx-ai' ); ?></h2>
          <p class="oryx-svc-included__intro"><?php esc_html_e( 'Every engagement includes full design, development, testing, deployment, and a handover session. Here\'s exactly what you get:', 'oryx-ai' ); ?></p>
          <ul class="oryx-checklist">
            <li class="oryx-checklist__item">
              <svg class="oryx-checklist__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="9"/><polyline points="5 10 8.5 13.5 15 7"/></svg>
              <div><strong><?php esc_html_e( 'Discovery & scoping session', 'oryx-ai' ); ?></strong><br><span><?php esc_html_e( 'A deep-dive call to map your requirements and define scope.', 'oryx-ai' ); ?></span></div>
            </li>
            <li class="oryx-checklist__item">
              <svg class="oryx-checklist__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="9"/><polyline points="5 10 8.5 13.5 15 7"/></svg>
              <div><strong><?php esc_html_e( 'Custom architecture design', 'oryx-ai' ); ?></strong><br><span><?php esc_html_e( 'Technical blueprint designed around your infrastructure.', 'oryx-ai' ); ?></span></div>
            </li>
            <li class="oryx-checklist__item">
              <svg class="oryx-checklist__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="9"/><polyline points="5 10 8.5 13.5 15 7"/></svg>
              <div><strong><?php esc_html_e( 'Full build & integration', 'oryx-ai' ); ?></strong><br><span><?php esc_html_e( 'Development, API connections, and QA testing.', 'oryx-ai' ); ?></span></div>
            </li>
            <li class="oryx-checklist__item">
              <svg class="oryx-checklist__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="9"/><polyline points="5 10 8.5 13.5 15 7"/></svg>
              <div><strong><?php esc_html_e( 'Arabic & English configuration', 'oryx-ai' ); ?></strong><br><span><?php esc_html_e( 'Full bilingual support tuned for your audience.', 'oryx-ai' ); ?></span></div>
            </li>
            <li class="oryx-checklist__item">
              <svg class="oryx-checklist__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="9"/><polyline points="5 10 8.5 13.5 15 7"/></svg>
              <div><strong><?php esc_html_e( 'Deployment & go-live support', 'oryx-ai' ); ?></strong><br><span><?php esc_html_e( 'We handle launch, monitoring, and first-week issue resolution.', 'oryx-ai' ); ?></span></div>
            </li>
            <li class="oryx-checklist__item">
              <svg class="oryx-checklist__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10" cy="10" r="9"/><polyline points="5 10 8.5 13.5 15 7"/></svg>
              <div><strong><?php esc_html_e( 'Documentation & handover', 'oryx-ai' ); ?></strong><br><span><?php esc_html_e( 'Full documentation and a recorded walkthrough for your team.', 'oryx-ai' ); ?></span></div>
            </li>
          </ul>
        </div>

        <!-- Right: Sticky summary card -->
        <div class="oryx-svc-included__right">
          <div class="oryx-svc-summary-card" id="svc-summary-card">
            <div class="oryx-svc-summary-card__icon" aria-hidden="true">
              <svg viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="8" width="32" height="24" rx="4"/><circle cx="14" cy="20" r="3"/><circle cx="26" cy="20" r="3"/><path d="M12 28h16"/><path d="M20 24v4"/></svg>
            </div>
            <h3 class="oryx-svc-summary-card__title"><!-- wp:post-title {"level":0,"isLink":false} /--></h3>
            <p class="oryx-svc-summary-card__price"><?php esc_html_e( 'Starting from', 'oryx-ai' ); ?> <strong>$499</strong></p>
            <ul class="oryx-svc-summary-card__bullets">
              <li>✅ <?php esc_html_e( 'Fast deployment', 'oryx-ai' ); ?></li>
              <li>✅ <?php esc_html_e( 'Bilingual support', 'oryx-ai' ); ?></li>
              <li>✅ <?php esc_html_e( 'Ongoing maintenance', 'oryx-ai' ); ?></li>
              <li>✅ <?php esc_html_e( 'Dedicated engineer', 'oryx-ai' ); ?></li>
            </ul>
            <a href="<?php echo esc_url( '/contact' ); ?>" class="oryx-btn oryx-btn--primary oryx-btn--full">
              <?php esc_html_e( 'Start This Project', 'oryx-ai' ); ?>
            </a>
            <a href="<?php echo esc_url( '#contact' ); ?>" class="oryx-svc-summary-card__chat">
              <?php esc_html_e( 'Have questions? Chat with us', 'oryx-ai' ); ?>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Section B: 4-Step Timeline -->
  <section class="oryx-section oryx-svc-timeline" style="background:var(--oryx-surface);" aria-labelledby="svc-how-heading">
    <div class="oryx-container">
      <h2 id="svc-how-heading" class="oryx-section__title"><?php esc_html_e( 'How It Works', 'oryx-ai' ); ?></h2>
      <p class="oryx-section__subtitle"><?php esc_html_e( 'Four clear steps from conversation to deployed AI', 'oryx-ai' ); ?></p>

      <div class="oryx-svc-timeline__steps">
        <div class="oryx-svc-timeline__connector" aria-hidden="true"></div>

        <div class="oryx-svc-timeline__step">
          <div class="oryx-svc-timeline__num" aria-hidden="true">1</div>
          <h3 class="oryx-svc-timeline__title"><?php esc_html_e( 'Discovery', 'oryx-ai' ); ?></h3>
          <p class="oryx-svc-timeline__desc"><?php esc_html_e( 'We learn your goals, data sources, and constraints in a focused 60-minute session.', 'oryx-ai' ); ?></p>
        </div>

        <div class="oryx-svc-timeline__step">
          <div class="oryx-svc-timeline__num" aria-hidden="true">2</div>
          <h3 class="oryx-svc-timeline__title"><?php esc_html_e( 'Design', 'oryx-ai' ); ?></h3>
          <p class="oryx-svc-timeline__desc"><?php esc_html_e( 'We architect the solution and share a technical blueprint for your approval.', 'oryx-ai' ); ?></p>
        </div>

        <div class="oryx-svc-timeline__step">
          <div class="oryx-svc-timeline__num" aria-hidden="true">3</div>
          <h3 class="oryx-svc-timeline__title"><?php esc_html_e( 'Build', 'oryx-ai' ); ?></h3>
          <p class="oryx-svc-timeline__desc"><?php esc_html_e( 'Development, integration, and testing — with daily updates so you\'re never in the dark.', 'oryx-ai' ); ?></p>
        </div>

        <div class="oryx-svc-timeline__step">
          <div class="oryx-svc-timeline__num" aria-hidden="true">4</div>
          <h3 class="oryx-svc-timeline__title"><?php esc_html_e( 'Deploy', 'oryx-ai' ); ?></h3>
          <p class="oryx-svc-timeline__desc"><?php esc_html_e( 'Go live, monitor performance, and scale — your AI system is now earning its keep.', 'oryx-ai' ); ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section C: Result Metric Cards -->
  <section class="oryx-section oryx-svc-results" aria-labelledby="svc-results-heading">
    <div class="oryx-container">
      <h2 id="svc-results-heading" class="oryx-section__title"><?php esc_html_e( 'Results You Can Expect', 'oryx-ai' ); ?></h2>
      <p class="oryx-section__subtitle"><?php esc_html_e( 'Real, measurable impact — not vague promises', 'oryx-ai' ); ?></p>

      <div class="oryx-results__grid">
        <div class="oryx-result-card">
          <span class="oryx-result-card__stat">40%</span>
          <h3 class="oryx-result-card__label"><?php esc_html_e( 'Reduction in support tickets', 'oryx-ai' ); ?></h3>
          <p class="oryx-result-card__desc"><?php esc_html_e( 'AI handles routine queries so your team focuses on high-value work.', 'oryx-ai' ); ?></p>
        </div>
        <div class="oryx-result-card">
          <span class="oryx-result-card__stat">3×</span>
          <h3 class="oryx-result-card__label"><?php esc_html_e( 'Faster customer response time', 'oryx-ai' ); ?></h3>
          <p class="oryx-result-card__desc"><?php esc_html_e( 'Instant responses at any hour — no wait queues, no missed messages.', 'oryx-ai' ); ?></p>
        </div>
        <div class="oryx-result-card">
          <span class="oryx-result-card__stat">30<small><?php esc_html_e( 'days', 'oryx-ai' ); ?></small></span>
          <h3 class="oryx-result-card__label"><?php esc_html_e( 'ROI achieved within', 'oryx-ai' ); ?></h3>
          <p class="oryx-result-card__desc"><?php esc_html_e( 'Most clients see positive return within the first month of deployment.', 'oryx-ai' ); ?></p>
        </div>
      </div>
    </div>
  </section>

</div>
<!-- /wp:html -->
