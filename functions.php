<?php
/*
 * ============================================================
 * ORYX.AI — POLYLANG vs WPML RECOMMENDATION
 * ============================================================
 *
 * CHOOSE POLYLANG IF:
 * ✅ Budget is a concern (free core plugin)
 * ✅ Simple bilingual site (AR + EN only)
 * ✅ No WooCommerce store needed
 * ✅ You prefer a lightweight solution
 * ✅ Using Gutenberg FSE with free tier is OK 
 *    (note: FSE template translation needs Polylang Pro)
 * ⚠️  RTL must be managed manually via our rtl.css
 * ⚠️  ACF field translation needs Polylang Pro
 *
 * CHOOSE WPML IF:
 * ✅ Client budget allows (~$99/year)
 * ✅ Need full FSE/Gutenberg block template translation
 * ✅ Need WooCommerce multilingual (WPML + WooCommerce Multilingual)
 * ✅ Need ACF/custom fields translated automatically
 * ✅ Want WPML to handle dir="rtl" and hreflang automatically
 * ✅ Need more languages beyond AR+EN in future
 * ✅ Enterprise/agency-grade reliability needed
 * ⚠️  Heavier plugin, more database overhead
 * ⚠️  Annual license required
 *
 * FOR ORYX.AI SPECIFICALLY:
 * → Recommended: WPML — because full FSE template translation,
 *   automatic RTL injection, and CPT support are all handled
 *   natively without custom workarounds.
 * → Budget option: Polylang Pro ($99 one-time) — handles FSE
 *   and is significantly lighter than WPML.
 * ============================================================
 */
/**
 * ============================================================
 * ORYX.AI — POLYLANG vs WPML RECOMMENDATION
 * ============================================================
 *
 * CHOOSE POLYLANG IF:
 * ✅ Budget is a concern (free core plugin)
 * ✅ Simple bilingual site (AR + EN only)
 * ✅ No WooCommerce store needed
 * ✅ You prefer a lightweight solution
 * ✅ Using Gutenberg FSE with free tier is OK 
 *    (note: FSE template translation needs Polylang Pro)
 * ⚠️  RTL must be managed manually via our rtl.css
 * ⚠️  ACF field translation needs Polylang Pro
 *
 * CHOOSE WPML IF:
 * ✅ Client budget allows (~$99/year)
 * ✅ Need full FSE/Gutenberg block template translation
 * ✅ Need WooCommerce multilingual (WPML + WooCommerce Multilingual)
 * ✅ Need ACF/custom fields translated automatically
 * ✅ Want WPML to handle dir="rtl" and hreflang automatically
 * ✅ Need more languages beyond AR+EN in future
 * ✅ Enterprise/agency-grade reliability needed
 * ⚠️  Heavier plugin, more database overhead
 * ⚠️  Annual license required
 *
 * FOR ORYX.AI SPECIFICALLY:
 * → Recommended: WPML — because full FSE template translation,
 *   automatic RTL injection, and CPT support are all handled
 *   natively without custom workarounds.
 * → Budget option: Polylang Pro ($99 one-time) — handles FSE
 *   and is significantly lighter than WPML.
 * ============================================================
 */
/**
 * Oryx.AI Theme Functions
 *
 * @package Oryx_AI
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ORYX_AI_VERSION', '1.0.0' );
define( 'ORYX_AI_DIR', get_template_directory() );
define( 'ORYX_AI_URI', get_template_directory_uri() );

/**
 * Theme setup
 */
function oryx_ai_setup() {
	// Load text domain for translations.
	load_theme_textdomain( 'oryx-ai', ORYX_AI_DIR . '/languages' );

	// Add support for block styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for editor styles.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );

	// Add support for responsive embedded content.
	add_theme_support( 'responsive-embeds' );

	// Add support for custom logo.
	add_theme_support( 'custom-logo', array(
		'height'      => 40,
		'width'       => 160,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Add support for post thumbnails.
	add_theme_support( 'post-thumbnails' );

	// HTML5 support.
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );

	// Register navigation menus.
	register_nav_menus( array(
		'primary'   => esc_html__( 'Primary Menu', 'oryx-ai' ),
		'footer'    => esc_html__( 'Footer Menu', 'oryx-ai' ),
	) );
}
add_action( 'after_setup_theme', 'oryx_ai_setup' );

/**
 * Enqueue styles and scripts
 */
function oryx_ai_enqueue_assets() {
	// Google Fonts — Inter + Cairo.
	wp_enqueue_style(
		'oryx-ai-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800;900&display=swap',
		array(),
		null
	);

	// Main stylesheet.
	wp_enqueue_style(
		'oryx-ai-main',
		ORYX_AI_URI . '/assets/css/main.css',
		array( 'oryx-ai-google-fonts' ),
		ORYX_AI_VERSION
	);

	// RTL stylesheet.
	if ( is_rtl() ) {
		wp_enqueue_style(
			'oryx-ai-rtl',
			ORYX_AI_URI . '/rtl.css',
			array( 'oryx-ai-main' ),
			ORYX_AI_VERSION
		);
	}

	// Main JavaScript — deferred for performance.
	wp_enqueue_script(
		'oryx-ai-main',
		ORYX_AI_URI . '/assets/js/main.js',
		array(),
		ORYX_AI_VERSION,
		array(
			'strategy' => 'defer',
			'in_footer' => true,
		)
	);

	// Pass localization data to JS.
	wp_localize_script( 'oryx-ai-main', 'oryxAI', array(
		'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
		'isRTL'    => is_rtl(),
		'siteUrl'  => home_url( '/' ),
		'themeUrl' => ORYX_AI_URI,
	) );
}
add_action( 'wp_enqueue_scripts', 'oryx_ai_enqueue_assets' );

/**
 * Preload Google Fonts for performance
 */
function oryx_ai_preload_fonts() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'oryx_ai_preload_fonts', 1 );

/**
 * Register Custom Post Type: Services
 */
function oryx_ai_register_services_cpt() {
	$labels = array(
		'name'                  => _x( 'Services', 'Post Type General Name', 'oryx-ai' ),
		'singular_name'         => _x( 'Service', 'Post Type Singular Name', 'oryx-ai' ),
		'menu_name'             => esc_html__( 'Services', 'oryx-ai' ),
		'name_admin_bar'        => esc_html__( 'Service', 'oryx-ai' ),
		'archives'              => esc_html__( 'Service Archives', 'oryx-ai' ),
		'attributes'            => esc_html__( 'Service Attributes', 'oryx-ai' ),
		'all_items'             => esc_html__( 'All Services', 'oryx-ai' ),
		'add_new_item'          => esc_html__( 'Add New Service', 'oryx-ai' ),
		'add_new'               => esc_html__( 'Add New', 'oryx-ai' ),
		'new_item'              => esc_html__( 'New Service', 'oryx-ai' ),
		'edit_item'             => esc_html__( 'Edit Service', 'oryx-ai' ),
		'update_item'           => esc_html__( 'Update Service', 'oryx-ai' ),
		'view_item'             => esc_html__( 'View Service', 'oryx-ai' ),
		'view_items'            => esc_html__( 'View Services', 'oryx-ai' ),
		'search_items'          => esc_html__( 'Search Services', 'oryx-ai' ),
		'not_found'             => esc_html__( 'Not found', 'oryx-ai' ),
		'not_found_in_trash'    => esc_html__( 'Not found in Trash', 'oryx-ai' ),
	);

	$args = array(
		'label'               => esc_html__( 'Service', 'oryx-ai' ),
		'labels'              => $labels,
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'public'              => true,
		'show_in_rest'        => true,
		'has_archive'         => true,
		'rewrite'             => array( 'slug' => 'services' ),
		'menu_icon'           => 'dashicons-admin-generic',
		'show_in_nav_menus'   => true,
		'template'            => array(),
	);

	register_post_type( 'oryx_service', $args );

	// Service Category Taxonomy.
	register_taxonomy( 'service_category', 'oryx_service', array(
		'labels'            => array(
			'name'          => esc_html__( 'Service Categories', 'oryx-ai' ),
			'singular_name' => esc_html__( 'Service Category', 'oryx-ai' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'service-category' ),
	) );
}
add_action( 'init', 'oryx_ai_register_services_cpt' );

/**
 * Register Custom Post Type: Portfolio
 */
function oryx_ai_register_portfolio_cpt() {
	$labels = array(
		'name'                  => _x( 'Portfolio', 'Post Type General Name', 'oryx-ai' ),
		'singular_name'         => _x( 'Project', 'Post Type Singular Name', 'oryx-ai' ),
		'menu_name'             => esc_html__( 'Portfolio', 'oryx-ai' ),
		'name_admin_bar'        => esc_html__( 'Project', 'oryx-ai' ),
		'archives'              => esc_html__( 'Project Archives', 'oryx-ai' ),
		'all_items'             => esc_html__( 'All Projects', 'oryx-ai' ),
		'add_new_item'          => esc_html__( 'Add New Project', 'oryx-ai' ),
		'add_new'               => esc_html__( 'Add New', 'oryx-ai' ),
		'new_item'              => esc_html__( 'New Project', 'oryx-ai' ),
		'edit_item'             => esc_html__( 'Edit Project', 'oryx-ai' ),
		'update_item'           => esc_html__( 'Update Project', 'oryx-ai' ),
		'view_item'             => esc_html__( 'View Project', 'oryx-ai' ),
		'search_items'          => esc_html__( 'Search Projects', 'oryx-ai' ),
		'not_found'             => esc_html__( 'Not found', 'oryx-ai' ),
		'not_found_in_trash'    => esc_html__( 'Not found in Trash', 'oryx-ai' ),
	);

	$args = array(
		'label'               => esc_html__( 'Project', 'oryx-ai' ),
		'labels'              => $labels,
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'public'              => true,
		'show_in_rest'        => true,
		'has_archive'         => true,
		'rewrite'             => array( 'slug' => 'portfolio' ),
		'menu_icon'           => 'dashicons-portfolio',
		'show_in_nav_menus'   => true,
	);

	register_post_type( 'oryx_portfolio', $args );

	// Portfolio Category Taxonomy.
	register_taxonomy( 'portfolio_category', 'oryx_portfolio', array(
		'labels'            => array(
			'name'          => esc_html__( 'Portfolio Categories', 'oryx-ai' ),
			'singular_name' => esc_html__( 'Portfolio Category', 'oryx-ai' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'portfolio-category' ),
	) );
}
add_action( 'init', 'oryx_ai_register_portfolio_cpt' );

/**
 * Register Block Patterns
 */
function oryx_ai_register_patterns() {
	register_block_pattern_category( 'oryx-ai', array(
		'label' => esc_html__( 'Oryx.AI', 'oryx-ai' ),
	) );
}
add_action( 'init', 'oryx_ai_register_patterns' );

/**
 * Add Schema.org markup for services
 */
function oryx_ai_schema_markup() {
	if ( is_singular( 'oryx_service' ) ) {
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => get_the_title(),
			'description' => get_the_excerpt(),
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'Oryx.AI',
				'url'   => home_url( '/' ),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}

	if ( is_front_page() ) {
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Organization',
			'name'        => 'Oryx.AI',
			'description' => esc_html__( 'AI Automation Services Agency', 'oryx-ai' ),
			'url'         => home_url( '/' ),
			'sameAs'      => array(),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'oryx_ai_schema_markup' );

/**
 * Add body class helpers
 */
function oryx_ai_body_classes( $classes ) {
	$classes[] = 'oryx-ai-theme';

	if ( is_rtl() ) {
		$classes[] = 'oryx-rtl';
	} else {
		$classes[] = 'oryx-ltr';
	}

	if ( is_front_page() ) {
		$classes[] = 'oryx-home';
	}

	return $classes;
}
add_filter( 'body_class', 'oryx_ai_body_classes' );

/**
 * Allow SVG uploads
 */
function oryx_ai_mime_types( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'oryx_ai_mime_types' );

/**
 * Excerpt length
 */
function oryx_ai_excerpt_length( $length ) {
	return 20;
}
add_filter( 'excerpt_length', 'oryx_ai_excerpt_length' );

/**
 * Excerpt more link
 */
function oryx_ai_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'oryx_ai_excerpt_more' );

/**
 * Load pattern registrations
 */
require get_template_directory() . '/functions-patterns.php';

/**
 * Helper: Get the slug of the current post
 */
if ( ! function_exists( 'get_the_slug' ) ) {
	function get_the_slug( $post_id = null ) {
		$post = get_post( $post_id );
		return $post ? $post->post_name : '';
	}
}

/* ─── LANGUAGE SUPPORT (POLYLANG & WPML) ─────────────────────────────────── */

function oryx_load_rtl_styles() {
  // Load rtl.css when current language is Arabic
  // Works with both Polylang and WPML
  $is_rtl = false;
  
  // Polylang check
  if ( function_exists( 'pll_current_language' ) ) {
    $is_rtl = ( pll_current_language() === 'ar' );
  }
  
  // WPML check
  if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
    $is_rtl = ( ICL_LANGUAGE_CODE === 'ar' );
  }
  
  // WordPress core RTL fallback
  if ( is_rtl() ) {
    $is_rtl = true;
  }

  if ( $is_rtl ) {
    wp_enqueue_style(
      'oryx-rtl',
      get_template_directory_uri() . '/assets/css/rtl.css',
      [ 'oryx-ai-main' ],
      '1.0.0'
    );
    // Load Cairo font
    wp_enqueue_style(
      'oryx-font-cairo',
      'https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap',
      [],
      null
    );
  }
}
add_action( 'wp_enqueue_scripts', 'oryx_load_rtl_styles' );

function oryx_add_html_attributes( $output ) {
  $is_ar = false;

  if ( function_exists( 'pll_current_language' ) ) {
    $is_ar = ( pll_current_language() === 'ar' );
  }
  if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
    $is_ar = ( ICL_LANGUAGE_CODE === 'ar' );
  }

  if ( $is_ar ) {
    $output = str_replace( '<html ', '<html dir="rtl" lang="ar" ', $output );
  }
  return $output;
}
add_filter( 'language_attributes', 'oryx_add_html_attributes' );

function oryx_polylang_setup() {
  if ( ! function_exists( 'pll_register_string' ) ) return;

  // Register dynamic strings for translation in Polylang UI
  $strings = [
    'hero_tagline'    => 'Automate. Accelerate. Dominate.',
    'hero_subheading' => 'AI Agents, Custom GPTs, Voice AI & Workflow Automation',
    'cta_primary'     => 'Book a Free Demo',
    'cta_secondary'   => 'Explore Services',
    'nav_home'        => 'Home',
    'nav_about'       => 'About',
    'nav_services'    => 'Services',
    'nav_pricing'     => 'Pricing',
    'nav_contact'     => 'Contact',
  ];

  foreach ( $strings as $name => $string ) {
    pll_register_string( $name, $string, 'Oryx.AI Theme' );
  }
}
add_action( 'init', 'oryx_polylang_setup' );

function oryx_polylang_cpt_support( $post_types, $is_settings ) {
  if ( $is_settings ) {
    $post_types['oryx_service']   = 'oryx_service';
    $post_types['oryx_portfolio'] = 'oryx_portfolio';
  }
  return $post_types;
}
add_filter( 'pll_get_post_types', 'oryx_polylang_cpt_support', 10, 2 );

function oryx_polylang_hreflang() {
  if ( function_exists( 'pll_the_languages' ) ) {
    $languages = pll_the_languages( [ 'raw' => 1 ] );
    foreach ( $languages as $lang ) {
      echo '<link rel="alternate" hreflang="' . esc_attr( $lang['locale'] ) 
        . '" href="' . esc_url( $lang['url'] ) . '">' . "\n";
    }
  }
}
add_action( 'wp_head', 'oryx_polylang_hreflang' );

/*
 * POLYLANG SETUP CHECKLIST:
 * 1. Install Polylang (free) or Polylang Pro (for WooCommerce/ACF)
 * 2. Settings → Languages → Add: Arabic (ar), set as RTL automatically
 * 3. Settings → Languages → Set English as default
 * 4. Settings → URL modifications → Directory (yourdomain.com/ar/...)
 *    OR Subdomain (ar.yourdomain.com) — Directory recommended
 * 5. Settings → Media → Activate media translation (to have AR alt text)
 * 6. Translate all pages: Pages → hover → translate icon appears
 * 7. Translate menus: Appearance → Menus → select AR menu for AR language
 * 8. Translate block patterns: use Polylang's String Translations screen
 *    for registered strings from oryx_polylang_setup()
 * 9. FSE templates: Polylang Pro required for full FSE template translation.
 *    Free version: translate pages via the editor, templates are shared.
 */

function oryx_wpml_setup() {
  if ( ! defined( 'ICL_LANGUAGE_CODE' ) ) return;

  // Register theme strings for WPML String Translation
  $strings = [
    'Automate. Accelerate. Dominate.',
    'Book a Free Demo',
    'Explore Services',
    'AI Agents & Automation',
    'AI Chatbots',
    'Voice AI',
    'Custom GPT & LLM Solutions',
    'Get a Free AI Audit',
    'Simple plans. Serious AI.',
  ];

  foreach ( $strings as $string ) {
    do_action( 'wpml_register_single_string', 'Oryx.AI Theme', $string, $string );
  }
}
add_action( 'init', 'oryx_wpml_setup' );

// Translate registered strings in templates:
// Instead of: esc_html_e( 'Book a Free Demo', 'oryx-ai' );
// Use:
function oryx_t( $string ) {
  if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
    return apply_filters( 'wpml_translate_single_string', $string, 'Oryx.AI Theme', $string );
  }
  return __( $string, 'oryx-ai' );
}

function oryx_wpml_cpt_support() {
  if ( ! defined( 'ICL_LANGUAGE_CODE' ) ) return;
  
  // Register custom post types for translation in WPML
  // This is also configurable via WPML → Settings → Post Types Translation
  // But registering via code ensures it persists across installs:
  $post_types = [ 'oryx_service', 'oryx_portfolio' ];
  foreach ( $post_types as $cpt ) {
    do_action( 'wpml_set_element_language_details', [
      'element_type' => 'post_' . $cpt,
    ]);
  }
}
add_action( 'init', 'oryx_wpml_cpt_support' );

/*
 * WPML SETUP CHECKLIST:
 * 1. Install WPML Multilingual CMS + String Translation + Media Translation
 * 2. WPML → Languages → Add Arabic, tick "RTL" — WPML sets dir="rtl" 
 *    on <html> automatically
 * 3. WPML → Settings → URL format → Directory (/ar/) recommended
 * 4. WPML → Settings → Post Types Translation:
 *    → Pages: Translatable
 *    → oryx_service: Translatable  
 *    → oryx_portfolio: Translatable
 * 5. WPML → Settings → Taxonomy Translation:
 *    → Service category: Translatable
 * 6. Translate pages: Pages list → WPML column shows translation status
 * 7. For FSE block templates: WPML handles full FSE translation natively 
 *    from WPML 4.6+ — translate templates via WPML → Theme and Plugins Localization
 * 8. String Translation screen: translate all oryx_t() registered strings
 * 9. Media: translate image alt text and captions per language
 * 10. For the Oryx.AI contact form: WPML → Forms → ensure CF7 or 
 *     custom form HTML is set as translatable
 */
