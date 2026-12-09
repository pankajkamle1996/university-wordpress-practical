
<?php
/**
 * Register Programs post type and Program Type taxonomy.
 *
 * @package University_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Programs custom post type.
 */
function university_register_program_post_type() {

	$labels = array(
		'name'               => __( 'Programs', 'university-theme' ),
		'singular_name'      => __( 'Program', 'university-theme' ),
		'menu_name'          => __( 'Programs', 'university-theme' ),
		'add_new'            => __( 'Add New', 'university-theme' ),
		'add_new_item'       => __( 'Add New Program', 'university-theme' ),
		'edit_item'          => __( 'Edit Program', 'university-theme' ),
		'new_item'           => __( 'New Program', 'university-theme' ),
		'view_item'          => __( 'View Program', 'university-theme' ),
		'search_items'       => __( 'Search Programs', 'university-theme' ),
		'not_found'          => __( 'No programs found', 'university-theme' ),
		'not_found_in_trash' => __( 'No programs found in Trash', 'university-theme' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'has_archive'        => 'programmes',
		'rewrite'            => array(
		'slug'       		 => 'programmes',
		'with_front' 		 => false,
		),
		'menu_icon'          => 'dashicons-welcome-learn-more',
		'supports'           => array(
			'title',
			'editor',
			'thumbnail',
			'excerpt',
			'custom-fields',
		),
	);

	register_post_type( 'program', $args );
}
add_action( 'init', 'university_register_program_post_type', 5 );

/**
 * Register the hierarchical Program Type taxonomy.
 */
function university_register_program_type_taxonomy() {

	$labels = array(
		'name'          => __( 'Program Types', 'university-theme' ),
		'singular_name' => __( 'Program Type', 'university-theme' ),
		'menu_name'     => __( 'Program Types', 'university-theme' ),
		'all_items'     => __( 'All Program Types', 'university-theme' ),
		'edit_item'     => __( 'Edit Program Type', 'university-theme' ),
		'add_new_item'  => __( 'Add New Program Type', 'university-theme' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => false,
	);

	register_taxonomy( 'program-type', array( 'program' ), $args );
}
add_action( 'init', 'university_register_program_type_taxonomy', 5 );

/**
 * Add custom Program Type routes.
 */
function university_program_type_rewrite_rules() {

    add_rewrite_rule(
        '^programmes/(undergraduate|postgraduate)/?$',
        'index.php?program-type=$matches[1]',
        'top'
    );

}
add_action( 'init', 'university_program_type_rewrite_rules', 30 );
/**
 * Create the required Program Type terms.
 */
function university_create_default_program_types() {

	$default_terms = array(
		'Undergraduate',
		'Postgraduate',
	);

	foreach ( $default_terms as $term_name ) {

		if ( ! term_exists( $term_name, 'program-type' ) ) {
			wp_insert_term( $term_name, 'program-type' );
		}
	}
}
add_action( 'init', 'university_create_default_program_types', 20 );
