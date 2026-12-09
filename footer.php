</main>

<footer class="site-footer">

    <div class="footer-main">
        <div class="container footer-container">

            <div class="footer-info">
                <div class="footer-logo"><?php university_the_logo(); ?></div>

                <address class="footer-address">
                    
                   The University of Aberdeen <br>India Location,<br>Mumbai
                </address>

                <?php
               
                
                    ?>
                    <p class="footer-tel">
                        
                    </p>
              

                <nav class="footer-links" aria-label="<?php esc_attr_e( 'Footer navigation', 'university-theme' ); ?>">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'fallback_cb'    => 'university_footer_menu_fallback',
                        )
                    );
                    ?>
                </nav>
            </div>

            <div class="footer-social">
                <h2 class="footer-social__title"><?php esc_html_e( 'Connect With Us', 'university-theme' ); ?></h2>
                <ul class="social-list">
                    <?php
                    $socials = array(
                        'x_url'     => array( 'x', __( 'X (Twitter)', 'university-theme' ) ),
                        'instagram' => array( 'instagram', __( 'Instagram', 'university-theme' ) ),
                        'linkedin'  => array( 'linkedin', __( 'LinkedIn', 'university-theme' ) ),
                    );
                    foreach ( $socials as $key => $social ) :
                        
                        ?>
                        <li>
                            <a href="#0" aria-label="<?php echo esc_attr( $social[1] ); ?>" target="_blank" rel="noopener noreferrer">
                                <?php echo university_icon( $social[0] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </div>
    </div>

    <div class="footer-legal">
        <div class="container">
            <nav class="legal-links" aria-label="<?php esc_attr_e( 'Legal', 'university-theme' ); ?>">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'legal',
                        'container'      => false,
                        'fallback_cb'    => 'university_legal_menu_fallback',
                    )
                );
                ?>
            </nav>
            <p class="copyright">© University of Aberdeen</p>
        </div>
    </div>

</footer>

<?php get_template_part( 'template-parts/lead-modal' ); ?>

<?php wp_footer(); ?>

</body>
</html>
