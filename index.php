<?php
/**
 * Main Template File (Homepage / Blog feed)
 *
 * @package AhanafThemePro
 */

get_header(); 

$hero_title    = get_theme_mod( 'ahanaf_hero_title', __( 'Welcome to Ahanaf Pro Community', 'ahanaf-theme-pro' ) );
$hero_subtitle = get_theme_mod( 'ahanaf_hero_subtitle', __( 'Exclusive insights, articles, and updates for our members. Log in or create an account to unlock full reading access.', 'ahanaf-theme-pro' ) );
$hero_btn_text = get_theme_mod( 'ahanaf_hero_btn_text', __( 'Explore Blog Posts', 'ahanaf-theme-pro' ) );
?>

<main class="site-main">
    <!-- Customizable Hero Banner -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">
                <?php echo esc_html( $hero_title ); ?>
            </h1>
            <p class="hero-subtitle">
                <?php echo esc_html( $hero_subtitle ); ?>
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="#posts-grid" class="btn btn-primary">
                    <i class="fa-solid fa-compass"></i> <?php echo esc_html( $hero_btn_text ); ?>
                </a>
                <?php if ( ! is_user_logged_in() ) : ?>
                    <a href="<?php echo esc_url( ahanaf_get_register_url() ); ?>" class="btn btn-outline">
                        <i class="fa-solid fa-user-plus"></i> Join Now
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Main Content / Posts Grid -->
    <section class="container" id="posts-grid" style="margin-bottom: 4rem;">
        <?php if ( isset( $_GET['registered'] ) && $_GET['registered'] === 'success' ) : ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>Welcome! Your account has been created successfully and you are now logged in. Enjoy full reading access!</span>
            </div>
        <?php endif; ?>

        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
            <h2 style="font-size: 1.8rem; font-weight: 700;">Latest Articles</h2>
            <?php if ( ! is_user_logged_in() ) : ?>
                <span style="font-size: 0.9rem; color: var(--secondary-color); font-weight: 600;">
                    <i class="fa-solid fa-shield-halved"></i> Member-only articles require login
                </span>
            <?php endif; ?>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="posts-grid">
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/content', 'post' ); ?>
                <?php endwhile; ?>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: center;">
                <?php the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( '&laquo; Previous', 'ahanaf-theme-pro' ),
                    'next_text' => __( 'Next &raquo;', 'ahanaf-theme-pro' ),
                ) ); ?>
            </div>

        <?php else : ?>
            <div class="glass-panel" style="text-align: center; padding: 4rem 2rem;">
                <i class="fa-solid fa-folder-open fa-3x" style="color: var(--text-muted); margin-bottom: 1rem;"></i>
                <h3>No Blog Posts Found</h3>
                <p style="color: var(--text-muted);">Check back later or log into the WordPress Admin dashboard to publish your first post!</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php get_footer(); ?>
