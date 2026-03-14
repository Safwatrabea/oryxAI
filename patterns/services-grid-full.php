<?php
/**
 * Title: Services Full Grid
 * Slug: oryx-ai/services-grid-full
 * Description: Full filterable services grid — JS filter bar, large cards with features and delivery badge.
 * Categories: oryx-ai
 * Keywords: services, grid, filter, cards
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-services-full" id="services-grid">
  <div class="oryx-container">

    <!-- Filter Bar -->
    <div class="oryx-services-filter" role="group" aria-label="<?php esc_attr_e( 'Filter services by category', 'oryx-ai' ); ?>">
      <button class="oryx-services-filter__btn oryx-services-filter__btn--active" data-filter="all"><?php esc_html_e( 'All', 'oryx-ai' ); ?></button>
      <button class="oryx-services-filter__btn" data-filter="agents"><?php esc_html_e( 'Agents', 'oryx-ai' ); ?></button>
      <button class="oryx-services-filter__btn" data-filter="chatbots"><?php esc_html_e( 'Chatbots', 'oryx-ai' ); ?></button>
      <button class="oryx-services-filter__btn" data-filter="workflows"><?php esc_html_e( 'Workflows', 'oryx-ai' ); ?></button>
      <button class="oryx-services-filter__btn" data-filter="gpt"><?php esc_html_e( 'Custom GPT', 'oryx-ai' ); ?></button>
      <button class="oryx-services-filter__btn" data-filter="voice"><?php esc_html_e( 'Voice AI', 'oryx-ai' ); ?></button>
    </div>

    <!-- Services Grid -->
    <div class="oryx-services-full__grid" id="services-full-grid">

      <!-- Card: AI Agents -->
      <div class="oryx-service-full-card" data-category="agents">
        <div class="oryx-service-full-card__header">
          <div class="oryx-service-full-card__icon" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="6" width="24" height="16" rx="3"/><circle cx="11" cy="14" r="2"/><circle cx="21" cy="14" r="2"/><path d="M10 25h12"/><path d="M16 22v3"/></svg>
          </div>
          <span class="oryx-service-full-card__tag"><?php esc_html_e( 'AI Agents', 'oryx-ai' ); ?></span>
        </div>
        <h3 class="oryx-service-full-card__title"><?php esc_html_e( 'AI Agents & Automation', 'oryx-ai' ); ?></h3>
        <p class="oryx-service-full-card__desc"><?php esc_html_e( 'Autonomous intelligent agents that handle tasks end-to-end — customer support, lead qualification, data extraction, and more — around the clock without human intervention.', 'oryx-ai' ); ?></p>
        <ul class="oryx-service-full-card__features">
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Multi-step reasoning agents', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Tool-use & API integration', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Arabic & English language support', 'oryx-ai' ); ?></li>
        </ul>
        <div class="oryx-service-full-card__footer">
          <a href="<?php echo esc_url( '/services/ai-agents' ); ?>" class="oryx-service-full-card__link"><?php esc_html_e( 'Learn More', 'oryx-ai' ); ?> →</a>
          <span class="oryx-service-full-card__badge">⚡ <?php esc_html_e( 'Live in 7 days', 'oryx-ai' ); ?></span>
        </div>
      </div>

      <!-- Card: AI Chatbots -->
      <div class="oryx-service-full-card" data-category="chatbots">
        <div class="oryx-service-full-card__header">
          <div class="oryx-service-full-card__icon" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M28 20a2 2 0 0 1-2 2H9l-5 5V6a2 2 0 0 1 2-2h20a2 2 0 0 1 2 2z"/><circle cx="11" cy="13" r="1.5"/><circle cx="21" cy="13" r="1.5"/><path d="M11 18s1.5 2.5 5 2.5 5-2.5 5-2.5"/></svg>
          </div>
          <span class="oryx-service-full-card__tag"><?php esc_html_e( 'Chatbots', 'oryx-ai' ); ?></span>
        </div>
        <h3 class="oryx-service-full-card__title"><?php esc_html_e( 'AI Chatbots', 'oryx-ai' ); ?></h3>
        <p class="oryx-service-full-card__desc"><?php esc_html_e( 'Conversational AI bots for web, WhatsApp, and mobile — trained on your data, tuned to your brand, available 24/7 in Arabic and English.', 'oryx-ai' ); ?></p>
        <ul class="oryx-service-full-card__features">
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'WhatsApp & web integration', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Trained on your knowledge base', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Lead capture & CRM push', 'oryx-ai' ); ?></li>
        </ul>
        <div class="oryx-service-full-card__footer">
          <a href="<?php echo esc_url( '/services/ai-chatbots' ); ?>" class="oryx-service-full-card__link"><?php esc_html_e( 'Learn More', 'oryx-ai' ); ?> →</a>
          <span class="oryx-service-full-card__badge">⚡ <?php esc_html_e( 'Live in 5 days', 'oryx-ai' ); ?></span>
        </div>
      </div>

      <!-- Card: n8n Workflows -->
      <div class="oryx-service-full-card" data-category="workflows">
        <div class="oryx-service-full-card__header">
          <div class="oryx-service-full-card__icon" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="7" cy="8" r="4"/><circle cx="25" cy="8" r="4"/><circle cx="16" cy="24" r="4"/><line x1="11" y1="9" x2="21" y2="9"/><line x1="9.5" y1="11" x2="14" y2="21"/><line x1="22.5" y1="11" x2="18" y2="21"/></svg>
          </div>
          <span class="oryx-service-full-card__tag"><?php esc_html_e( 'Workflows', 'oryx-ai' ); ?></span>
        </div>
        <h3 class="oryx-service-full-card__title"><?php esc_html_e( 'AI Workflow Automation (n8n / Make)', 'oryx-ai' ); ?></h3>
        <p class="oryx-service-full-card__desc"><?php esc_html_e( 'Connect your entire tool stack and eliminate manual work. We design, build, and maintain automation pipelines using n8n and Make that run silently in the background.', 'oryx-ai' ); ?></p>
        <ul class="oryx-service-full-card__features">
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( '500+ app integrations', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Error handling & alerting', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Ongoing maintenance included', 'oryx-ai' ); ?></li>
        </ul>
        <div class="oryx-service-full-card__footer">
          <a href="<?php echo esc_url( '/services/ai-workflow' ); ?>" class="oryx-service-full-card__link"><?php esc_html_e( 'Learn More', 'oryx-ai' ); ?> →</a>
          <span class="oryx-service-full-card__badge">⚡ <?php esc_html_e( 'Live in 3 days', 'oryx-ai' ); ?></span>
        </div>
      </div>

      <!-- Card: Custom GPT -->
      <div class="oryx-service-full-card" data-category="gpt">
        <div class="oryx-service-full-card__header">
          <div class="oryx-service-full-card__icon" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 4a9 9 0 0 1 9 9c0 3.2-2 5.8-4 7.5v2.5H11v-2.5C9 18.8 7 16.2 7 13a9 9 0 0 1 9-9z"/><line x1="11" y1="25" x2="21" y2="25"/><line x1="12" y1="28" x2="20" y2="28"/></svg>
          </div>
          <span class="oryx-service-full-card__tag"><?php esc_html_e( 'Custom GPT', 'oryx-ai' ); ?></span>
        </div>
        <h3 class="oryx-service-full-card__title"><?php esc_html_e( 'Custom GPT & LLM Solutions', 'oryx-ai' ); ?></h3>
        <p class="oryx-service-full-card__desc"><?php esc_html_e( 'Fine-tuned language models built on GPT-4, Claude, or open-source LLMs — trained on your domain data and deployed with your branding and security requirements.', 'oryx-ai' ); ?></p>
        <ul class="oryx-service-full-card__features">
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Domain-specific fine-tuning', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Private deployment options', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Arabic dialect support', 'oryx-ai' ); ?></li>
        </ul>
        <div class="oryx-service-full-card__footer">
          <a href="<?php echo esc_url( '/services/custom-gpt' ); ?>" class="oryx-service-full-card__link"><?php esc_html_e( 'Learn More', 'oryx-ai' ); ?> →</a>
          <span class="oryx-service-full-card__badge">⚡ <?php esc_html_e( 'Live in 14 days', 'oryx-ai' ); ?></span>
        </div>
      </div>

      <!-- Card: Voice AI -->
      <div class="oryx-service-full-card" data-category="voice">
        <div class="oryx-service-full-card__header">
          <div class="oryx-service-full-card__icon" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 3v26M11 7v18M6 11v10M21 7v18M26 11v10"/></svg>
          </div>
          <span class="oryx-service-full-card__tag"><?php esc_html_e( 'Voice AI', 'oryx-ai' ); ?></span>
        </div>
        <h3 class="oryx-service-full-card__title"><?php esc_html_e( 'Voice AI & Speech Systems', 'oryx-ai' ); ?></h3>
        <p class="oryx-service-full-card__desc"><?php esc_html_e( 'Arabic-fluent voice assistants and speech-to-text systems for call centres, IVR replacement, and voice-first interfaces. Trained for Saudi and Gulf dialects.', 'oryx-ai' ); ?></p>
        <ul class="oryx-service-full-card__features">
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Gulf Arabic dialect support', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'Real-time transcription', 'oryx-ai' ); ?></li>
          <li><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg><?php esc_html_e( 'IVR & telephony integration', 'oryx-ai' ); ?></li>
        </ul>
        <div class="oryx-service-full-card__footer">
          <a href="<?php echo esc_url( '/services/voice-ai' ); ?>" class="oryx-service-full-card__link"><?php esc_html_e( 'Learn More', 'oryx-ai' ); ?> →</a>
          <span class="oryx-service-full-card__badge">⚡ <?php esc_html_e( 'Live in 10 days', 'oryx-ai' ); ?></span>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- /wp:html -->
