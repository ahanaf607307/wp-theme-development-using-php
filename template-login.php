<?php
/**
 * Template Name: Custom Login
 *
 * @package AhanafThemePro
 */

// If user is already logged in, redirect to home
if ( is_user_logged_in() ) {
    wp_redirect( home_url() );
    exit;
}

$login_error = ahanaf_process_login();

get_header();
?>

<main class="site-main container">
    <div class="auth-container">
        <div class="glass-panel">
            <div class="auth-header">
                <div class="gate-icon" style="margin-bottom: 1rem;">
                    <i class="fa-solid fa-right-to-bracket"></i>
                </div>
                <h2>Welcome Back</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Log in to access full articles and exclusive content.</p>
            </div>

            <?php if ( ! empty( $login_error ) ) : ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?php echo wp_kses_post( $login_error ); ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
                <?php wp_nonce_field( 'ahanaf_login_action', 'ahanaf_login_nonce' ); ?>
                
                <?php if ( isset( $_GET['redirect_to'] ) ) : ?>
                    <input type="hidden" name="redirect_to" value="<?php echo esc_attr( $_GET['redirect_to'] ); ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="log">Username or Email Address</label>
                    <input type="text" name="log" id="log" class="form-control" placeholder="enter your username or email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="pwd">Password</label>
                    <input type="password" name="pwd" id="pwd" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: normal;">
                        <input type="checkbox" name="rememberme" value="forever"> Remember Me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 1rem;">
                    <i class="fa-solid fa-right-to-bracket"></i> Log In
                </button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--bg-card-border); font-size: 0.9rem; color: var(--text-muted);">
                Don't have an account? 
                <a href="<?php echo esc_url( ahanaf_get_register_url() ); ?>" style="font-weight: 600;">Register here</a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
