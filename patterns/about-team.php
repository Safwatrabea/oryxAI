<?php
/**
 * Title: About Team
 * Slug: oryx-ai/about-team
 * Description: Team member grid with gradient avatar placeholders, roles, and LinkedIn links.
 * Categories: oryx-ai
 * Keywords: about, team, people, members
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-about-team" id="about-team">
  <div class="oryx-container">
    <span class="oryx-label"><?php esc_html_e( 'The People', 'oryx-ai' ); ?></span>
    <h2 class="oryx-section__title"><?php esc_html_e( 'The People Behind Oryx.AI', 'oryx-ai' ); ?></h2>
    <p class="oryx-section__subtitle"><?php esc_html_e( 'Engineers, designers, and strategists — all obsessed with intelligent automation.', 'oryx-ai' ); ?></p>

    <div class="oryx-team__grid">

      <div class="oryx-team-card">
        <div class="oryx-team-card__avatar oryx-team-card__avatar--violet-cyan"></div>
        <h3 class="oryx-team-card__name"><?php esc_html_e( 'Faris Al-Otaibi', 'oryx-ai' ); ?></h3>
        <span class="oryx-team-card__role"><?php esc_html_e( 'CEO & AI Architect', 'oryx-ai' ); ?></span>
        <p class="oryx-team-card__bio"><?php esc_html_e( '10+ years building enterprise AI systems across finance and logistics.', 'oryx-ai' ); ?></p>
        <a href="<?php echo esc_url( '#' ); ?>" class="oryx-team-card__linkedin" aria-label="<?php esc_attr_e( 'LinkedIn profile of Faris Al-Otaibi', 'oryx-ai' ); ?>">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        </a>
      </div>

      <div class="oryx-team-card">
        <div class="oryx-team-card__avatar oryx-team-card__avatar--cyan-violet"></div>
        <h3 class="oryx-team-card__name"><?php esc_html_e( 'Layla Hassan', 'oryx-ai' ); ?></h3>
        <span class="oryx-team-card__role"><?php esc_html_e( 'Head of Automation', 'oryx-ai' ); ?></span>
        <p class="oryx-team-card__bio"><?php esc_html_e( 'n8n & Make expert. Built 200+ production workflows across GCC markets.', 'oryx-ai' ); ?></p>
        <a href="<?php echo esc_url( '#' ); ?>" class="oryx-team-card__linkedin" aria-label="<?php esc_attr_e( 'LinkedIn profile of Layla Hassan', 'oryx-ai' ); ?>">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        </a>
      </div>

      <div class="oryx-team-card">
        <div class="oryx-team-card__avatar oryx-team-card__avatar--violet-dark"></div>
        <h3 class="oryx-team-card__name"><?php esc_html_e( 'Omar Khaled', 'oryx-ai' ); ?></h3>
        <span class="oryx-team-card__role"><?php esc_html_e( 'LLM Engineer', 'oryx-ai' ); ?></span>
        <p class="oryx-team-card__bio"><?php esc_html_e( 'Specialist in fine-tuning and deploying custom GPT models for enterprise clients.', 'oryx-ai' ); ?></p>
        <a href="<?php echo esc_url( '#' ); ?>" class="oryx-team-card__linkedin" aria-label="<?php esc_attr_e( 'LinkedIn profile of Omar Khaled', 'oryx-ai' ); ?>">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        </a>
      </div>

      <div class="oryx-team-card">
        <div class="oryx-team-card__avatar oryx-team-card__avatar--cyan-dark"></div>
        <h3 class="oryx-team-card__name"><?php esc_html_e( 'Nora Al-Rashidi', 'oryx-ai' ); ?></h3>
        <span class="oryx-team-card__role"><?php esc_html_e( 'Product & Growth Lead', 'oryx-ai' ); ?></span>
        <p class="oryx-team-card__bio"><?php esc_html_e( 'Bridges client needs and engineering reality — shapes every product before a line of code is written.', 'oryx-ai' ); ?></p>
        <a href="<?php echo esc_url( '#' ); ?>" class="oryx-team-card__linkedin" aria-label="<?php esc_attr_e( 'LinkedIn profile of Nora Al-Rashidi', 'oryx-ai' ); ?>">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        </a>
      </div>

    </div>

    <!-- CTA Strip -->
    <div class="oryx-team__cta-strip">
      <p class="oryx-team__cta-text"><?php esc_html_e( 'Want to join the team?', 'oryx-ai' ); ?></p>
      <a href="<?php echo esc_url( '/contact' ); ?>" class="oryx-btn oryx-btn--outline">
        <?php esc_html_e( 'View Open Roles', 'oryx-ai' ); ?>
      </a>
    </div>

  </div>
</section>
<!-- /wp:html -->
