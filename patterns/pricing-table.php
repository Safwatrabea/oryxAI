<?php
/**
 * Title: Pricing Table
 * Slug: oryx-ai/pricing-table
 * Description: 3-column pricing grid (Starter/Pro/Enterprise) with monthly/annual price swap, feature comparison table.
 * Categories: oryx-ai
 * Keywords: pricing, plans, table, comparison
 * Viewport Width: 1280
 */

$check = '<svg class="oryx-pt-check" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="2 8 6 12 14 4"/></svg>';
$cross  = '<svg class="oryx-pt-cross" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="4" y1="4" x2="12" y2="12"/><line x1="12" y1="4" x2="4" y2="12"/></svg>';
?>
<!-- wp:html -->
<section class="oryx-section oryx-pricing-section" id="pricing-plans" aria-labelledby="pricing-plans-heading">
  <div class="oryx-container">
    <h2 id="pricing-plans-heading" class="screen-reader-text"><?php esc_html_e( 'Pricing Plans', 'oryx-ai' ); ?></h2>

    <div class="oryx-pricing-grid">

      <!-- STARTER -->
      <div class="oryx-plan-card">
        <div class="oryx-plan-card__top">
          <h3 class="oryx-plan-card__name"><?php esc_html_e( 'Starter', 'oryx-ai' ); ?></h3>
          <div class="oryx-plan-card__price">
            <span class="oryx-plan-card__price-val" data-monthly="$499" data-annual="$399">$499</span>
            <span class="oryx-plan-card__price-period"><?php esc_html_e( '/ month', 'oryx-ai' ); ?></span>
          </div>
          <p class="oryx-plan-card__subtitle"><?php esc_html_e( 'Perfect for small businesses getting started with AI', 'oryx-ai' ); ?></p>
        </div>
        <ul class="oryx-plan-card__features">
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( '1 AI Chatbot setup', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Basic n8n workflow (up to 3 automations)', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'WhatsApp or website integration', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Arabic + English support', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( '14-day onboarding support', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--no"><?php echo $cross; ?><span><?php esc_html_e( 'Custom GPT training', 'oryx-ai' ); ?></span></li>
        </ul>
        <a href="<?php echo esc_url( '/contact?plan=starter' ); ?>" class="oryx-btn oryx-btn--outline oryx-btn--full">
          <?php esc_html_e( 'Get Started', 'oryx-ai' ); ?>
        </a>
      </div>

      <!-- PRO (Highlighted) -->
      <div class="oryx-plan-card oryx-plan-card--featured">
        <div class="oryx-plan-card__badge"><?php esc_html_e( 'Most Popular', 'oryx-ai' ); ?></div>
        <div class="oryx-plan-card__top">
          <h3 class="oryx-plan-card__name"><?php esc_html_e( 'Pro', 'oryx-ai' ); ?></h3>
          <div class="oryx-plan-card__price">
            <span class="oryx-plan-card__price-val" data-monthly="$1,299" data-annual="$999">$1,299</span>
            <span class="oryx-plan-card__price-period"><?php esc_html_e( '/ month', 'oryx-ai' ); ?></span>
          </div>
          <p class="oryx-plan-card__subtitle"><?php esc_html_e( 'For growing teams that need real AI power', 'oryx-ai' ); ?></p>
        </div>
        <ul class="oryx-plan-card__features">
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Everything in Starter', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Custom GPT trained on your data', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Up to 3 AI Agents', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'n8n + Make workflow suite (unlimited)', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'CRM & email integration', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Voice AI (basic)', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Priority support (24hr response)', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Monthly performance report', 'oryx-ai' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( '/contact?plan=pro' ); ?>" class="oryx-btn oryx-btn--primary oryx-btn--full">
          <?php esc_html_e( 'Start with Pro', 'oryx-ai' ); ?>
        </a>
      </div>

      <!-- ENTERPRISE -->
      <div class="oryx-plan-card">
        <div class="oryx-plan-card__top">
          <h3 class="oryx-plan-card__name"><?php esc_html_e( 'Enterprise', 'oryx-ai' ); ?></h3>
          <div class="oryx-plan-card__price">
            <span class="oryx-plan-card__price-val oryx-plan-card__price-val--custom"><?php esc_html_e( 'Custom', 'oryx-ai' ); ?></span>
          </div>
          <p class="oryx-plan-card__subtitle"><?php esc_html_e( 'Full AI stack for large organisations', 'oryx-ai' ); ?></p>
        </div>
        <ul class="oryx-plan-card__features">
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Everything in Pro', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Dedicated AI engineer', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Advanced Voice AI system', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Custom LLM fine-tuning', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'Multi-language (5+ languages)', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'SLA guarantee', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'White-label option', 'oryx-ai' ); ?></li>
          <li class="oryx-plan-card__feature oryx-plan-card__feature--yes"><?php echo $check; ?><?php esc_html_e( 'On-site training available', 'oryx-ai' ); ?></li>
        </ul>
        <a href="<?php echo esc_url( '/contact?plan=enterprise' ); ?>" class="oryx-btn oryx-btn--outline oryx-btn--full">
          <?php esc_html_e( 'Contact Sales', 'oryx-ai' ); ?>
        </a>
      </div>

    </div><!-- /.oryx-pricing-grid -->

    <!-- Feature Comparison Table Toggle -->
    <div class="oryx-comparison">
      <button class="oryx-comparison__toggle" id="comparison-toggle" aria-expanded="false">
        <?php esc_html_e( 'See full feature comparison', 'oryx-ai' ); ?>
        <svg class="oryx-comparison__chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="4 7 10 13 16 7"/></svg>
      </button>
      <div class="oryx-comparison__table-wrap" id="comparison-table" aria-hidden="true">
        <table class="oryx-comparison__table">
          <thead>
            <tr>
              <th><?php esc_html_e( 'Feature', 'oryx-ai' ); ?></th>
              <th><?php esc_html_e( 'Starter', 'oryx-ai' ); ?></th>
              <th><?php esc_html_e( 'Pro', 'oryx-ai' ); ?></th>
              <th><?php esc_html_e( 'Enterprise', 'oryx-ai' ); ?></th>
            </tr>
          </thead>
          <tbody>
            <tr><td><?php esc_html_e( 'AI Chatbot', 'oryx-ai' ); ?></td><td><?php echo $check; ?></td><td><?php echo $check; ?></td><td><?php echo $check; ?></td></tr>
            <tr><td><?php esc_html_e( 'n8n Workflows', 'oryx-ai' ); ?></td><td><span class="oryx-comparison__limit"><?php esc_html_e( 'Up to 3', 'oryx-ai' ); ?></span></td><td><?php esc_html_e( 'Unlimited', 'oryx-ai' ); ?></td><td><?php esc_html_e( 'Unlimited', 'oryx-ai' ); ?></td></tr>
            <tr><td><?php esc_html_e( 'Custom GPT', 'oryx-ai' ); ?></td><td><?php echo $cross; ?></td><td><?php echo $check; ?></td><td><?php echo $check; ?></td></tr>
            <tr><td><?php esc_html_e( 'AI Agents', 'oryx-ai' ); ?></td><td><?php echo $cross; ?></td><td><span class="oryx-comparison__limit"><?php esc_html_e( 'Up to 3', 'oryx-ai' ); ?></span></td><td><?php esc_html_e( 'Unlimited', 'oryx-ai' ); ?></td></tr>
            <tr><td><?php esc_html_e( 'Voice AI', 'oryx-ai' ); ?></td><td><?php echo $cross; ?></td><td><?php esc_html_e( 'Basic', 'oryx-ai' ); ?></td><td><?php esc_html_e( 'Advanced', 'oryx-ai' ); ?></td></tr>
            <tr><td><?php esc_html_e( 'Dedicated Engineer', 'oryx-ai' ); ?></td><td><?php echo $cross; ?></td><td><?php echo $cross; ?></td><td><?php echo $check; ?></td></tr>
            <tr><td><?php esc_html_e( 'SLA Guarantee', 'oryx-ai' ); ?></td><td><?php echo $cross; ?></td><td><?php echo $cross; ?></td><td><?php echo $check; ?></td></tr>
            <tr><td><?php esc_html_e( 'White-label Option', 'oryx-ai' ); ?></td><td><?php echo $cross; ?></td><td><?php echo $cross; ?></td><td><?php echo $check; ?></td></tr>
            <tr><td><?php esc_html_e( 'Support Response', 'oryx-ai' ); ?></td><td><?php esc_html_e( '48 hrs', 'oryx-ai' ); ?></td><td><?php esc_html_e( '24 hrs', 'oryx-ai' ); ?></td><td><?php esc_html_e( '4 hrs', 'oryx-ai' ); ?></td></tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>
<!-- /wp:html -->
