<?php
/**
 * Custom admin dashboard page.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_menu_page(
        __('داشبورد لینک‌شاپ', 'linkshop'),
        __('داشبورد لینک‌شاپ', 'linkshop'),
        'manage_woocommerce',
        'linkshop-dashboard',
        'linkshop_render_admin_dashboard',
        'dashicons-store',
        2
    );
});

function linkshop_render_admin_dashboard() {
    if (!current_user_can('manage_woocommerce')) {
        return;
    }
    $orders = wc_get_orders([
        'limit'        => 5,
        'orderby'      => 'date',
        'order'        => 'DESC',
        'return'       => 'objects',
    ]);

    echo '<div class="wrap"><h1>' . esc_html__('داشبورد لینک‌شاپ', 'linkshop') . '</h1>';
    echo '<p>' . esc_html__('مروری سریع بر فروشگاه.', 'linkshop') . '</p>';

    echo '<h2>' . esc_html__('آخرین سفارش‌ها', 'linkshop') . '</h2>';
    echo '<table class="widefat"><thead><tr><th>' . esc_html__('سفارش', 'linkshop') . '</th><th>' . esc_html__('مشتری', 'linkshop') . '</th><th>' . esc_html__('مبلغ', 'linkshop') . '</th><th>' . esc_html__('وضعیت', 'linkshop') . '</th></tr></thead><tbody>';
    foreach ($orders as $order) {
        echo '<tr><td>#' . esc_html($order->get_id()) . '</td><td>' . esc_html($order->get_formatted_billing_full_name()) . '</td><td>' . wp_kses_post($order->get_formatted_order_total()) . '</td><td>' . esc_html(wc_get_order_status_name($order->get_status())) . '</td></tr>';
    }
    echo '</tbody></table>';

    echo '<p><a class="button button-primary" href="' . esc_url(admin_url('edit.php?post_type=product')) . '">' . esc_html__('محصولات', 'linkshop') . '</a> ';
    echo '<a class="button" href="' . esc_url(admin_url('edit.php?post_type=shop_order')) . '">' . esc_html__('سفارش‌ها', 'linkshop') . '</a> ';
    echo '<a class="button" href="' . esc_url(admin_url('admin.php?page=linkshop-analytics')) . '">' . esc_html__('گزارش آنالیتیکس', 'linkshop') . '</a></p>';
    echo '</div>';
}
