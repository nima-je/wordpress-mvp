<?php
/**
 * Checkout form override for clean layout.
 *
 * @package linkshop
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_checkout_form', $checkout);

if (!$checkout->get_cart_contents_count()) {
    echo '<p>' . esc_html__('سبد خرید شما خالی است.', 'linkshop') . '</p>';
    return;
}
?>
<div class="container checkout">
    <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">
        <div class="checkout__grid" style="display:grid;grid-template-columns:2fr 1fr;gap:24px;">
            <div>
                <?php if (wc_checkout_fields()) : ?>
                    <?php do_action('woocommerce_checkout_before_customer_details'); ?>

                    <div id="customer_details">
                        <?php do_action('woocommerce_checkout_billing'); ?>
                        <?php do_action('woocommerce_checkout_shipping'); ?>
                    </div>

                    <?php do_action('woocommerce_checkout_after_customer_details'); ?>
                <?php endif; ?>

                <?php do_action('woocommerce_checkout_before_order_review_heading'); ?>
                <h3 id="order_review_heading"><?php esc_html_e('سفارش شما', 'linkshop'); ?></h3>
                <?php do_action('woocommerce_checkout_before_order_review'); ?>
                <div id="order_review" class="woocommerce-checkout-review-order">
                    <?php do_action('woocommerce_checkout_order_review'); ?>
                </div>
                <?php do_action('woocommerce_checkout_after_order_review'); ?>
            </div>
            <div class="checkout__sidebar" style="background:var(--linkshop-card-bg);padding:16px;border-radius:var(--linkshop-radius);border:1px solid var(--linkshop-border);">
                <h3><?php esc_html_e('خلاصه پرداخت', 'linkshop'); ?></h3>
                <?php wc_cart_totals_subtotal_html(); ?>
                <?php do_action('woocommerce_review_order_before_payment'); ?>
                <?php woocommerce_checkout_payment(); ?>
                <?php do_action('woocommerce_review_order_after_payment'); ?>
            </div>
        </div>
    </form>
</div>
<?php do_action('woocommerce_after_checkout_form', $checkout);
