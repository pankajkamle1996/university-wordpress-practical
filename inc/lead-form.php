<?php
/**
 * "Register your interest" lead form: options, AJAX handler and Leads post type.
 *
 * @package University_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Who is enquiring.
 *
 * @return array
 */
function university_lead_enquirer_options() {
	return apply_filters(
		'university_lead_enquirer_options',
		array(
			'student'  => __( 'Student', 'university-theme' ),
			'parent'   => __( 'Parent / Guardian', 'university-theme' ),
			'agent'    => __( 'Counsellor / Agent', 'university-theme' ),
			'other'    => __( 'Other', 'university-theme' ),
		)
	);
}

/**
 * Countries and their cities.
 *
 * @return array
 */
function university_lead_locations() {
	return apply_filters(
		'university_lead_locations',
		array(
			'India'      => array( 'Mumbai', 'Delhi NCR', 'Bengaluru', 'Hyderabad', 'Chennai', 'Pune', 'Kolkata', 'Ahmedabad', 'Other' ),
			'UAE'        => array( 'Dubai', 'Abu Dhabi', 'Sharjah', 'Other' ),
			'Nepal'      => array( 'Kathmandu', 'Pokhara', 'Other' ),
			'Sri Lanka'  => array( 'Colombo', 'Kandy', 'Other' ),
			'Bangladesh' => array( 'Dhaka', 'Chittagong', 'Other' ),
			'Other'      => array( 'Other' ),
		)
	);
}

/**
 * Programmes grouped by program-type slug, for the dependent select.
 *
 * @return array
 */
function university_lead_programmes_by_level() {
	$data  = array();
	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) ) {
		return $data;
	}

	foreach ( $terms as $term ) {
		$data[ $term->slug ] = array();
		$posts               = get_posts(
			array(
				'post_type'      => 'program',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
				'tax_query'      => array(
					array(
						'taxonomy' => 'program-type',
						'field'    => 'term_id',
						'terms'    => $term->term_id,
					),
				),
			)
		);
		foreach ( $posts as $post ) {
			$data[ $term->slug ][] = array(
				'id'    => $post->ID,
				'title' => get_the_title( $post ),
			);
		}
	}

	return $data;
}

/**
 * Configuration passed to main.js.
 *
 * @return array
 */
function university_get_lead_form_config() {
	return array(
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
		'nonce'      => wp_create_nonce( 'university_lead' ),
		'programmes' => university_lead_programmes_by_level(),
		'cities'     => university_lead_locations(),
		'i18n'       => array(
			'select'    => __( 'Select an option', 'university-theme' ),
			'required'  => __( 'This field is required.', 'university-theme' ),
			'email'     => __( 'Enter a valid email address.', 'university-theme' ),
			'phone'     => __( 'Enter a valid phone number.', 'university-theme' ),
			'sending'   => __( 'Submitting…', 'university-theme' ),
			'submit'    => __( 'Submit', 'university-theme' ),
			'generic'   => __( 'Something went wrong. Please check the form and try again.', 'university-theme' ),
		),
	);
}

/**
 * Register the (private) Leads post type.
 */
function university_register_lead_post_type() {
	register_post_type(
		'lead',
		array(
			'labels'          => array(
				'name'          => __( 'Leads', 'university-theme' ),
				'singular_name' => __( 'Lead', 'university-theme' ),
				'menu_name'     => __( 'Leads', 'university-theme' ),
				'not_found'     => __( 'No leads yet', 'university-theme' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'university_register_lead_post_type' );

/**
 * Lead meta keys and labels.
 *
 * @return array
 */
function university_lead_meta_labels() {
	return array(
		'_lead_enquiring_as' => __( 'Enquiring as', 'university-theme' ),
		'_lead_level'        => __( 'Level of interest', 'university-theme' ),
		'_lead_programme'    => __( 'Programme of interest', 'university-theme' ),
		'_lead_first_name'   => __( 'First name', 'university-theme' ),
		'_lead_last_name'    => __( 'Last name', 'university-theme' ),
		'_lead_country'      => __( 'Country', 'university-theme' ),
		'_lead_city'         => __( 'City', 'university-theme' ),
		'_lead_phone'        => __( 'Phone', 'university-theme' ),
		'_lead_email'        => __( 'Email', 'university-theme' ),
	);
}

/**
 * Admin list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function university_lead_columns( $columns ) {
	return array(
		'cb'        => $columns['cb'],
		'title'     => __( 'Name', 'university-theme' ),
		'email'     => __( 'Email', 'university-theme' ),
		'phone'     => __( 'Phone', 'university-theme' ),
		'programme' => __( 'Programme', 'university-theme' ),
		'location'  => __( 'Location', 'university-theme' ),
		'date'      => $columns['date'],
	);
}
add_filter( 'manage_lead_posts_columns', 'university_lead_columns' );

/**
 * Admin column output.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function university_lead_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'email':
			echo esc_html( get_post_meta( $post_id, '_lead_email', true ) );
			break;
		case 'phone':
			echo esc_html( get_post_meta( $post_id, '_lead_phone', true ) );
			break;
		case 'programme':
			echo esc_html( get_post_meta( $post_id, '_lead_programme', true ) );
			break;
		case 'location':
			echo esc_html( get_post_meta( $post_id, '_lead_city', true ) . ', ' . get_post_meta( $post_id, '_lead_country', true ) );
			break;
	}
}
add_action( 'manage_lead_posts_custom_column', 'university_lead_column_content', 10, 2 );

/**
 * Read-only details box on the lead screen.
 */
function university_lead_metabox() {
	add_meta_box(
		'university-lead-details',
		__( 'Enquiry details', 'university-theme' ),
		function ( $post ) {
			echo '<table class="widefat striped"><tbody>';
			foreach ( university_lead_meta_labels() as $key => $label ) {
				printf(
					'<tr><th style="width:200px">%s</th><td>%s</td></tr>',
					esc_html( $label ),
					esc_html( get_post_meta( $post->ID, $key, true ) )
				);
			}
			echo '</tbody></table>';
		},
		'lead',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_lead', 'university_lead_metabox' );

/**
 * Handle the lead form submission.
 */
function university_handle_lead_submission() {

	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'university_lead' ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Your session has expired. Please refresh the page and try again.', 'university-theme' ) ),
			403
		);
	}

	// Honeypot: bots fill this in. Pretend success.
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success();
	}

	// Basic rate limit: 5 submissions per 10 minutes per IP.
	$ip_key = 'university_lead_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$count  = (int) get_transient( $ip_key );
	if ( $count >= 5 ) {
		wp_send_json_error(
			array( 'message' => __( 'Too many submissions. Please try again in a few minutes.', 'university-theme' ) ),
			429
		);
	}

	$get = function ( $key ) {
		return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
	};

	$data = array(
		'enquiring_as' => $get( 'enquiring_as' ),
		'level'        => $get( 'level' ),
		'programme'    => absint( $get( 'programme' ) ),
		'first_name'   => $get( 'first_name' ),
		'last_name'    => $get( 'last_name' ),
		'country'      => $get( 'country' ),
		'city'         => $get( 'city' ),
		'phone'        => $get( 'phone' ),
		'email'        => sanitize_email( $get( 'email' ) ),
	);

	$errors    = array();
	$required  = __( 'This field is required.', 'university-theme' );
	$locations = university_lead_locations();
	$levels    = university_lead_programmes_by_level();

	if ( ! isset( university_lead_enquirer_options()[ $data['enquiring_as'] ] ) ) {
		$errors['enquiring_as'] = $required;
	}
	if ( ! isset( $levels[ $data['level'] ] ) ) {
		$errors['level'] = $required;
	}
	if ( isset( $levels[ $data['level'] ] ) && ! empty( $levels[ $data['level'] ] ) ) {
		$ids = wp_list_pluck( $levels[ $data['level'] ], 'id' );
		if ( ! in_array( $data['programme'], $ids, true ) ) {
			$errors['programme'] = $required;
		}
	}
	foreach ( array( 'first_name', 'last_name' ) as $field ) {
		if ( '' === $data[ $field ] || mb_strlen( $data[ $field ] ) > 80 ) {
			$errors[ $field ] = $required;
		}
	}
	if ( ! isset( $locations[ $data['country'] ] ) ) {
		$errors['country'] = $required;
	} elseif ( ! in_array( $data['city'], $locations[ $data['country'] ], true ) ) {
		$errors['city'] = $required;
	}
	if ( ! preg_match( '/^\+?[0-9][0-9\s\-]{6,17}$/', $data['phone'] ) ) {
		$errors['phone'] = __( 'Enter a valid phone number.', 'university-theme' );
	}
	if ( ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'Enter a valid email address.', 'university-theme' );
	}

	if ( $errors ) {
		wp_send_json_error(
			array(
				'message' => __( 'Please check the highlighted fields.', 'university-theme' ),
				'fields'  => $errors,
			),
			422
		);
	}

	$programme_title = $data['programme'] ? get_the_title( $data['programme'] ) : '';
	$level_term      = get_term_by( 'slug', $data['level'], 'program-type' );

	$lead_id = wp_insert_post(
		array(
			'post_type'   => 'lead',
			'post_status' => 'publish',
			'post_title'  => trim( $data['first_name'] . ' ' . $data['last_name'] ),
		),
		true
	);

	if ( is_wp_error( $lead_id ) ) {
		wp_send_json_error(
			array( 'message' => __( 'We could not save your details. Please try again.', 'university-theme' ) ),
			500
		);
	}

	$stored = array(
		'_lead_enquiring_as' => university_lead_enquirer_options()[ $data['enquiring_as'] ],
		'_lead_level'        => $level_term ? $level_term->name : $data['level'],
		'_lead_programme'    => $programme_title,
		'_lead_first_name'   => $data['first_name'],
		'_lead_last_name'    => $data['last_name'],
		'_lead_country'      => $data['country'],
		'_lead_city'         => $data['city'],
		'_lead_phone'        => $data['phone'],
		'_lead_email'        => $data['email'],
	);
	foreach ( $stored as $key => $value ) {
		update_post_meta( $lead_id, $key, $value );
	}

	set_transient( $ip_key, $count + 1, 10 * MINUTE_IN_SECONDS );

	// Notify the site admin.
	$lines = array();
	foreach ( university_lead_meta_labels() as $key => $label ) {
		$lines[] = $label . ': ' . $stored[ $key ];
	}
	wp_mail(
		get_option( 'admin_email' ),
		sprintf(
			/* translators: %s: name. */
			__( 'New interest registration: %s', 'university-theme' ),
			str_replace( array( "\r", "\n" ), ' ', trim( $data['first_name'] . ' ' . $data['last_name'] ) )
		),
		implode( "\n", $lines ),
		array( 'Reply-To: ' . $data['email'] )
	);

	do_action( 'university_lead_submitted', $lead_id, $stored );

	wp_send_json_success();
}
add_action( 'wp_ajax_university_submit_lead', 'university_handle_lead_submission' );
add_action( 'wp_ajax_nopriv_university_submit_lead', 'university_handle_lead_submission' );
