<?php
/**
 * Title: Archive Hero
 * Slug: oryx-ai/archive-hero
 * Description: Centered hero for the blog/archive page.
 * Categories: oryx-ai
 * Keywords: archive, blog, insights, hero
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-about__hero" style="padding-bottom:0;">
    <div class="oryx-container">
        <h6 style="text-align:center;color:var(--oryx-violet-light);text-transform:uppercase;letter-spacing:2px;font-size:0.85rem;margin-bottom:12px;">
            <?php esc_html_e( 'BLOG', 'oryx-ai' ); ?>
        </h6>
        <h1 class="oryx-section__title">
            <?php esc_html_e( 'Latest ', 'oryx-ai' ); ?><span class="oryx-gradient-text"><?php esc_html_e( 'Insights', 'oryx-ai' ); ?></span>
        </h1>
        <p class="oryx-section__subtitle">
            <?php esc_html_e( 'Expert articles on AI automation, chatbots, and workflow optimization', 'oryx-ai' ); ?>
        </p>
    </div>
</section>
<!-- /wp:html -->
