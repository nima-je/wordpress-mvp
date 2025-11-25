<?php
/**
 * Licensing module: activates against remote API and stores status.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

const LINKSHOP_LICENSE_OPTION = 'linkshop_license_key';
const LINKSHOP_LICENSE_STATUS = 'linkshop_license_status';

add_action('admin_menu', function () {
    add_menu_page(
        __('مدیریت لایسنس', 'linkshop'),
        __('لایسنس لینک‌شاپ', 'linkshop'),
        'manage_options',
        'linkshop-license',
        'linkshop_render_license_page',
        'dashicons-admin-network',
        55
    );
});

function linkshop_render_license_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    if (isset($_POST['linkshop_license_nonce']) && wp_verify_nonce(wp_unslash($_POST['linkshop_license_nonce']), 'linkshop_save_license')) {
        $key = sanitize_text_field(wp_unslash($_POST['linkshop_license_key'] ?? ''));
        update_option(LINKSHOP_LICENSE_OPTION, $key);
        $status = linkshop_verify_license($key);
        update_option(LINKSHOP_LICENSE_STATUS, $status);
        echo '<div class="updated"><p>' . esc_html__('وضعیت لایسنس به‌روز شد.', 'linkshop') . '</p></div>';
    }

    $current_key    = get_option(LINKSHOP_LICENSE_OPTION, '');
    $current_status = get_option(LINKSHOP_LICENSE_STATUS, __('بررسی نشده', 'linkshop'));

    echo '<div class="wrap"><h1>' . esc_html__('لایسنس لینک‌شاپ', 'linkshop') . '</h1>';
    echo '<form method="post">';
    wp_nonce_field('linkshop_save_license', 'linkshop_license_nonce');
    echo '<table class="form-table"><tr><th>' . esc_html__('کلید لایسنس', 'linkshop') . '</th><td><input type="text" name="linkshop_license_key" class="regular-text" value="' . esc_attr($current_key) . '" /></td></tr>';
    echo '<tr><th>' . esc_html__('وضعیت فعلی', 'linkshop') . '</th><td><strong>' . esc_html($current_status) . '</strong></td></tr></table>';
    echo '<p class="submit"><button type="submit" class="button button-primary">' . esc_html__('فعال‌سازی', 'linkshop') . '</button></p>';
    echo '</form></div>';
}

/**
 * Verify license with remote server. Replace endpoint with real URL.
 */
function linkshop_verify_license($key) {
    if (empty($key)) {
        return __('نامعتبر', 'linkshop');
    }
    $endpoint = 'https://license-server.example.com/api/verify';
    $response = wp_remote_post($endpoint, [
        'timeout' => 10,
        'body'    => [
            'license_key' => $key,
            'site_url'    => home_url(),
        ],
    ]);

    if (is_wp_error($response)) {
        return __('خطا در ارتباط', 'linkshop');
    }

    $code = wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);

    if (200 === $code && !empty($body['status'])) {
        return sanitize_text_field($body['status']);
    }
    return __('نامعتبر', 'linkshop');
}

/**
 * Periodic check hooked into admin_init (cached via transient for performance).
 */
add_action('admin_init', function () {
    $key = get_option(LINKSHOP_LICENSE_OPTION, '');
    if (!$key) {
        return;
    }
    if (get_transient('linkshop_license_checked')) {
        return;
    }
    $status = linkshop_verify_license($key);
    update_option(LINKSHOP_LICENSE_STATUS, $status);
    set_transient('linkshop_license_checked', 1, DAY_IN_SECONDS);

    if ('valid' !== $status) {
        add_action('admin_notices', function () use ($status) {
            echo '<div class="notice notice-error"><p>' . esc_html(sprintf(__('لایسنس معتبر نیست: %s', 'linkshop'), $status)) . '</p></div>';
        });
    }
});
