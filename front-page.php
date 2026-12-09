<?php
/**
 * Home page.
 *
 * @package University_Theme
 */

get_header();

/**
 * Hero slides. Replace via the `university_hero_slides` filter or edit here.
 */
$hero_image = university_image_url( 'hero-mumbai.png' );
$slides     = apply_filters(
    'university_hero_slides',
    array(
        array(
            'image' => $hero_image,
            'title' => __( 'Join the University of Aberdeen in India', 'university-theme' ),
            'text'  => __( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'university-theme' ),
            'url'   => home_url( '/programmes/' ),
        ),
        array(
            'image' => $hero_image,
            'title' => __( 'A Scottish degree, right here in Mumbai', 'university-theme' ),
            'text'  => __( 'Study for a University of Aberdeen qualification and build the skills employers are looking for, without leaving India', 'university-theme' ),
            'url'   => university_program_type_url( 'undergraduate' ),
        ),
        array(
            'image' => $hero_image,
            'title' => __( 'Take the next step in your career', 'university-theme' ),
            'text'  => __( 'Explore our postgraduate programmes and learn from teaching shaped by more than 500 years of academic tradition', 'university-theme' ),
            'url'   => university_program_type_url( 'postgraduate' ),
        ),
    )
);
$total = count( $slides );
?>

<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>

<section class="hero" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Featured', 'university-theme' ); ?>" data-hero>

    <div class="hero__stage">
        <?php foreach ( $slides as $i => $slide ) : ?>
            <div
                class="hero__slide<?php echo 0 === $i ? ' is-active' : ''; ?>"
                role="group"
                aria-roledescription="slide"
                aria-label="<?php echo esc_attr( sprintf( '%d / %d', $i + 1, $total ) ); ?>"
                <?php echo 0 === $i ? '' : 'aria-hidden="true"'; ?>
            >
                <div class="hero__media">
                    <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                </div>
                <div class="hero__caption">
                    <h2 class="hero__title"><?php echo esc_html( $slide['title'] ); ?></h2>
                    <p class="hero__text">
                        <?php echo esc_html( $slide['text'] ); ?>
                        <a class="hero__more" href="<?php echo esc_url( $slide['url'] ); ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
                            <span class="screen-reader-text"><?php esc_html_e( 'Read more', 'university-theme' ); ?></span>
                            <?php echo university_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                        </a>
                    </p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="button" class="hero__arrow hero__arrow--prev" data-hero-prev>
        <span class="screen-reader-text"><?php esc_html_e( 'Previous slide', 'university-theme' ); ?></span>
        <?php echo university_icon( 'chevron-l' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </button>
    <button type="button" class="hero__arrow hero__arrow--next" data-hero-next>
        <span class="screen-reader-text"><?php esc_html_e( 'Next slide', 'university-theme' ); ?></span>
        <?php echo university_icon( 'chevron-r' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </button>

    <div class="hero__dots">
        <?php foreach ( $slides as $i => $slide ) : ?>
            <button
                type="button"
                class="hero__dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
                data-hero-dot="<?php echo esc_attr( $i ); ?>"
                aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Go to slide %d', 'university-theme' ), $i + 1 ) ); ?>"
                <?php echo 0 === $i ? 'aria-current="true"' : ''; ?>
            ></button>
        <?php endforeach; ?>
    </div>

</section>

<section class="careers section-light">
    <div class="container">

        <h2 class="section-title section-title--dark"><?php esc_html_e( 'Careers and Employability', 'university-theme' ); ?></h2>

        <div class="careers__grid">
            <figure class="careers__image">
                <img src="<?php echo esc_url( university_image_url( 'careers.png' ) ); ?>" alt="<?php esc_attr_e( 'Two students chatting outside a historic university building', 'university-theme' ); ?>" width="687" height="385" loading="lazy">
            </figure>

            <div class="careers__body">
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                <a class="button button-primary" 
                    href="<?php echo esc_url( home_url( '/careers/' ) ); ?>"
                    <?php program_track_attr(
                        'link',
                        'careers',
                        'career-overview-section',
                        'componentButton'
                    ); ?> 
                     ><?php esc_html_e( 'See More', 'university-theme' ); ?></a>
            </div>
        </div>

    </div>
</section>

<?php echo  do_shortcode('[university_programmes]');?>;

<?php
get_footer();
