<?php
/**
 * Ahanaf Theme Pro Customizer Integration
 *
 * @package AhanafThemePro
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

function ahanaf_customize_register( $wp_customize ) {

    // 1. Colors Section
    $wp_customize->add_section( 'ahanaf_colors_section', array(
        'title'       => __( 'Theme Colors & Styling', 'ahanaf-theme-pro' ),
        'priority'    => 30,
        'description' => __( 'Customize theme primary, secondary accent, and background colors.', 'ahanaf-theme-pro' ),
    ) );

    // Primary Color
    $wp_customize->add_setting( 'ahanaf_primary_color', array(
        'default'           => '#6366f1',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'ahanaf_primary_color', array(
        'label'    => __( 'Primary Accent Color', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_colors_section',
        'settings' => 'ahanaf_primary_color',
    ) ) );

    // Secondary Color
    $wp_customize->add_setting( 'ahanaf_secondary_color', array(
        'default'           => '#ec4899',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'ahanaf_secondary_color', array(
        'label'    => __( 'Secondary Gradient Accent', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_colors_section',
        'settings' => 'ahanaf_secondary_color',
    ) ) );

    // Background Color
    $wp_customize->add_setting( 'ahanaf_bg_dark', array(
        'default'           => '#0f172a',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'ahanaf_bg_dark', array(
        'label'    => __( 'Dark Background Base Color', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_colors_section',
        'settings' => 'ahanaf_bg_dark',
    ) ) );

    // 2. Hero Section Settings
    $wp_customize->add_section( 'ahanaf_hero_section', array(
        'title'    => __( 'Homepage Hero Banner', 'ahanaf-theme-pro' ),
        'priority' => 35,
    ) );

    $wp_customize->add_setting( 'ahanaf_hero_title', array(
        'default'           => __( 'Welcome to Ahanaf Pro Community', 'ahanaf-theme-pro' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'ahanaf_hero_title', array(
        'label'    => __( 'Hero Title', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_hero_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'ahanaf_hero_subtitle', array(
        'default'           => __( 'Exclusive insights, articles, and updates for our members. Log in or create an account to unlock full reading access.', 'ahanaf-theme-pro' ),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'ahanaf_hero_subtitle', array(
        'label'    => __( 'Hero Subtitle', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_hero_section',
        'type'     => 'textarea',
    ) );

    $wp_customize->add_setting( 'ahanaf_hero_btn_text', array(
        'default'           => __( 'Explore Blog Posts', 'ahanaf-theme-pro' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'ahanaf_hero_btn_text', array(
        'label'    => __( 'Button Text', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_hero_section',
        'type'     => 'text',
    ) );

    // 3. Protected Content Notice
    $wp_customize->add_section( 'ahanaf_access_section', array(
        'title'    => __( 'Content Access & Member Gate', 'ahanaf-theme-pro' ),
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'ahanaf_gate_title', array(
        'default'           => __( 'Exclusive Member Article', 'ahanaf-theme-pro' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'ahanaf_gate_title', array(
        'label'    => __( 'Login Prompt Title for Guests', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_access_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'ahanaf_gate_desc', array(
        'default'           => __( 'You are currently viewing a preview of this article. Please log in or create an account to read the full content.', 'ahanaf-theme-pro' ),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'ahanaf_gate_desc', array(
        'label'    => __( 'Login Prompt Description', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_access_section',
        'type'     => 'textarea',
    ) );

    // 4. Footer Settings
    $wp_customize->add_section( 'ahanaf_footer_section', array(
        'title'    => __( 'Footer & Social Links', 'ahanaf-theme-pro' ),
        'priority' => 45,
    ) );

    $wp_customize->add_setting( 'ahanaf_footer_copyright', array(
        'default'           => __( '© 2026 Ahanaf Theme Pro. All rights reserved.', 'ahanaf-theme-pro' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'ahanaf_footer_copyright', array(
        'label'    => __( 'Footer Copyright Text', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_footer_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'ahanaf_social_facebook', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'ahanaf_social_facebook', array(
        'label'    => __( 'Facebook URL', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_footer_section',
        'type'     => 'url',
    ) );

    $wp_customize->add_setting( 'ahanaf_social_twitter', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'ahanaf_social_twitter', array(
        'label'    => __( 'Twitter / X URL', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_footer_section',
        'type'     => 'url',
    ) );

    $wp_customize->add_setting( 'ahanaf_social_github', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'ahanaf_social_github', array(
        'label'    => __( 'GitHub URL', 'ahanaf-theme-pro' ),
        'section'  => 'ahanaf_footer_section',
        'type'     => 'url',
    ) );

}
add_action( 'customize_register', 'ahanaf_customize_register' );

/**
 * Output dynamic CSS variables from Customizer
 */
function ahanaf_customizer_head_css() {
    $primary_color   = get_theme_mod( 'ahanaf_primary_color', '#6366f1' );
    $secondary_color = get_theme_mod( 'ahanaf_secondary_color', '#ec4899' );
    $bg_dark         = get_theme_mod( 'ahanaf_bg_dark', '#0f172a' );

    ?>
    <style id="ahanaf-customizer-css">
        :root {
            --primary-color: <?php echo esc_html( $primary_color ); ?>;
            --secondary-color: <?php echo esc_html( $secondary_color ); ?>;
            --bg-dark: <?php echo esc_html( $bg_dark ); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'ahanaf_customizer_head_css' );
