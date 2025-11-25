<?php
/**
 * Header template.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php do_action('linkshop_head_meta'); // Developers can inject GA/Search Console meta. ?>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="header">
    <div class="container header__inner">
        <div class="header__logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    bloginfo('name');
                }
                ?>
            </a>
        </div>
        <div class="header__search">
            <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="screen-reader-text" for="s"><?php esc_html_e('جستجو', 'linkshop'); ?></label>
                <input type="search" name="s" id="s" placeholder="<?php esc_attr_e('جستجوی محصول...', 'linkshop'); ?>" value="<?php echo get_search_query(); ?>">
                <input type="hidden" name="post_type" value="product" />
            </form>
        </div>
        <div class="header__menu">
            <?php wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'header-nav',
            ]); ?>
        </div>
        <div class="header__icons">
            <a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#'); ?>" class="header__cart" aria-label="<?php esc_attr_e('سبد خرید', 'linkshop'); ?>">
                🛒
                <span class="count"><?php echo esc_html(WC()->cart ? WC()->cart->get_cart_contents_count() : 0); ?></span>
            </a>
            <a href="<?php echo esc_url(function_exists('get_option') ? get_permalink(get_option('woocommerce_myaccount_page_id')) : '#' ); ?>" aria-label="<?php esc_attr_e('حساب کاربری', 'linkshop'); ?>">👤</a>
            <a href="#" data-toggle="offcanvas" class="header__menu-toggle" aria-label="<?php esc_attr_e('منوی موبایل', 'linkshop'); ?>">☰</a>
        </div>
    </div>
    <div class="offcanvas">
        <?php wp_nav_menu([
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'offcanvas-nav',
        ]); ?>
    </div>
</header>
<div id="content" class="site-content">
