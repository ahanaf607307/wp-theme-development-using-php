<?php
/**
 * Default Page Template
 *
 * @package AhanafThemePro
 */

get_header();
?>

<main class="site-main container" style="margin-top: 3rem; margin-bottom: 4rem;">
    <?php while ( have_posts() ) : the_post(); ?>
        
        <article id="post-<?php the_ID(); ?>" <?php post_class( 'glass-panel' ); ?>>
            <header style="margin-bottom: 2rem; border-bottom: 1px solid var(--bg-card-border); padding-bottom: 1rem;">
                <h1 style="font-size: 2.25rem; font-weight: 800;"><?php the_title(); ?></h1>
            </header>

            <div class="page-content" style="line-height: 1.8; color: #e2e8f0;">
                <?php 
                the_content();
                
                wp_link_pages( array(
                    'before' => '<div class="page-links">' . __( 'Pages:', 'ahanaf-theme-pro' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>
        </article>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
