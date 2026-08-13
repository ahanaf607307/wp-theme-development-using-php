<?php
/**
 * Template for displaying single blog posts with Login Protection
 *
 * @package AhanafThemePro
 */

get_header();

$gate_title = get_theme_mod( 'ahanaf_gate_title', __( 'Exclusive Member Article', 'ahanaf-theme-pro' ) );
$gate_desc  = get_theme_mod( 'ahanaf_gate_desc', __( 'You are currently viewing a preview of this article. Please log in or create an account to read the full content.', 'ahanaf-theme-pro' ) );
?>

<main class="site-main container">
    <?php while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-container' ); ?>>
            
            <!-- Article Header -->
            <header class="single-post-header">
                <h1 class="single-post-title"><?php the_title(); ?></h1>
                
                <div class="single-post-meta">
                    <span><i class="fa-regular fa-user"></i> <?php the_author(); ?></span>
                    <span><i class="fa-regular fa-calendar"></i> <?php echo get_the_date(); ?></span>
                    <?php if ( has_category() ) : ?>
                        <span><i class="fa-regular fa-folder-open"></i> <?php the_category( ', ' ); ?></span>
                    <?php endif; ?>
                </div>
            </header>

            <!-- Featured Image -->
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="single-post-featured-image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <!-- Content Area (Protected Gate) -->
            <?php if ( is_user_logged_in() ) : ?>
                
                <!-- FULL CONTENT FOR LOGGED-IN USERS -->
                <div class="single-post-content glass-panel">
                    <?php 
                    the_content();
                    
                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . __( 'Pages:', 'ahanaf-theme-pro' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>

                <!-- Post Navigation -->
                <div style="display: flex; justify-content: space-between; margin: 2rem 0;">
                    <div><?php previous_post_link( '%link', '&laquo; %title' ); ?></div>
                    <div><?php next_post_link( '%link', '%title &raquo;' ); ?></div>
                </div>

                <!-- Comments Section -->
                <?php 
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif; 
                ?>

            <?php else : ?>

                <!-- PROTECTED PREVIEW & LOGIN CALLOUT FOR GUESTS -->
                <div class="single-post-content glass-panel" style="position: relative;">
                    <!-- Teaser Excerpt -->
                    <div style="font-size: 1.15rem; font-style: italic; opacity: 0.9; margin-bottom: 2rem;">
                        <?php the_excerpt(); ?>
                    </div>

                    <!-- Lock Banner Overlay -->
                    <div class="protected-content-gate">
                        <div class="gate-icon">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <h2 class="gate-title"><?php echo esc_html( $gate_title ); ?></h2>
                        <p class="gate-desc"><?php echo esc_html( $gate_desc ); ?></p>
                        
                        <div class="gate-actions">
                            <a href="<?php echo esc_url( ahanaf_get_login_url() . '?redirect_to=' . urlencode( get_permalink() ) ); ?>" class="btn btn-primary">
                                <i class="fa-solid fa-right-to-bracket"></i> Log In to Read Article
                            </a>
                            <a href="<?php echo esc_url( ahanaf_get_register_url() ); ?>" class="btn btn-outline">
                                <i class="fa-solid fa-user-plus"></i> Create Account
                            </a>
                        </div>
                    </div>
                </div>

            <?php endif; ?>

        </article>

    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
