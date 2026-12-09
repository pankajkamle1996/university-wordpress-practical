<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'university-theme' ); ?></a>

<header class="site-header">

    <div class="container header-container">

        <div class="site-branding">
            <?php university_the_logo(); ?>
        </div>

        <button
            class="menu-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="primary-navigation"
        >
            <span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'university-theme' ); ?></span>
            <span class="menu-toggle-icon" aria-hidden="true"></span>
        </button>

        <nav
            id="primary-navigation"
            class="primary-navigation"
            aria-label="<?php esc_attr_e( 'Primary navigation', 'university-theme' ); ?>"
        >
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => 'university_primary_menu_fallback',
                )
            );
            ?>

            <button type="button" class="button button-primary header-apply" 
            
                    <?php program_track_attr(
                        'button',
                        'apply-now',
                        'programme-overview',
                        'componentButton'
                    ); ?> 
                data-open-lead >
                <?php esc_html_e( 'Apply Now', 'university-theme' ); ?>
            </button>
        </nav>

    </div>

    <div class="header-uk">
        <div class="container">
            <a class="header-uk__link" href="#0">
                University of Aberdeen UK
            </a>
        </div>
    </div>

</header>

<main id="content" class="site-main">
