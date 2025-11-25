<?php
/**
 * My Orders template override.
 *
 * @package linkshop
 */

defined('ABSPATH') || exit;

$my_orders_columns = apply_filters('woocommerce_my_account_my_orders_columns', [
    'order-number'  => __('سفارش', 'linkshop'),
    'order-date'    => __('تاریخ', 'linkshop'),
    'order-status'  => __('وضعیت', 'linkshop'),
    'order-total'   => __('مجموع', 'linkshop'),
    'order-actions' => __('اقدامات', 'linkshop'),
]);

$customer_orders = wc_get_orders([
    'customer' => get_current_user_id(),
    'paginate' => true,
    'page'     => max(1, get_query_var('paged')),
]);
?>
<section class="woocommerce-orders">
    <?php if ($customer_orders->orders) : ?>
        <table class="woocommerce-orders-table">
            <thead>
                <tr>
                    <?php foreach ($my_orders_columns as $column_id => $column_name) : ?>
                        <th class="woocommerce-orders-table__header woocommerce-orders-table__header-<?php echo esc_attr($column_id); ?>"><span><?php echo esc_html($column_name); ?></span></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customer_orders->orders as $customer_order) :
                    $order      = wc_get_order($customer_order);
                    $item_count = $order->get_item_count();
                    ?>
                    <tr class="woocommerce-orders-table__row woocommerce-orders-table__row--status-<?php echo esc_attr($order->get_status()); ?> order">
                        <?php foreach ($my_orders_columns as $column_id => $column_name) : ?>
                            <td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-<?php echo esc_attr($column_id); ?>" data-title="<?php echo esc_attr($column_name); ?>">
                                <?php if ('order-number' === $column_id) : ?>
                                    <a href="<?php echo esc_url($order->get_view_order_url()); ?>">
                                        <?php echo _x('#', 'hash before order number', 'linkshop') . $order->get_order_number(); ?>
                                    </a>
                                <?php elseif ('order-date' === $column_id) : ?>
                                    <time datetime="<?php echo esc_attr($order->get_date_created()->date('c')); ?>"><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></time>
                                <?php elseif ('order-status' === $column_id) : ?>
                                    <?php echo esc_html(wc_get_order_status_name($order->get_status())); ?>
                                <?php elseif ('order-total' === $column_id) : ?>
                                    <?php echo wp_kses_post(sprintf(_n('%1$s برای %2$s محصول', '%1$s برای %2$s محصول', $item_count, 'linkshop'), $order->get_formatted_order_total(), $item_count)); ?>
                                <?php elseif ('order-actions' === $column_id) : ?>
                                    <?php
                                    $actions = wc_get_account_orders_actions($order);
                                    if (!empty($actions)) {
                                        foreach ($actions as $key => $action) {
                                            echo '<a href="' . esc_url($action['url']) . '" class="button ' . sanitize_html_class($key) . '">' . esc_html($action['name']) . '</a> ';
                                        }
                                    }
                                    ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p><?php esc_html_e('سفارشی ثبت نشده است.', 'linkshop'); ?></p>
    <?php endif; ?>
</section>
