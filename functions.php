<?php
/**
 * Ahanaf Theme Pro functions and definitions
 *
 * @package AhanafThemePro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * 1. Theme Setup
 */
function ahanaf_theme_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 600, 400, true );

    // Custom Logo Support
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Register Navigation Menus
    register_nav_menus( array(
        'primary' => __( 'Primary Header Menu', 'ahanaf-theme-pro' ),
        'footer'  => __( 'Footer Menu', 'ahanaf-theme-pro' ),
    ) );

    // Switch default core markup for search form, comment form, etc. to HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Block editor features
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'ahanaf_theme_setup' );

/**
 * 2. Enqueue Scripts & Styles
 */
function ahanaf_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style( 'ahanaf-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap', array(), null );

    // FontAwesome Icons
    wp_enqueue_style( 'fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

    // Theme Stylesheet
    wp_enqueue_style( 'ahanaf-theme-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Theme Script
    wp_enqueue_script( 'ahanaf-theme-script', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true );

    // Pass AJAX / Auth URLs to JS
    wp_localize_script( 'ahanaf-theme-script', 'ahanafVars', array(
        'ajaxurl'  => admin_url( 'admin-ajax.php' ),
        'siteurl'  => site_url(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'ahanaf_enqueue_assets' );

/**
 * 3. Include Customizer File
 */
require_once get_template_directory() . '/inc/customizer.php';

/**
 * 4. Custom Login Handler
 */
function ahanaf_process_login() {
    if ( isset( $_POST['ahanaf_login_nonce'] ) && wp_verify_nonce( $_POST['ahanaf_login_nonce'], 'ahanaf_login_action' ) ) {
        $creds = array(
            'user_login'    => sanitize_text_field( $_POST['log'] ),
            'user_password' => $_POST['pwd'],
            'remember'      => isset( $_POST['rememberme'] ),
        );

        $user = wp_signon( $creds, is_ssl() );

        if ( is_wp_error( $user ) ) {
            return $user->get_error_message();
        } else {
            // Redirect to home or requested page
            $redirect_to = ! empty( $_POST['redirect_to'] ) ? esc_url_raw( $_POST['redirect_to'] ) : home_url();
            wp_safe_redirect( $redirect_to );
            exit;
        }
    }
    return false;
}

/**
 * 5. Custom Registration Handler
 */
function ahanaf_process_registration() {
    if ( isset( $_POST['ahanaf_register_nonce'] ) && wp_verify_nonce( $_POST['ahanaf_register_nonce'], 'ahanaf_register_action' ) ) {
        $username   = sanitize_user( $_POST['username'] );
        $email      = sanitize_email( $_POST['email'] );
        $password   = $_POST['password'];
        $confirm_pw = $_POST['confirm_password'];

        $errors = new WP_Error();

        if ( empty( $username ) || empty( $email ) || empty( $password ) ) {
            $errors->add( 'empty_fields', __( 'Please fill in all required fields.', 'ahanaf-theme-pro' ) );
        }

        if ( username_exists( $username ) ) {
            $errors->add( 'username_exists', __( 'That username is already taken.', 'ahanaf-theme-pro' ) );
        }

        if ( ! is_email( $email ) ) {
            $errors->add( 'invalid_email', __( 'Please enter a valid email address.', 'ahanaf-theme-pro' ) );
        }

        if ( email_exists( $email ) ) {
            $errors->add( 'email_exists', __( 'That email address is already registered.', 'ahanaf-theme-pro' ) );
        }

        if ( $password !== $confirm_pw ) {
            $errors->add( 'password_mismatch', __( 'Passwords do not match.', 'ahanaf-theme-pro' ) );
        }

        if ( empty( $errors->get_error_codes() ) ) {
            $user_id = wp_create_user( $username, $password, $email );
            if ( ! is_wp_error( $user_id ) ) {
                // Automatically log in the user after registration
                wp_set_current_user( $user_id );
                wp_set_auth_cookie( $user_id );

                wp_safe_redirect( home_url( '?registered=success' ) );
                exit;
            } else {
                return $user_id->get_error_message();
            }
        } else {
            return $errors->get_error_message();
        }
    }
    return false;
}

/**
 * Helper to get custom Login page link or fallback to wp-login
 */
function ahanaf_get_login_url() {
    $pages = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'template-login.php',
    ) );

    if ( ! empty( $pages ) ) {
        return get_permalink( $pages[0]->ID );
    }

    $page_by_path = get_page_by_path( 'login' );
    if ( $page_by_path ) {
        return get_permalink( $page_by_path->ID );
    }

    return wp_login_url();
}

/**
 * Helper to get custom Register page link or fallback to wp-login
 */
function ahanaf_get_register_url() {
    $pages = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'template-register.php',
    ) );

    if ( ! empty( $pages ) ) {
        return get_permalink( $pages[0]->ID );
    }

    $page_by_path = get_page_by_path( 'register' );
    if ( $page_by_path ) {
        return get_permalink( $page_by_path->ID );
    }

    return wp_registration_url();
}

/**
 * 6. Shortcodes for embedding Login & Register forms anywhere
 */

// Login Form Shortcode: [ahanaf_login_form]
function ahanaf_login_form_shortcode() {
    if ( is_user_logged_in() ) {
        return '<div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> You are already logged in as <strong>' . esc_html( wp_get_current_user()->display_name ) . '</strong>. <a href="' . esc_url( wp_logout_url( home_url() ) ) . '">Log out</a></div>';
    }

    $login_error = ahanaf_process_login();

    ob_start();
    ?>
    <div class="auth-container" style="margin: 2rem auto;">
        <div class="glass-panel">
            <div class="auth-header">
                <h2>Welcome Back</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Log in to access your account.</p>
            </div>

            <?php if ( ! empty( $login_error ) ) : ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?php echo wp_kses_post( $login_error ); ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <?php wp_nonce_field( 'ahanaf_login_action', 'ahanaf_login_nonce' ); ?>

                <div class="form-group">
                    <label for="log_sc">Username or Email Address</label>
                    <input type="text" name="log" id="log_sc" class="form-control" placeholder="username or email" required>
                </div>

                <div class="form-group">
                    <label for="pwd_sc">Password</label>
                    <input type="password" name="pwd" id="pwd_sc" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label style="cursor: pointer; font-weight: normal;">
                        <input type="checkbox" name="rememberme" value="forever"> Remember Me
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-right-to-bracket"></i> Log In
                </button>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'ahanaf_login_form', 'ahanaf_login_form_shortcode' );

// Register Form Shortcode: [ahanaf_register_form]
function ahanaf_register_form_shortcode() {
    if ( is_user_logged_in() ) {
        return '<div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> You are already logged in as <strong>' . esc_html( wp_get_current_user()->display_name ) . '</strong>.</div>';
    }

    $register_error = ahanaf_process_registration();

    ob_start();
    ?>
    <div class="auth-container" style="margin: 2rem auto;">
        <div class="glass-panel">
            <div class="auth-header">
                <h2>Create Account</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Join us to read full articles.</p>
            </div>

            <?php if ( ! empty( $register_error ) ) : ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?php echo wp_kses_post( $register_error ); ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <?php wp_nonce_field( 'ahanaf_register_action', 'ahanaf_register_nonce' ); ?>

                <div class="form-group">
                    <label for="reg_user">Username</label>
                    <input type="text" name="username" id="reg_user" class="form-control" placeholder="username" required>
                </div>

                <div class="form-group">
                    <label for="reg_email">Email Address</label>
                    <input type="email" name="email" id="reg_email" class="form-control" placeholder="email@example.com" required>
                </div>

                <div class="form-group">
                    <label for="reg_pass">Password</label>
                    <input type="password" name="password" id="reg_pass" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label for="reg_confirm">Confirm Password</label>
                    <input type="password" name="confirm_password" id="reg_confirm" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-user-plus"></i> Register
                </button>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'ahanaf_register_form', 'ahanaf_register_form_shortcode' );


