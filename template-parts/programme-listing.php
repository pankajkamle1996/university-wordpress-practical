<?php
/**
 * Banner + programme cards, shared by the Program Type and Programs archives.
 *
 * Expects the main query to hold programmes.
 *
 * @package University_Theme
 */

$term  = is_tax( 'program-type' ) ? get_queried_object() : null;
$title = $term
	? sprintf( /* translators: %s: programme level, e.g. Undergraduate */ __( '%s ', 'university-theme' ), $term->name )
	: __( 'Our Programmes', 'university-theme' );
$intro = ( $term && $term->description )
	? $term->description
	: __( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'university-theme' );
?>

<section class="page-banner">
    <div class="container">
        <h1 class="section-title section-title--center"><?php echo esc_html( $title ); ?></h1>
    </div>
</section>

<section class="programme-list">
    <div class="container">

                <?php
        $current_filter = $term ? $term->slug : 'all';

        $filters = array(
            'all'           => 'All',
            'undergraduate' => 'Undergraduate',
            'postgraduate'  => 'Postgraduate',
        );
        ?>
        <?php if ( is_post_type_archive( 'program' ) || is_tax( 'program-type' ) ) : ?>

        <nav class="programme-filters" aria-label="<?php esc_attr_e( 'Filter programmes', 'university-theme' ); ?>"
            data-wp-interactive="university/programmes"
            data-rest-url="<?php echo esc_url( rest_url( 'wp/v2/program' ) ); ?>">
            <?php foreach ( $filters as $slug => $label ) : ?>
                <a
                    href="<?php echo esc_url(
                        'all' === $slug
                            ? home_url( '/programmes/' )
                            : home_url( '/programmes/' . $slug . '/' )
                    ); ?>"
                    class="programme-filters__button <?php echo $current_filter === $slug ? 'is-active' : ''; ?>"
                    data-wp-context="<?php echo esc_attr( wp_json_encode( array( 'filter' => $slug ) ) ); ?>"
                    data-wp-on--click="actions.filter"
                    <?php program_track_attr(
                        'link',
                        'filter-' . $slug,
                        'programmes-listing',
                        'componentLink'
                    ); ?>
                    <?php echo $current_filter === $slug ? 'aria-current="page"' : ''; ?>
                >
                    <?php echo esc_html( $label ); ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php endif; ?>
        <p class="programme-list__intro"><?php echo esc_html( $intro ); ?></p>

        <?php if ( have_posts() ) : ?>

            <div class="card-grid card-grid--programmes">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article <?php post_class( 'card card--programme' ); ?>>
                            <a
                            class="card__link"
                            href="<?php the_permalink(); ?>"
                            <?php program_track_attr(
                                'link',
                                get_post_field( 'post_name', get_the_ID() ),
                                'programmes-listing',
                                'componentLink'
                            ); ?>>
                            <div class="card__media">
                                <?php
                                if ( has_post_thumbnail() ) {
                                    the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) );
                                }
                                ?>
                            </div>
                            <div class="card__body">
                                <h2 class="card__title"><?php the_title(); ?></h2>
                                <?php
                                    $academic_year = get_post_meta( get_the_ID(), '_program_academic_year', true );
                                    $duration      = get_post_meta( get_the_ID(), '_program_duration', true );
                                    ?>

                                    <p class="card__text">
                                        <?php echo esc_html( $academic_year ? $academic_year : 'Academic year TBA' ); ?>
                                        <span aria-hidden="true"> · </span>
                                        <?php echo esc_html( $duration ? $duration : 'Duration TBA' ); ?>
                                    </p>
                                    <?php if ( has_excerpt() ) : ?>
                                    <p class="card__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p class="programme-list__empty"><?php esc_html_e( 'Programmes will be announced soon.', 'university-theme' ); ?></p>

        <?php endif; ?>

    </div>
</section>
