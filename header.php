<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container navbar">
        <!-- Site Logo / Branding -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <i class="fa-solid fa-layer-group text-primary" style="color: var(--primary-color);"></i>
                <span class="gradient-text"><?php bloginfo( 'name' ); ?></span>
            <?php endif; ?>
        </a>

        <!-- Navigation Links -->
        <nav class="site-navigation">
            <?php
            if ( has_nav_menu( 'primary' ) ) {
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'nav-links',
                    'container'      => false,
                ) );
            } else {
                echo '<ul class="nav-links">
                    <li><a href="' . esc_url( home_url( '/' ) ) . '"><i class="fa-solid fa-house"></i> Home</a></li>
                </ul>';
            }
            ?>
        </nav>

        <!-- User Authentication & Profile Badge -->
        <div class="auth-nav-buttons">
            <?php if ( is_user_logged_in() ) : 
                $current_user = wp_get_current_user();
                $avatar_url   = get_avatar_url( $current_user->ID, array( 'size' => 64 ) );
            ?>
                <div class="user-badge">
                    <img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $current_user->display_name ); ?>" class="user-avatar">
                    <span class="user-name"><?php echo esc_html( $current_user->display_name ); ?></span>
                </div>
                <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="btn btn-outline btn-sm">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </a>
            <?php else : ?>
                <a href="<?php echo esc_url( ahanaf_get_login_url() ); ?>" class="btn btn-outline btn-sm">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </a>
                <a href="<?php echo esc_url( ahanaf_get_register_url() ); ?>" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-user-plus"></i> Register
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
