<?php
/**
 * Minimal PDF invoice/packing slip generator.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('woocommerce_my_account_my_orders_actions', function ($actions, $order) {
    $actions['linkshop_invoice'] = [
        'url'  => wp_nonce_url(add_query_arg('linkshop_invoice', $order->get_id(), home_url('/')), 'linkshop_invoice_' . $order->get_id()),
        'name' => __('دانلود فاکتور', 'linkshop'),
    ];
    return $actions;
}, 10, 2);

add_action('init', function () {
    if (isset($_GET['linkshop_invoice']) && isset($_GET['_wpnonce'])) {
        $order_id = absint($_GET['linkshop_invoice']);
        if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'linkshop_invoice_' . $order_id)) {
            wp_die(__('درخواست نامعتبر است.', 'linkshop'));
        }
        linkshop_render_invoice($order_id);
        exit;
    }
});

/**
 * Render invoice as downloadable HTML/PDF.
 * Replace the HTML-to-PDF step with DOMPDF/MPDF if available.
 */
function linkshop_render_invoice($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die(__('سفارش یافت نشد.', 'linkshop'));
    }

    $html  = '<html><head><meta charset="utf-8"><style>body{font-family:Tahoma,sans-serif;direction:rtl;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #ccc;padding:8px;text-align:right;} h1{margin:0 0 12px;} </style></head><body>';
    $html .= '<h1>' . esc_html__('فاکتور سفارش', 'linkshop') . ' #' . esc_html($order->get_order_number()) . '</h1>';
    $html .= '<p>' . esc_html__('تاریخ:', 'linkshop') . ' ' . esc_html(wc_format_datetime($order->get_date_created())) . '</p>';
    $html .= '<p>' . esc_html__('نام مشتری:', 'linkshop') . ' ' . esc_html($order->get_formatted_billing_full_name()) . '</p>';
    $html .= '<p>' . esc_html__('آدرس:', 'linkshop') . ' ' . esc_html($order->get_formatted_billing_address()) . '</p>';

    $html .= '<table><thead><tr><th>' . esc_html__('محصول', 'linkshop') . '</th><th>' . esc_html__('تعداد', 'linkshop') . '</th><th>' . esc_html__('قیمت', 'linkshop') . '</th></tr></thead><tbody>';
    foreach ($order->get_items() as $item) {
        $html .= '<tr><td>' . esc_html($item->get_name()) . '</td><td>' . esc_html($item->get_quantity()) . '</td><td>' . wp_kses_post($order->get_formatted_line_subtotal($item)) . '</td></tr>';
    }
    $html .= '</tbody></table>';
    $html .= '<p>' . esc_html__('جمع کل:', 'linkshop') . ' ' . wp_kses_post($order->get_formatted_order_total()) . '</p>';
    $html .= '</body></html>';

    // If DOMPDF or similar is available, convert HTML to PDF here. For now, serve HTML as download.
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: attachment; filename="invoice-' . $order_id . '.html"');
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
