<?php
/**
 * Theme setup.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function university_theme_setup() {

    add_theme_support( 'title-tag' );

    add_theme_support( 'post-thumbnails' );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    add_theme_support( 'custom-logo' );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'university-theme' ),
            'footer'  => __( 'Footer Menu', 'university-theme' ),
        )
    );
}

add_action( 'after_setup_theme', 'university_theme_setup' );