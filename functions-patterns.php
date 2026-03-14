<?php
/**
 * Oryx.AI — Block Pattern Registrations
 * File: functions-patterns.php
 *
 * Include this file from functions.php:
 *   require get_template_directory() . '/functions-patterns.php';
 *
 * Registers all block patterns under the oryx-ai category.
 * Also enqueues patterns.css and patterns.js.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─── Enqueue Patterns CSS & JS ───────────────────────────────────────────────
add_action( 'wp_enqueue_scripts', 'oryx_enqueue_patterns_assets' );
function oryx_enqueue_patterns_assets() {
    wp_enqueue_style(
        'oryx-patterns-css',
        get_template_directory_uri() . '/assets/css/patterns.css',
        array( 'oryx-ai-main' ),
        filemtime( get_template_directory() . '/assets/css/patterns.css' )
    );
    wp_enqueue_script(
        'oryx-patterns-js',
        get_template_directory_uri() . '/assets/js/patterns.js',
        array(),
        filemtime( get_template_directory() . '/assets/js/patterns.js' ),
        true // footer
    );
}

// ─── Register Pattern Category ────────────────────────────────────────────────
add_action( 'init', 'oryx_register_pattern_category' );
function oryx_register_pattern_category() {
    register_block_pattern_category(
        'oryx-ai',
        array( 'label' => __( 'Oryx.AI', 'oryx-ai' ) )
    );
}

// ─── Register All Block Patterns ──────────────────────────────────────────────
add_action( 'init', 'oryx_register_block_patterns' );
function oryx_register_block_patterns() {
    $patterns = array(

        // ── About Page ──────────────────────────────────────────────────────
        'oryx-ai/about-hero' => array(
            'title'         => __( 'About Hero', 'oryx-ai' ),
            'description'   => __( 'Full-width hero for the About Us page with team network SVG illustration and animated orbit ring.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'about', 'hero', 'team', 'network' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'about-hero' ),
        ),
        'oryx-ai/about-content' => array(
            'title'         => __( 'About Content', 'oryx-ai' ),
            'description'   => __( 'Our Story 2-col with stat cards, and Our Values 3 icon cards with violet top-border.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'about', 'story', 'values', 'stats' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'about-content' ),
        ),
        'oryx-ai/about-team' => array(
            'title'         => __( 'About Team', 'oryx-ai' ),
            'description'   => __( 'Team member grid with gradient avatars, LinkedIn links, and join CTA strip.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'about', 'team', 'people', 'grid' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'about-team' ),
        ),

        // ── Services Archive ─────────────────────────────────────────────────
        'oryx-ai/services-hero' => array(
            'title'         => __( 'Services Hero', 'oryx-ai' ),
            'description'   => __( 'Centered hero with CSS dot-grid animation, CTAs, and service category tag strip.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'services', 'hero', 'categories', 'tags' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'services-hero' ),
        ),
        'oryx-ai/services-grid-full' => array(
            'title'         => __( 'Services Full Grid', 'oryx-ai' ),
            'description'   => __( 'Filterable services grid with category filter bar and large service cards.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'services', 'grid', 'filter', 'cards' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'services-grid-full' ),
        ),

        // ── Single Service ───────────────────────────────────────────────────
        'oryx-ai/single-service-hero' => array(
            'title'         => __( 'Single Service Hero', 'oryx-ai' ),
            'description'   => __( 'Split hero with breadcrumb, dynamic title, trust row, and circuit SVG illustration.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'service', 'hero', 'single', 'detail' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'single-service-hero' ),
        ),
        'oryx-ai/single-service-body' => array(
            'title'         => __( 'Single Service Body', 'oryx-ai' ),
            'description'   => __( 'What\'s included checklist, sticky summary card, 4-step timeline, result metrics.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'service', 'body', 'included', 'timeline', 'results' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'single-service-body' ),
        ),
        'oryx-ai/single-service-faq' => array(
            'title'         => __( 'Single Service FAQ', 'oryx-ai' ),
            'description'   => __( 'Accordion FAQ for service pages with 5 questions and bottom CTA.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'faq', 'accordion', 'service', 'questions' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'single-service-faq' ),
        ),

        // ── Pricing ──────────────────────────────────────────────────────────
        'oryx-ai/pricing-hero' => array(
            'title'         => __( 'Pricing Hero', 'oryx-ai' ),
            'description'   => __( 'Centered pricing hero with radial violet gradient and monthly/annual toggle.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'pricing', 'hero', 'toggle', 'plans' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'pricing-hero' ),
        ),
        'oryx-ai/pricing-table' => array(
            'title'         => __( 'Pricing Table', 'oryx-ai' ),
            'description'   => __( '3-column pricing grid with Pro highlighted, price swap, and comparison table toggle.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'pricing', 'table', 'plans', 'comparison' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'pricing-table' ),
        ),
        'oryx-ai/pricing-faq' => array(
            'title'         => __( 'Pricing FAQ', 'oryx-ai' ),
            'description'   => __( 'Accordion FAQ for pricing-specific questions with consultation CTA strip.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'pricing', 'faq', 'billing', 'plans' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'pricing-faq' ),
        ),

        // ── Archive ──────────────────────────────────────────────────────────
        'oryx-ai/archive-hero' => array(
            'title'         => __( 'Archive Hero', 'oryx-ai' ),
            'description'   => __( 'Centered hero for the blog/archive page.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'archive', 'blog', 'insights', 'hero' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'archive-hero' ),
        ),

        // ── Portfolio ────────────────────────────────────────────────────────
        'oryx-ai/portfolio-hero' => array(
            'title'         => __( 'Portfolio Hero', 'oryx-ai' ),
            'description'   => __( 'Centered hero for the portfolio page with gradient glow.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'portfolio', 'hero', 'work', 'cases' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'portfolio-hero' ),
        ),
        'oryx-ai/portfolio-grid' => array(
            'title'         => __( 'Portfolio Grid', 'oryx-ai' ),
            'description'   => __( 'Filterable grid displaying case studies.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'portfolio', 'grid', 'cases', 'work' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'portfolio-grid' ),
        ),

        // ── Contact ───────────────────────────────────────────────────────────
        'oryx-ai/contact-hero' => array(
            'title'         => __( 'Contact Hero', 'oryx-ai' ),
            'description'   => __( 'Split contact hero with trust icons and envelope/AI-circuit SVG illustration.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'contact', 'hero', 'get in touch' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'contact-hero' ),
        ),
        'oryx-ai/contact-form' => array(
            'title'         => __( 'Contact Form', 'oryx-ai' ),
            'description'   => __( '2-col layout with 7-field form, JS validation, success state, and contact details card.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'contact', 'form', 'email', 'enquiry' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'contact-form' ),
        ),
        'oryx-ai/contact-info' => array(
            'title'         => __( 'Contact Info Strip', 'oryx-ai' ),
            'description'   => __( '3-col info strip with map, response time, satisfaction stats, and social icons.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'contact', 'info', 'map', 'stats', 'social' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'contact-info' ),
        ),

        // ── Misc ─────────────────────────────────────────────────────────────
        'oryx-ai/404-content' => array(
            'title'         => __( '404 Content', 'oryx-ai' ),
            'description'   => __( '404 error page content.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( '404', 'error', 'missing' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( '404-content' ),
        ),

        'oryx-ai/language-switcher' => array(
            'title'         => __( 'Language Switcher', 'oryx-ai' ),
            'description'   => __( 'Compact pill toggle in the header: [AR | EN]. Works with both Polylang and WPML.', 'oryx-ai' ),
            'categories'    => array( 'oryx-ai' ),
            'keywords'      => array( 'language', 'switcher', 'arabic', 'translation' ),
            'viewportWidth' => 1280,
            'content'       => oryx_get_pattern_content( 'language-switcher' ),
        ),

    );

    foreach ( $patterns as $slug => $args ) {
        if ( ! empty( $args['content'] ) ) {
            register_block_pattern( $slug, $args );
        }
    }
}

/**
 * Helper: buffered-render a pattern file and return its HTML string.
 *
 * @param  string $slug Pattern filename without .php extension.
 * @return string       Pattern HTML, or empty string if file not found.
 */
function oryx_get_pattern_content( $slug ) {
    $file = get_template_directory() . '/patterns/' . $slug . '.php';
    if ( ! file_exists( $file ) ) return '';
    ob_start();
    include $file;
    return ob_get_clean();
}
