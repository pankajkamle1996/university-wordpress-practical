</main>

<footer class="site-footer">

    <div class="container footer-container">

        <p>
            &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
            <?php bloginfo( 'name' ); ?>.
            All rights reserved.
        </p>

        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'footer',
                'container'      => 'nav',
                'container_aria_label' => 'Footer navigation',
                'fallback_cb'    => false,
            )
        );
        ?>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>