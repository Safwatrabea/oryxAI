<?php
/**
 * Title: Pricing FAQ
 * Slug: oryx-ai/pricing-faq
 * Description: Accordion FAQ specifically for pricing questions.
 * Categories: oryx-ai
 * Keywords: pricing, faq, accordion
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-faq" style="background:var(--oryx-surface);" aria-labelledby="pricing-faq-heading">
  <div class="oryx-container oryx-faq__inner">

    <h2 id="pricing-faq-heading" class="oryx-section__title"><?php esc_html_e( 'Pricing Questions', 'oryx-ai' ); ?></h2>
    <p class="oryx-section__subtitle"><?php esc_html_e( 'Common questions about our plans and billing', 'oryx-ai' ); ?></p>

    <div class="oryx-faq__list" role="list">

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'Can I switch plans later?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer"><p><?php esc_html_e( 'Yes. You can upgrade or adjust your plan at any time. Upgrades take effect immediately and we\'ll pro-rate the difference. Downgrades take effect at your next billing cycle.', 'oryx-ai' ); ?></p></div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'Is there a setup fee?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer"><p><?php esc_html_e( 'No setup fee on Starter and Pro plans. Enterprise plans may include a one-time onboarding fee depending on project scope — this will always be discussed and agreed upfront before any work begins.', 'oryx-ai' ); ?></p></div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'What payment methods do you accept?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer"><p><?php esc_html_e( 'We accept bank transfer (IBAN), credit/debit card, and corporate invoicing. All transactions are processed in USD or SAR. VAT receipts are provided for Saudi entities.', 'oryx-ai' ); ?></p></div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'Do you offer a free trial?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer"><p><?php esc_html_e( 'We offer a free 30-minute strategy call where we map your use case and propose the right solution. We don\'t offer free product trials as every build is custom — but you won\'t pay until you see and approve the technical blueprint.', 'oryx-ai' ); ?></p></div>
      </div>

      <div class="oryx-faq__item" role="listitem">
        <button class="oryx-faq__question" aria-expanded="false">
          <span><?php esc_html_e( 'What\'s included in onboarding?', 'oryx-ai' ); ?></span>
          <svg class="oryx-faq__icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="10" y1="3" x2="10" y2="17" class="oryx-faq__icon-v"/><line x1="3" y1="10" x2="17" y2="10"/></svg>
        </button>
        <div class="oryx-faq__answer"><p><?php esc_html_e( 'All plans include a 14-day onboarding period covering: live system handover, team training session, documentation, and a direct support channel with your assigned engineer. Pro and Enterprise plans extend this to 30 days.', 'oryx-ai' ); ?></p></div>
      </div>

    </div>

    <!-- Bottom CTA Strip -->
    <div class="oryx-faq__cta">
      <p><?php esc_html_e( 'Not sure which plan?', 'oryx-ai' ); ?></p>
      <a href="<?php echo esc_url( '/contact' ); ?>" class="oryx-btn oryx-btn--primary">
        <?php esc_html_e( 'Book a free consultation', 'oryx-ai' ); ?>
      </a>
    </div>

  </div>
</section>
<!-- /wp:html -->
