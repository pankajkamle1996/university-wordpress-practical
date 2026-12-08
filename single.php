<?php
get_header();
?>

<div class="container content-container">

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <article <?php post_class(); ?>>

            <h1><?php the_title(); ?></h1>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="featured-image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; ?>

</div>

<?php
get_footer();
?>