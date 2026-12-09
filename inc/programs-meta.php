
<?php
/**
 * Program custom metadata registration.
 *
 * @package University_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize program content sections.
 *
 * @param mixed $value Submitted metadata.
 * @return array
 */
function university_sanitize_program_sections( $value ) {

	if ( ! is_array( $value ) ) {
		return array();
	}

	$sections = array();

	foreach ( $value as $section ) {

		if ( ! is_array( $section ) ) {
			continue;
		}

		$sections[] = array(
			'title'       => isset( $section['title'] )
				? sanitize_text_field( $section['title'] )
				: '',
			'description' => isset( $section['description'] )
				? wp_kses_post( $section['description'] )
				: '',
			'image'       => isset( $section['image'] )
				? absint( $section['image'] )
				: 0,
		);
	}

	return $sections;
}

/**
 * Check whether the current user can edit program metadata.
 *
 * @param bool   $allowed  Whether access is allowed.
 * @param string $meta_key Metadata key.
 * @param int    $post_id  Post ID.
 * @return bool
 */
function university_program_meta_auth( $allowed, $meta_key, $post_id ) {

	return current_user_can( 'edit_post', $post_id );
}

/**
 * Register Program metadata.
 */
function university_register_program_meta() {

	$meta_fields = array(
		'_program_academic_year' => array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
		),
		'_program_duration' => array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
		),
		'_program_content_sections' => array(
			'type'              => 'array',
			'sanitize_callback' => 'university_sanitize_program_sections',
			'show_in_rest'      => array(
				'schema' => array(
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'title' => array(
								'type' => 'string',
							),
							'description' => array(
								'type' => 'string',
							),
							'image' => array(
								'type' => 'integer',
							),
						),
					),
				),
			),
		),
	);

	foreach ( $meta_fields as $meta_key => $settings ) {

		$args = array(
			'type'              => $settings['type'],
			'single'            => true,
			'show_in_rest'      => isset( $settings['show_in_rest'] )
				? $settings['show_in_rest']
				: true,
			'sanitize_callback' => $settings['sanitize_callback'],
			'auth_callback'     => 'university_program_meta_auth',
		);

		register_post_meta( 'program', $meta_key, $args );
	}
}
add_action( 'init', 'university_register_program_meta', 10 );
