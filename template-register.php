<?php
/**
 * Template Name: Custom Register
 *
 * @package AhanafThemePro
 */

// If user is already logged in, redirect to home
if ( is_user_logged_in() ) {
    wp_redirect( home_url() );
    exit;
}

$register_error = ahanaf_process_registration();

get_header();
?>

<main class="site-main container">
    <div class="auth-container">
        <div class="glass-panel">
            <div class="auth-header">
                <div class="gate-icon" style="margin-bottom: 1rem;">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h2>Create an Account</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Join our community to get full access to all articles.</p>
            </div>

            <?php if ( ! empty( $register_error ) ) : ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?php echo wp_kses_post( $register_error ); ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
                <?php wp_nonce_field( 'ahanaf_register_action', 'ahanaf_register_nonce' ); ?>

                <div class="form-group">
                    <label for="username">Choose Username</label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="e.g. johndoe" required value="<?php echo isset($_POST['username']) ? esc_attr($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="name@example.com" required value="<?php echo isset($_POST['email']) ? esc_attr($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 1rem;">
                    <i class="fa-solid fa-user-check"></i> Register Account
                </button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--bg-card-border); font-size: 0.9rem; color: var(--text-muted);">
                Already have an account? 
                <a href="<?php echo esc_url( ahanaf_get_login_url() ); ?>" style="font-weight: 600;">Log in here</a>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
