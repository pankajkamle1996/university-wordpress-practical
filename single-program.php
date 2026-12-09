<?php
/**
 * Single programme.
 *
 * @package University_Theme
 */

get_header();

while ( have_posts() ) :
	the_post();

	$year     = get_post_meta( get_the_ID(), '_program_academic_year', true );
	$duration = get_post_meta( get_the_ID(), '_program_duration', true );
	$sections = get_post_meta( get_the_ID(), '_program_content_sections', true );
	$sections = is_array( $sections ) ? $sections : array();
	$terms    = get_the_terms( get_the_ID(), 'program-type' );
	$level    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	?>

    <section class="page-banner">
        <div class="container">
            <h1 class="section-title section-title--center"><?php the_title(); ?></h1>
        </div>
    </section>

    <article class="programme-single">
        <div class="container programme-single__container">
            <h3 class="programme-facts"><?php echo $level ? '' . esc_attr( $level->name ) . '' : ''; ?></h3>
            <?php if ( $year || $duration ) : ?>
                <dl class="programme-facts">
                    <?php if ( $year ) : ?>
                        <div><dt><?php esc_html_e( 'Academic year', 'university-theme' ); ?></dt><dd><?php echo esc_html( $year ); ?></dd></div>
                    <?php endif; ?>
                    <?php if ( $duration ) : ?>
                        <div><dt><?php esc_html_e( 'Duration', 'university-theme' ); ?></dt><dd><?php echo esc_html( $duration ); ?></dd></div>
                    <?php endif; ?>
                </dl>
            <?php endif; ?>

            <div class="entry-content"><?php the_content(); ?></div>

            <?php foreach ( $sections as $section ) : ?>
                <section class="programme-section">
                    <?php if ( ! empty( $section['image'] ) ) : ?>
                        <div class="programme-section__image"><?php echo wp_get_attachment_image( (int) $section['image'], 'large' ); ?></div>
                    <?php endif; ?>
                    <div class="programme-section__body">
                        <?php if ( ! empty( $section['title'] ) ) : ?>
                            <h2><?php echo esc_html( $section['title'] ); ?></h2>
                        <?php endif; ?>
                        <?php echo wp_kses_post( wpautop( $section['description'] ) ); ?>
                    </div>
                </section>
            <?php endforeach; ?>

            <p class="programme-single__cta">
                <button type="button" class="button button-primary" data-open-lead
                    <?php echo $level ? 'data-level="' . esc_attr( $level->slug ) . '"' : ''; ?>
                    data-programme="<?php echo esc_attr( get_the_ID() ); ?>">
                    <?php esc_html_e( 'Apply Now', 'university-theme' ); ?>
                </button>
            </p>

        </div>
    </article>

<?php endwhile;

get_footer();
