<?php
/**
 * WooCommerce tweaks and template helpers.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

// Ensure WooCommerce wrapper classes align with theme layout.
add_filter('woocommerce_output_related_products_args', function ($args) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
});

add_filter('woocommerce_product_thumbnails_columns', function () {
    return 4;
});

// Breadcrumb wrapper to integrate with theme container.
add_filter('woocommerce_breadcrumb_defaults', function ($defaults) {
    $defaults['delimiter']   = '›';
    $defaults['wrap_before'] = '<nav class="linkshop-breadcrumb" aria-label="مسیر">';
    $defaults['wrap_after']  = '</nav>';
    return $defaults;
});

// Catalog ordering defaults similar to Digikala style.
add_filter('woocommerce_catalog_orderby', function ($options) {
    $options['date']        = __('جدیدترین', 'linkshop');
    $options['popularity']  = __('پرفروش‌ترین', 'linkshop');
    $options['rating']      = __('بیشترین امتیاز', 'linkshop');
    $options['price']       = __('ارزان‌ترین', 'linkshop');
    $options['price-desc']  = __('گران‌ترین', 'linkshop');
    return $options;
});

// Add flash sale countdown attribute on product if sale end available.
add_filter('woocommerce_get_price_html', function ($price_html, $product) {
    if ($product instanceof WC_Product && $product->is_on_sale()) {
        $date_on_sale_to = $product->get_date_on_sale_to();
        if ($date_on_sale_to) {
            $timestamp = $date_on_sale_to->getTimestamp();
            $price_html .= '<div class="linkshop-countdown" data-linkshop-countdown="' . esc_attr($timestamp) . '"></div>';
        }
    }
    return $price_html;
}, 10, 2);

// Native lazy loading fallback where missing.
add_filter('wp_get_attachment_image_attributes', function ($attr) {
    if (empty($attr['loading'])) {
        $attr['loading'] = 'lazy';
    }
    return $attr;
});
