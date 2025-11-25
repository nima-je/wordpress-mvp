<?php
/**
 * My Account dashboard override.
 *
 * @package linkshop
 */

defined('ABSPATH') || exit;
?>
<p class="myaccount-welcome"><?php printf(esc_html__('سلام %1$s (نیست %2$s؟ خارج شوید)', 'linkshop'), '<strong>' . esc_html($current_user->display_name) . '</strong>', '<a href="' . esc_url(wc_logout_url()) . '">' . esc_html__('خروج', 'linkshop') . '</a>'); ?></p>
<div class="myaccount-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
    <a class="button" href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>"><?php esc_html_e('سفارش‌ها', 'linkshop'); ?></a>
    <a class="button" href="<?php echo esc_url(wc_get_account_endpoint_url('edit-account')); ?>"><?php esc_html_e('ویرایش حساب', 'linkshop'); ?></a>
    <a class="button" href="<?php echo esc_url(wc_get_account_endpoint_url('edit-address')); ?>"><?php esc_html_e('آدرس‌ها', 'linkshop'); ?></a>
    <a class="button" href="<?php echo esc_url(wc_get_account_endpoint_url('downloads')); ?>"><?php esc_html_e('دانلودها', 'linkshop'); ?></a>
</div>
<?php do_action('woocommerce_before_my_account'); ?>
<?php wc_get_template('myaccount/orders.php'); ?>
<?php do_action('woocommerce_after_my_account'); ?>
