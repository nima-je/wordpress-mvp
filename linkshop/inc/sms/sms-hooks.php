<?php
/**
 * SMS abstraction layer.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generic SMS dispatcher. Replace the wp_remote_post block with actual provider implementation.
 */
function linkshop_send_sms($event, array $data = []) {
    $data = apply_filters('linkshop_sms_payload', $data, $event);

    // Example payload.
    $payload = [
        'event' => $event,
        'phone' => $data['phone'] ?? '',
        'message' => $data['message'] ?? '',
        'meta' => $data,
    ];

    /**
     * Implementation stub: another developer can hook here and send to provider.
     * For now we just log the payload for visibility.
     */
    do_action('linkshop_sms_pre_send', $payload);

    // Placeholder for external REST call.
    // $response = wp_remote_post('https://sms-provider.example.com/api/send', [
    //     'headers' => ['Content-Type' => 'application/json'],
    //     'body'    => wp_json_encode($payload),
    //     'timeout' => 8,
    // ]);

    error_log('Linkshop SMS [' . $event . ']: ' . wp_json_encode($payload));

    do_action('linkshop_sms_sent', $payload);
}

add_action('user_register', function ($user_id) {
    $user = get_userdata($user_id);
    if (!$user) {
        return;
    }
    $phone = get_user_meta($user_id, 'billing_phone', true);
    linkshop_send_sms('user_registered', [
        'phone'   => $phone,
        'message' => sprintf(__('حساب کاربری شما در %s ایجاد شد.', 'linkshop'), get_bloginfo('name')),
        'user_id' => $user_id,
    ]);
});

add_action('woocommerce_new_order', function ($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) {
        return;
    }
    linkshop_send_sms('order_created', [
        'phone'   => $order->get_billing_phone(),
        'order'   => $order_id,
        'message' => sprintf(__('سفارش #%d ثبت شد.', 'linkshop'), $order_id),
    ]);
});

add_action('woocommerce_order_status_changed', function ($order_id, $old_status, $new_status) {
    $order = wc_get_order($order_id);
    if (!$order) {
        return;
    }
    linkshop_send_sms('order_status_changed', [
        'phone'      => $order->get_billing_phone(),
        'order'      => $order_id,
        'old_status' => $old_status,
        'new_status' => $new_status,
        'message'    => sprintf(__('سفارش #%d به وضعیت %s تغییر کرد.', 'linkshop'), $order_id, $new_status),
    ]);
}, 10, 3);

add_action('woocommerce_payment_complete', function ($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) {
        return;
    }
    linkshop_send_sms('payment_successful', [
        'phone'   => $order->get_billing_phone(),
        'order'   => $order_id,
        'message' => sprintf(__('پرداخت سفارش #%d موفق بود.', 'linkshop'), $order_id),
    ]);
});

add_action('woocommerce_low_stock', function ($product) {
    linkshop_send_sms('low_stock', [
        'product' => $product->get_id(),
        'message' => sprintf(__('موجودی محصول %s رو به اتمام است.', 'linkshop'), $product->get_name()),
    ]);
});

add_action('woocommerce_no_stock', function ($product) {
    linkshop_send_sms('out_of_stock', [
        'product' => $product->get_id(),
        'message' => sprintf(__('محصول %s موجود نیست.', 'linkshop'), $product->get_name()),
    ]);
});
