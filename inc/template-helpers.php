<?php
/**
 * Template helper functions.
 *
 * @package University_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL to a bundled image.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function university_image_url( $file ) {
	return get_template_directory_uri() . '/assets/images/' . $file;
}

/**
 * Output the site logo (custom logo, or the bundled one).
 */
function university_the_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a href="%1$s" class="site-logo" rel="home"><img src="%2$s" alt="%3$s" width="200" height="94"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( university_image_url( 'logo-aberdeen-mumbai.png' ) ),
		esc_attr__( 'University of Aberdeen Mumbai', 'university-theme' )
	);
}

/**
 * Fallback primary menu, so the header matches the design before a menu is assigned.
 */
function university_primary_menu_fallback() {
	$items = array(
		'Study'      => home_url( '/programmes/' ),
		'Admission'  => '#',
		'About Us'   => '#',
		'Alumni'     => '#',
		'Contact Us' => '#',
	);
	echo '<ul class="menu">';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Fallback footer menu.
 */
function university_footer_menu_fallback() {
	echo '<ul class="menu">';
	printf( '<li><a href="%s">%s</a></li>', esc_url( '#' ), esc_html__( 'Contact Us', 'university-theme' ) );
	printf( '<li><a href="%s">%s</a></li>', esc_url( '#' ), esc_html__( 'Student Policies', 'university-theme' ) );
	echo '</ul>';
}

/**
 * Fallback legal menu.
 */
function university_legal_menu_fallback() {
	echo '<ul class="menu">';
	foreach ( array( 'Privacy', 'Accessibility', 'Cookies' ) as $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( '#' ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Inline SVG icons.
 *
 * @param string $name Icon name.
 * @return string
 */
function university_icon( $name ) {
	$icons = array(
		'arrow-right' => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12h16M13 5l7 7-7 7"/></svg>',
		'chevron-l'   => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 4l-8 8 8 8"/></svg>',
		'chevron-r'   => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 4l8 8-8 8"/></svg>',
		'chevron-d'   => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 9l7 7 7-7"/></svg>',
		'close'       => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>',
		'check-circle'=> '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/></svg>',
		'x'           => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M3.5 3.5l17 17M20.5 3.5l-17 17"/></svg>',
		'instagram'   => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"/></svg>',
		'linkedin'    => '<svg viewBox="0 0 24 24" width="1em" height="1em" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4 2h16a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm1.6 8v9.4h2.9V10H5.6zm1.45-4.6a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4zM10 10v9.4h2.9v-4.7c0-1.3.5-2.2 1.7-2.2 1.1 0 1.5.8 1.5 2.1v4.8H19v-5.4c0-2.6-1.4-4-3.4-4-1.3 0-2.2.7-2.7 1.4V10H10z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Get the Program Type term link for a slug.
 *
 * @param string $slug Term slug.
 * @return string
 */
function university_program_type_url( $slug ) {
	$link = get_term_link( $slug, 'program-type' );
	return is_wp_error( $link ) ? home_url( '/programmes/' ) : $link;
}
