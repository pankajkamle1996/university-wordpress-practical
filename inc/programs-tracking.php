
<?php
/**
 * Program click tracking.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate a reusable tracking attribute.
 */
function program_track_attr( $event, $label, $section, $component ) {

	if ( ! in_array( $event, array( 'link', 'button' ), true ) ) {
		return;
	}

	$tracking_data = array(
		'type'  => 'click',
		'event' => $event,
		$event  => array(
			'label' => sanitize_key( $label ),
		),
		'content_data' => array(
			'sectionName' => sanitize_text_field( $section ),
			'uiComponent' => sanitize_text_field( $component ),
		),
	);

	printf(
		' data-track="%s"',
		esc_attr( wp_json_encode( $tracking_data ) )
	);
}

/**
 * Add tracking attributes to frontend navigation menu links.
 */
function university_track_navigation_links( $atts, $item, $args, $depth ) {

    $label = sanitize_title( $item->title );

    $tracking_data = array(
        'type'  => 'click',
        'event' => 'link',
        'link'  => array(
            'label' => $label,
        ),
        'content_data' => array(
            'sectionName' => 'site-navigation',
            'uiComponent' => 'componentLink',
        ),
    );

    $atts['data-track'] = wp_json_encode( $tracking_data );

    return $atts;
}

add_filter(
    'nav_menu_link_attributes',
    'university_track_navigation_links',
    10,
    4
);

/**
 * Register the tracking REST API endpoint.
 */
function university_register_tracking_route() {

	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => 'POST',
			'callback'            => 'university_save_tracking_event',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'university_register_tracking_route' );

/**
 * Apply a basic rate limit to public tracking requests.
 *
 * The client IP is hashed for the temporary rate-limit key.
 * The IP is never written to the tracking log.
 */
function university_tracking_rate_limit() {

	$ip = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: 'unknown';

	$key = 'program_tracking_' . substr( wp_hash( $ip ), 0, 32 );

	$count = (int) get_transient( $key );

	if ( $count >= 60 ) {
		return new WP_Error(
			'tracking_rate_limit',
			'Too many tracking requests. Please try again later.',
			array( 'status' => 429 )
		);
	}

	set_transient( $key, $count + 1, MINUTE_IN_SECONDS );

	return true;
}

/**
 * Receive and save tracking events.
 */
function university_save_tracking_event( WP_REST_Request $request ) {

	// Reject oversized requests.
	$body = $request->get_body();

	if ( strlen( $body ) > 8192 ) {
		return new WP_Error(
			'tracking_request_too_large',
			'Tracking request is too large.',
			array( 'status' => 413 )
		);
	}

	// Reject malformed JSON.
	$data = json_decode( $body, true );

	if (
		JSON_ERROR_NONE !== json_last_error() ||
		! is_array( $data )
	) {
		return new WP_Error(
			'invalid_tracking_json',
			'Invalid JSON request.',
			array( 'status' => 400 )
		);
	}

	// Validate the payload wrapper.
	if (
		! isset( $data['payload'] ) ||
		! is_array( $data['payload'] )
	) {
		return new WP_Error(
			'invalid_tracking_payload',
			'Tracking payload is missing or invalid.',
			array( 'status' => 400 )
		);
	}

	$payload = $data['payload'];

	// Validate event type and event name.
	if (
		! isset( $payload['type'], $payload['event'] ) ||
		! is_string( $payload['type'] ) ||
		! is_string( $payload['event'] ) ||
		'click' !== $payload['type'] ||
		! in_array( $payload['event'], array( 'link', 'button' ), true )
	) {
		return new WP_Error(
			'invalid_tracking_event',
			'Invalid tracking event.',
			array( 'status' => 400 )
		);
	}

	$event = $payload['event'];

	// Validate the correct link/button structure.
	if (
		! isset( $payload[ $event ] ) ||
		! is_array( $payload[ $event ] ) ||
		! isset( $payload[ $event ]['label'] ) ||
		! is_string( $payload[ $event ]['label'] )
	) {
		return new WP_Error(
			'invalid_tracking_label',
			'Invalid tracking label.',
			array( 'status' => 400 )
		);
	}

	$label = sanitize_key( $payload[ $event ]['label'] );

	if (
		'' === $label ||
		! preg_match( '/^[a-z0-9_-]{1,60}$/', $label )
	) {
		return new WP_Error(
			'invalid_tracking_label',
			'Tracking label is invalid.',
			array( 'status' => 400 )
		);
	}

	// Validate content data.
	if (
		! isset( $payload['content_data'] ) ||
		! is_array( $payload['content_data'] ) ||
		! isset(
			$payload['content_data']['sectionName'],
			$payload['content_data']['uiComponent']
		) ||
		! is_string( $payload['content_data']['sectionName'] ) ||
		! is_string( $payload['content_data']['uiComponent'] )
	) {
		return new WP_Error(
			'invalid_tracking_content',
			'Tracking content data is invalid.',
			array( 'status' => 400 )
		);
	}

	$section = sanitize_text_field(
		$payload['content_data']['sectionName']
	);

	$component = sanitize_text_field(
		$payload['content_data']['uiComponent']
	);

	if (
		'' === $section ||
		'' === $component ||
		strlen( $section ) > 80 ||
		strlen( $component ) > 80
	) {
		return new WP_Error(
			'invalid_tracking_content',
			'Tracking content data is invalid.',
			array( 'status' => 400 )
		);
	}

	// Rebuild the payload to drop all unknown keys.
	$clean_payload = array(
		'type'  => 'click',
		'event' => $event,
		$event  => array(
			'label' => $label,
		),
		'content_data' => array(
			'sectionName' => $section,
			'uiComponent' => $component,
		),
	);

	// Keep only the page path. Do not log query strings or fragments.
	$page_url = '';

	if ( isset( $data['page_url'] ) && is_string( $data['page_url'] ) ) {

		$parsed_url = wp_parse_url( $data['page_url'] );

		if ( is_array( $parsed_url ) && isset( $parsed_url['path'] ) ) {
			$page_url = sanitize_text_field( $parsed_url['path'] );
		}
	}

	if ( strlen( $page_url ) > 2048 ) {
		return new WP_Error(
			'invalid_tracking_url',
			'Page URL is too long.',
			array( 'status' => 400 )
		);
	}

	// Apply rate limiting after basic request validation.
	$rate_limit = university_tracking_rate_limit();

	if ( is_wp_error( $rate_limit ) ) {
		return $rate_limit;
	}

	// Create the uploads/logs directory.
	$upload_dir = wp_upload_dir();

	if ( ! empty( $upload_dir['error'] ) ) {
		return new WP_Error(
			'tracking_directory_error',
			'Unable to access uploads directory.',
			array( 'status' => 500 )
		);
	}

	$log_dir = trailingslashit( $upload_dir['basedir'] ) . 'logs';

	if ( ! wp_mkdir_p( $log_dir ) ) {
		return new WP_Error(
			'tracking_directory_error',
			'Unable to create tracking directory.',
			array( 'status' => 500 )
		);
	}

	// Create an index file to prevent directory listing.
	$index_file = trailingslashit( $log_dir ) . 'index.php';

	if ( ! file_exists( $index_file ) ) {

		$index_result = file_put_contents(
			$index_file,
			"<?php\n// Silence is golden.\n"
		);

		if ( false === $index_result ) {
			return new WP_Error(
				'tracking_protection_error',
				'Unable to create tracking protection file.',
				array( 'status' => 500 )
			);
		}
	}

	// Protect the log directory on Apache 2.4 and older versions.
	$htaccess_file = trailingslashit( $log_dir ) . '.htaccess';

	if ( ! file_exists( $htaccess_file ) ) {

		$htaccess_content =
			"<IfModule mod_authz_core.c>\n" .
			"    Require all denied\n" .
			"</IfModule>\n" .
			"<IfModule !mod_authz_core.c>\n" .
			"    Deny from all\n" .
			"</IfModule>\n";

		$htaccess_result = file_put_contents(
			$htaccess_file,
			$htaccess_content
		);

		if ( false === $htaccess_result ) {
			return new WP_Error(
				'tracking_protection_error',
				'Unable to create log directory protection.',
				array( 'status' => 500 )
			);
		}
	}

	// Required log filename.
	$log_file = trailingslashit( $log_dir ) . 'data-track.log';

	/**
	 * Allow developers to change the tracking log path.
	 */
	$log_file = apply_filters(
		'university_program_tracking_log_path',
		$log_file
	);

	if ( ! is_string( $log_file ) || '' === $log_file ) {
		return new WP_Error(
			'tracking_path_error',
			'Invalid tracking log path.',
			array( 'status' => 500 )
		);
	}

	// Build the JSON Lines entry.
	$entry = array(
		'timestamp' => current_time( 'c', true ),
		'page_url'  => $page_url,
		'payload'   => $clean_payload,
	);

	$line = wp_json_encode( $entry );

	if ( false === $line ) {
		return new WP_Error(
			'tracking_encode_failed',
			'Unable to encode tracking event.',
			array( 'status' => 500 )
		);
	}

	// Append one JSON object per line using an exclusive file lock.
	$result = file_put_contents(
		$log_file,
		$line . PHP_EOL,
		FILE_APPEND | LOCK_EX
	);

	if ( false === $result ) {
		return new WP_Error(
			'tracking_write_failed',
			'Unable to write tracking log.',
			array( 'status' => 500 )
		);
	}

	return rest_ensure_response(
		array(
			'success' => true,
			'message' => 'Tracking event saved.',
		)
	);
}
