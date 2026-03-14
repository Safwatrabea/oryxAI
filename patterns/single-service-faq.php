<?php
/**
 * Title: Single Service FAQ
 * Slug: oryx-ai/single-service-faq
 * Description: Accordion FAQ for service detail pages — 5 questions with smooth JS height animation.
 * Categories: oryx-ai
 * Keywords: faq, accordion, service, questions
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-faq" style="background:var(--oryx-surface);" aria-labelledby="svc-faq-heading">
  <div class="oryx-container oryx-faq__inner">

    <h2 id="svc-faq-heading" class="oryx-section__title"><?php esc_html_e( 'Frequently Asked Questions', 'oryx-ai' ); ?></h2>
    <p class="oryx-section__subtitle"><?php esc_html_e( 'Everything you need to know before getting started', 'oryx-ai' ); ?></p>

    <div class="oryx-faq__list" role="list">

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'How long does it take to deploy?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer">
          <p><?php esc_html_e( 'Most services are live within 3–14 days depending on complexity. AI chatbots can be ready in as little as 5 business days. We\'ll give you a precise timeline after the discovery call.', 'oryx-ai' ); ?></p>
        </div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'Do I need technical knowledge to use this?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer">
          <p><?php esc_html_e( 'No. We handle all the technical complexity. You get a working system with a simple dashboard or interface. We also provide training for your team so you can manage and monitor it confidently.', 'oryx-ai' ); ?></p>
        </div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'Can it be customised for my industry?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer">
          <p><?php esc_html_e( 'Absolutely. Every solution is built from scratch for your specific use case — we don\'t use generic templates. We\'ve built for real estate, banking, healthcare, logistics, and e-commerce across the GCC.', 'oryx-ai' ); ?></p>
        </div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'What languages does it support?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer">
          <p><?php esc_html_e( 'All solutions support Arabic (including Gulf dialects) and English by default. Enterprise plans can support up to 5+ additional languages including French, Urdu, and Hindi.', 'oryx-ai' ); ?></p>
        </div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'What happens after launch?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer">
          <p><?php esc_html_e( 'We provide 14 days of post-launch support on all plans. Pro and Enterprise plans include ongoing maintenance, monthly performance reviews, and priority access to our engineering team.', 'oryx-ai' ); ?></p>
        </div>
      </div>

    </div>

    <!-- Bottom CTA -->
    <div class="oryx-faq__cta">
      <p><?php esc_html_e( 'Still have questions?', 'oryx-ai' ); ?></p>
      <a href="<?php echo esc_url( '/contact' ); ?>" class="oryx-btn oryx-btn--primary">
        <?php esc_html_e( 'Talk to us', 'oryx-ai' ); ?>
      </a>
    </div>

  </div>
</section>
<!-- /wp:html -->
