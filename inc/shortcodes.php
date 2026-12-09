<?php
/**
 * Shortcodes.
 *
 * [university_programmes]
 *     One card per Program Type (Undergraduate, Postgraduate...), fetched from
 *     the taxonomy. Card image = featured image of the newest programme in that
 *     type. Card text = the term description.
 *
 * [university_programmes type="undergraduate" count="6"]
 *     One card per programme (WP_Query on the "program" post type) in that type.
 *
 * Other attributes: title="" (empty hides the heading), orderby, order.
 *
 * @package University_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Newest programme (with the featured image if possible) in a Program Type.
 *
 * @param int $term_id Term ID.
 * @return WP_Post|null
 */
function university_get_type_cover_programme( $term_id ) {
	$base = array(
		'post_type'      => 'program',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'no_found_rows'  => true,
		'tax_query'      => array(
			array(
				'taxonomy' => 'program-type',
				'field'    => 'term_id',
				'terms'    => $term_id,
			),
		),
	);

	$with_image = get_posts( $base + array( 'meta_key' => '_thumbnail_id' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $with_image ) {
		return $with_image[0];
	}

	$any = get_posts( $base );
	return $any ? $any[0] : null;
}

/**
 * Build the card list for the Program Type mode.
 *
 * @return array
 */
function university_get_type_cards() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'program-type',
			'hide_empty' => false,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	$cards = array();

	foreach ( $terms as $term ) {
		$cover = university_get_type_cover_programme( $term->term_id );
		$image = '';

		if ( $cover && has_post_thumbnail( $cover ) ) {
			$image = get_the_post_thumbnail( $cover, 'large', array( 'loading' => 'lazy' ) );
		}

		$cards[] = array(
			'title' => sprintf( /* translators: %s: type name */ __( '%s ', 'university-theme' ), $term->name ),
			'text'  => $term->description,
			'image' => $image,
			'url'   => home_url( '/programmes/' . $term->slug . '/' ),
		);
	}

	return $cards;
}

/**
 * Build the card list for the programme mode (WP_Query).
 *
 * @param array $atts Shortcode attributes.
 * @return array
 */
function university_get_programme_cards( $atts ) {
	$query = new WP_Query(
		array(
			'post_type'           => 'program',
			'post_status'         => 'publish',
			'posts_per_page'      => (int) $atts['count'],
			'orderby'             => sanitize_key( $atts['orderby'] ),
			'order'               => 'DESC' === strtoupper( $atts['order'] ) ? 'DESC' : 'ASC',
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
			'tax_query'           => array(
				array(
					'taxonomy' => 'program-type',
					'field'    => 'slug',
					'terms'    => array_map( 'sanitize_title', explode( ',', $atts['type'] ) ),
				),
			),
		)
	);

	$cards = array();

	foreach ( $query->posts as $post ) {
		$cards[] = array(
			'title' => get_the_title( $post ),
			'text'  => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
			'image' => has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, 'large', array( 'loading' => 'lazy' ) ) : '',
			'url'   => get_permalink( $post ),
		);
	}

	wp_reset_postdata();

	return $cards;
}

/**
 * Render the programmes section.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function university_programmes_shortcode( $atts ) {

	$atts = shortcode_atts(
		array(
			'title'   => __( 'Our Programmes', 'university-theme' ),
			'type'    => '',
			'count'   => 6,
			'orderby' => 'date',
			'order'   => 'DESC',
		),
		$atts,
		'university_programmes'
	);

	$cards = '' === trim( $atts['type'] )
		? university_get_type_cards()
		: university_get_programme_cards( $atts );
	$tracking_sec_name = '' === trim( $atts['type'] )
		? 'program-type-card-section'
		: 'programs-section';
	if ( empty( $cards ) ) {
		return '';
	}

	ob_start();
	?>
	<section class="programmes section-dark">
		<div class="container">

			<?php if ( '' !== trim( $atts['title'] ) ) : ?>
				<h2 class="section-title section-title--center"><?php echo esc_html( $atts['title'] ); ?></h2>
			<?php endif; ?>

			<div class="card-grid">
				<?php foreach ( $cards as $card ) : ?>
					<article class="card">
						<div class="card__media">
							<?php echo $card['image']; // phpcs:ignore WordPress.Security.EscapeOutput -- core thumbnail markup. ?>
						</div>
						<div class="card__body">
							<h3 class="card__title"><?php echo esc_html( $card['title'] ); ?></h3>
							<?php if ( $card['text'] ) : ?>
								<p class="card__text"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
							<a class="card__more" href="<?php echo esc_url( $card['url'] ); ?>" 
									<?php program_track_attr(
				                        'link',
				                        'see-more',
				                        $tracking_sec_name,
				                        'componentButton'
				                    ); ?> 
								>
								<span><?php esc_html_e( 'See More', 'university-theme' ); ?><span class="screen-reader-text"> <?php echo esc_html( $card['title'] ); ?></span></span>
								<?php echo university_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'university_programmes', 'university_programmes_shortcode' );