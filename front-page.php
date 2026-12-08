<?php
get_header();
?>

<section class="hero-section">
    <div class="container">

        <p class="eyebrow">Welcome to our university</p>

        <h1>Discover Your Future With Us</h1>

        <p class="hero-description">
            Explore our academic programmes and find the right path
            for your future.
        </p>

        <a class="button button-primary"
           href="<?php echo esc_url( home_url( '/programmes/' ) ); ?>">
            Explore Programmes
        </a>

    </div>
</section>

<?php
get_footer();
?>