<?php
/**
 * Title: 404 Error Content
 * Slug: oryx-ai/404-content
 * Description: 404 error page content with a simple return home CTA.
 * Categories: oryx-ai
 * Keywords: 404, error, missing
 * Viewport Width: 1280
 */
?>
<!-- wp:html -->
<section class="oryx-section oryx-about__hero" style="min-height: 60vh; display: flex; align-items: center;">
    <div class="oryx-container" style="text-align: center;">
        <h6 style="text-align:center;color:var(--oryx-violet-light);text-transform:uppercase;letter-spacing:2px;font-size:0.85rem;margin-bottom:12px;">
            <?php esc_html_e( '404 ERROR', 'oryx-ai' ); ?>
        </h6>
        <h1 class="oryx-section__title">
            <?php esc_html_e( 'Page Not ', 'oryx-ai' ); ?><span class="oryx-gradient-text"><?php esc_html_e( 'Found', 'oryx-ai' ); ?></span>
        </h1>
        <p class="oryx-section__subtitle">
            <?php esc_html_e( 'The automated future you are looking for does not exist on this URL.', 'oryx-ai' ); ?>
        </p>
        <div style="margin-top: 40px;">
            <a href="<?php echo esc_url( '/' ); ?>" class="oryx-btn oryx-btn--primary">
                <?php esc_html_e( 'Return to Homepage', 'oryx-ai' ); ?>
            </a>
        </div>
    </div>
</section>
<!-- /wp:html -->
