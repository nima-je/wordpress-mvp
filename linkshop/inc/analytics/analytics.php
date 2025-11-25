<?php
/**
 * Internal analytics module: tracks visits, orders, UTM sources.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

const LINKSHOP_ANALYTICS_TABLE = 'linkshop_events';
const LINKSHOP_ANALYTICS_SALES = 'linkshop_sales';

add_action('after_switch_theme', 'linkshop_analytics_create_tables');

function linkshop_analytics_create_tables() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();

    $events_table = $wpdb->prefix . LINKSHOP_ANALYTICS_TABLE;
    $sales_table  = $wpdb->prefix . LINKSHOP_ANALYTICS_SALES;

    $sql_events = "CREATE TABLE {$events_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        type varchar(40) NOT NULL,
        object_id bigint(20) unsigned DEFAULT NULL,
        session_id varchar(64) DEFAULT NULL,
        user_id bigint(20) unsigned DEFAULT NULL,
        utm_source varchar(100) DEFAULT NULL,
        utm_medium varchar(100) DEFAULT NULL,
        utm_campaign varchar(100) DEFAULT NULL,
        meta longtext NULL,
        created_at datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY type (type),
        KEY created_at (created_at),
        KEY session_id (session_id)
    ) {$charset_collate};";

    $sql_sales = "CREATE TABLE {$sales_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        order_id bigint(20) unsigned NOT NULL,
        total decimal(18,2) NOT NULL DEFAULT 0,
        items int(11) NOT NULL DEFAULT 0,
        customer_id bigint(20) unsigned DEFAULT NULL,
        created_at datetime NOT NULL,
        utm_source varchar(100) DEFAULT NULL,
        utm_medium varchar(100) DEFAULT NULL,
        utm_campaign varchar(100) DEFAULT NULL,
        PRIMARY KEY (id),
        KEY order_id (order_id)
    ) {$charset_collate};";

    dbDelta($sql_events);
    dbDelta($sql_sales);
}

/**
 * Ensure persistent session id for visit tracking.
 */
function linkshop_get_session_id() {
    if (!empty($_COOKIE['linkshop_session'])) {
        return sanitize_text_field(wp_unslash($_COOKIE['linkshop_session']));
    }
    $session = wp_generate_password(24, false, false);
    setcookie('linkshop_session', $session, time() + DAY_IN_SECONDS * 30, COOKIEPATH, COOKIE_DOMAIN);
    return $session;
}

/**
 * Capture UTM params on first visit.
 */
function linkshop_capture_utm() {
    $utm = [];
    foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $key) {
        if (!empty($_GET[$key])) {
            $utm[$key] = sanitize_text_field(wp_unslash($_GET[$key]));
            setcookie('linkshop_' . $key, $utm[$key], time() + DAY_IN_SECONDS * 30, COOKIEPATH, COOKIE_DOMAIN);
        }
    }
    return $utm;
}
add_action('init', 'linkshop_capture_utm');

function linkshop_get_utm_from_cookies() {
    $data = [];
    foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $key) {
        if (!empty($_COOKIE['linkshop_' . $key])) {
            $data[$key] = sanitize_text_field(wp_unslash($_COOKIE['linkshop_' . $key]));
        }
    }
    return $data;
}

/**
 * Record an analytics event.
 */
function linkshop_record_event($type, $object_id = null, array $meta = []) {
    if (is_admin()) {
        return;
    }
    global $wpdb;
    $table = $wpdb->prefix . LINKSHOP_ANALYTICS_TABLE;
    $session = linkshop_get_session_id();
    $utm = linkshop_get_utm_from_cookies();

    $wpdb->insert($table, [
        'type'         => sanitize_text_field($type),
        'object_id'    => $object_id ? absint($object_id) : null,
        'session_id'   => $session,
        'user_id'      => get_current_user_id() ?: null,
        'utm_source'   => $utm['utm_source'] ?? null,
        'utm_medium'   => $utm['utm_medium'] ?? null,
        'utm_campaign' => $utm['utm_campaign'] ?? null,
        'meta'         => !empty($meta) ? wp_json_encode($meta) : null,
        'created_at'   => current_time('mysql'),
    ]);
}

add_action('template_redirect', function () {
    if (is_admin() || wp_doing_ajax()) {
        return;
    }
    // Register a page visit per request (simple approach).
    linkshop_record_event('visit', get_queried_object_id());
});

add_action('woocommerce_before_single_product', function () {
    global $product;
    if ($product instanceof WC_Product) {
        linkshop_record_event('product_view', $product->get_id());
    }
});

add_action('woocommerce_thankyou', function ($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) {
        return;
    }
    global $wpdb;
    $table = $wpdb->prefix . LINKSHOP_ANALYTICS_SALES;
    $utm   = linkshop_get_utm_from_cookies();

    $wpdb->insert($table, [
        'order_id'     => $order_id,
        'total'        => $order->get_total(),
        'items'        => $order->get_item_count(),
        'customer_id'  => $order->get_customer_id(),
        'utm_source'   => $utm['utm_source'] ?? null,
        'utm_medium'   => $utm['utm_medium'] ?? null,
        'utm_campaign' => $utm['utm_campaign'] ?? null,
        'created_at'   => current_time('mysql'),
    ]);
});

/**
 * Admin analytics page (simple HTML table representation).
 */
add_action('admin_menu', function () {
    add_menu_page(
        __('آنالیتیکس لینک‌شاپ', 'linkshop'),
        __('آنالیتیکس لینک‌شاپ', 'linkshop'),
        'manage_options',
        'linkshop-analytics',
        'linkshop_render_analytics_page',
        'dashicons-chart-pie',
        56
    );
});

function linkshop_render_analytics_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    global $wpdb;
    $events_table = $wpdb->prefix . LINKSHOP_ANALYTICS_TABLE;
    $sales_table  = $wpdb->prefix . LINKSHOP_ANALYTICS_SALES;

    $visit_today = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$events_table} WHERE type=%s AND DATE(created_at)=CURDATE()", 'visit'));
    $orders_today = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$sales_table} WHERE DATE(created_at)=CURDATE()");
    $sales_month = (float) $wpdb->get_var("SELECT SUM(total) FROM {$sales_table} WHERE MONTH(created_at)=MONTH(CURDATE())");

    $top_products = $wpdb->get_results("SELECT object_id, COUNT(*) as views FROM {$events_table} WHERE type='product_view' GROUP BY object_id ORDER BY views DESC LIMIT 5");

    echo '<div class="wrap"><h1>' . esc_html__('آنالیتیکس لینک‌شاپ', 'linkshop') . '</h1>';
    echo '<div class="linkshop-analytics-stats">';
    echo '<p>' . sprintf(__('بازدید امروز: %d', 'linkshop'), $visit_today) . '</p>';
    echo '<p>' . sprintf(__('تعداد سفارش امروز: %d', 'linkshop'), $orders_today) . '</p>';
    echo '<p>' . sprintf(__('فروش ماه جاری: %s', 'linkshop'), wc_price($sales_month)) . '</p>';
    echo '</div>';

    echo '<h2>' . esc_html__('پربازدیدترین محصولات', 'linkshop') . '</h2><table class="widefat"><thead><tr><th>' . esc_html__('محصول', 'linkshop') . '</th><th>' . esc_html__('بازدید', 'linkshop') . '</th></tr></thead><tbody>';
    if ($top_products) {
        foreach ($top_products as $row) {
            $title = get_the_title($row->object_id);
            echo '<tr><td>' . esc_html($title) . '</td><td>' . esc_html($row->views) . '</td></tr>';
        }
    } else {
        echo '<tr><td colspan="2">' . esc_html__('داده‌ای وجود ندارد.', 'linkshop') . '</td></tr>';
    }
    echo '</tbody></table>';
    echo '</div>';
}
