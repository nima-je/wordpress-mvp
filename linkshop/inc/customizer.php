<?php
/**
 * Minimal Customizer settings: logo handled by core; primary color option.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('customize_register', function (\WP_Customize_Manager $wp_customize) {
    $wp_customize->add_section('linkshop_branding', [
        'title'    => __('تنظیمات برند', 'linkshop'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('linkshop_primary_color', [
        'default'           => '#e11b22',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);

    $wp_customize->add_control(new \WP_Customize_Color_Control($wp_customize, 'linkshop_primary_color', [
        'label'   => __('رنگ اصلی', 'linkshop'),
        'section' => 'linkshop_branding',
    ]));
});
