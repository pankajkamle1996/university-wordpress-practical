<?php
get_header();
?>

<section class="container error-page">

    <h1>404 - Page Not Found</h1>

    <p>The page you are looking for could not be found.</p>

    <a class="button button-primary"
       href="<?php echo esc_url( home_url( '/' ) ); ?>">
        Back to Home
    </a>

</section>

<?php
get_footer();
?>