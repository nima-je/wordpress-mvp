<?php
/**
 * Theme setup: assets, supports, menus.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', function () {
    load_theme_textdomain('linkshop', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('woocommerce');
    add_theme_support('custom-logo', [
        'height'      => 64,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    register_nav_menus([
        'primary' => __('منوی اصلی', 'linkshop'),
        'footer'  => __('منوی فوتر', 'linkshop'),
    ]);
});

add_action('wp_enqueue_scripts', function () {
    $version = wp_get_theme()->get('Version');

    // Main stylesheet.
    wp_enqueue_style('linkshop-theme', get_template_directory_uri() . '/assets/css/theme.css', [], $version);

    // Inject primary color CSS custom property.
    $primary = esc_attr(linkshop_primary_color());
    $inline  = ":root { --linkshop-primary: {$primary}; }";
    wp_add_inline_style('linkshop-theme', $inline);

    // RTL support: WordPress handles rtl.css automatically if present. Our base is RTL.

    // Scripts.
    wp_enqueue_script('linkshop-theme', get_template_directory_uri() . '/assets/js/theme.js', [], $version, true);
    wp_script_add_data('linkshop-theme', 'defer', true);
});

add_filter('body_class', function ($classes) {
    $classes[] = 'linkshop-theme';
    $classes[] = 'rtl';
    return $classes;
});

add_action('after_switch_theme', function () {
    // Placeholders for any activation tasks (DB tables created elsewhere).
});
