<?php
/**
 * University Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'UNIVERSITY_THEME_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/theme-setup.php';

require_once get_template_directory() . '/inc/setup-post-type.php';
require_once get_template_directory() . '/inc/programs-meta.php';
require_once get_template_directory() . '/inc/programs-editor.php';
require_once get_template_directory() . '/inc/template-helpers.php';
require_once get_template_directory() . '/inc/lead-form.php';
require_once get_template_directory() . '/inc/shortcodes.php';
require_once get_template_directory() . '/inc/programs-tracking.php';

/**
 * Load theme styles and scripts.
 */
function university_theme_enqueue_assets() {
    wp_enqueue_style(
        'university-theme-fonts',
        'https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'university-theme-style',
        get_stylesheet_uri(),
        array(),
        UNIVERSITY_THEME_VERSION
    );

    wp_enqueue_style(
        'university-theme-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array( 'university-theme-style' ),
        UNIVERSITY_THEME_VERSION
    );

    wp_enqueue_script(
        'university-theme-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        UNIVERSITY_THEME_VERSION,
        true
    );
        wp_localize_script(
        'university-theme-main',
        'UniversityLead',
        university_get_lead_form_config()
    );
}

add_action( 'wp_enqueue_scripts', 'university_theme_enqueue_assets' );

function university_enqueue_program_tracking() {

    wp_enqueue_script(
        'university-program-tracking',
        get_template_directory_uri() . '/assets/js/program-tracking.js',
        array(),
        UNIVERSITY_THEME_VERSION,
        true
    );

    wp_localize_script(
        'university-program-tracking',
        'UniversityProgramTracking',
        array(
            'endpoint' => rest_url( 'programs/v1/track' ),
            'nonce'    => wp_create_nonce( 'wp_rest' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'university_enqueue_program_tracking' );


function university_enqueue_programmes_filter_module() {

    if (
        ! is_post_type_archive( 'program' ) &&
        ! is_tax( 'program-type' )
    ) {
        return;
    }

    if ( function_exists( 'wp_enqueue_script_module' ) ) {
        wp_enqueue_script_module(
            '@university-theme/programmes-filter',
            get_template_directory_uri() . '/build/programmes-filter.js',
            array( '@wordpress/interactivity' ),
            UNIVERSITY_THEME_VERSION
        );
    }
}
add_action( 'wp_enqueue_scripts', 'university_enqueue_programmes_filter_module' );
