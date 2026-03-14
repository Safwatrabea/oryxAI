<?php
/**
 * Title: Language Switcher
 * Slug: oryx-ai/language-switcher
 * Description: Compact pill toggle in the header: [AR | EN]. Works with both Polylang and WPML.
 * Categories: oryx-ai
 * Keywords: language, switcher, arabic, translation
 * Viewport Width: 1280
 */

// Polylang: use pll_the_languages()
// WPML: use icl_get_languages() or the_widget('ICLS_Widget')
if ( function_exists( 'pll_the_languages' ) ) :
  // Polylang switcher
  $languages = pll_the_languages( [ 'raw' => 1 ] );
  if ( $languages ) :
?>
<div class="oryx-lang-switcher" role="navigation" aria-label="Language switcher">
  <?php foreach ( $languages as $lang ) : ?>
    <a 
      href="<?php echo esc_url( $lang['url'] ); ?>"
      class="oryx-lang-item <?php echo $lang['current_lang'] ? 'oryx-lang-item--active' : ''; ?>"
      lang="<?php echo esc_attr( $lang['locale'] ); ?>"
      hreflang="<?php echo esc_attr( $lang['locale'] ); ?>"
    >
      <?php echo esc_html( strtoupper( $lang['slug'] ) ); ?>
    </a>
  <?php endforeach; ?>
</div>
<?php
  endif;
elseif ( defined( 'ICL_LANGUAGE_CODE' ) ) :
  // WPML switcher
  $languages = apply_filters( 'wpml_active_languages', null, [
    'skip_missing' => 0,
    'orderby'      => 'custom',
    'order'        => 'ASC',
  ]);
  if ( $languages ) :
?>
<div class="oryx-lang-switcher" role="navigation" aria-label="Language switcher">
  <?php foreach ( $languages as $lang ) : ?>
    <a
      href="<?php echo esc_url( $lang['url'] ); ?>"
      class="oryx-lang-item <?php echo $lang['active'] ? 'oryx-lang-item--active' : ''; ?>"
      lang="<?php echo esc_attr( $lang['language_code'] ); ?>"
      hreflang="<?php echo esc_attr( $lang['language_code'] ); ?>"
    >
      <?php echo esc_html( strtoupper( $lang['language_code'] ) ); ?>
    </a>
  <?php endforeach; ?>
</div>
<?php
  endif;
endif;
?>
