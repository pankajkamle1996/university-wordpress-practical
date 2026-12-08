<?php
/**
 * University Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'UNIVERSITY_THEME_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/theme-setup.php';

/**
 * Load theme styles and scripts.
 */
function university_theme_enqueue_assets() {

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
}

add_action( 'wp_enqueue_scripts', 'university_theme_enqueue_assets' );

require_once get_template_directory() . '/inc/setup-post-type.php';
require_once get_template_directory() . '/inc/programs-meta.php';