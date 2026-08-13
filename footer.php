<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-brand">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo">
                    <span class="gradient-text"><?php bloginfo( 'name' ); ?></span>
                </a>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">
                    <?php bloginfo( 'description' ); ?>
                </p>
            </div>

            <!-- Social Links configured via WP Customizer -->
            <div class="footer-socials">
                <?php 
                $facebook = get_theme_mod( 'ahanaf_social_facebook', '#' );
                $twitter  = get_theme_mod( 'ahanaf_social_twitter', '#' );
                $github   = get_theme_mod( 'ahanaf_social_github', '#' );
                ?>
                <?php if ( $facebook ) : ?>
                    <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <?php endif; ?>
                <?php if ( $twitter ) : ?>
                    <a href="<?php echo esc_url( $twitter ); ?>" target="_blank" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                <?php endif; ?>
                <?php if ( $github ) : ?>
                    <a href="<?php echo esc_url( $github ); ?>" target="_blank" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-bottom">
            <p><?php echo esc_html( get_theme_mod( 'ahanaf_footer_copyright', '© 2026 Ahanaf Theme Pro. All rights reserved.' ) ); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
