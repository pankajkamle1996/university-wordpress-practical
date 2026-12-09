<?php
get_header();
?>

<div class="container content-container">

    <h1><?php the_archive_title(); ?></h1>

    <?php if ( have_posts() ) : ?>

        <div class="archive-list">

            <?php
            while ( have_posts() ) :
                the_post();
                ?>

                <article <?php post_class(); ?>>

                    <h2>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <?php the_excerpt(); ?>

                </article>

            <?php endwhile; ?>

        </div>

        <?php the_posts_pagination(); ?>

    <?php else : ?>

        <p>No content found.</p>

    <?php endif; ?>

</div>

<?php
get_footer();
?>