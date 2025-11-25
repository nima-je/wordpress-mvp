<?php
/**
 * Cart page template override for glass style.
 *
 * @package linkshop
 */

defined('ABSPATH') || exit;

wc_print_notices();
?>
<div class="container">
    <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
        <?php do_action('woocommerce_before_cart_table'); ?>

        <table class="shop_table shop_table_responsive cart" cellspacing="0">
            <thead>
                <tr>
                    <th class="product-remove">&nbsp;</th>
                    <th class="product-thumbnail"><?php esc_html_e('تصویر', 'linkshop'); ?></th>
                    <th class="product-name"><?php esc_html_e('محصول', 'linkshop'); ?></th>
                    <th class="product-price"><?php esc_html_e('قیمت', 'linkshop'); ?></th>
                    <th class="product-quantity"><?php esc_html_e('تعداد', 'linkshop'); ?></th>
                    <th class="product-subtotal"><?php esc_html_e('جمع جز', 'linkshop'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php do_action('woocommerce_before_cart_contents'); ?>
                <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                    $_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                    if ($_product && $_product->exists() && $cart_item['quantity'] > 0) :
                        $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
                        ?>
                        <tr class="woocommerce-cart-form__cart-item" <?php echo wc_get_cart_item_class('', $cart_item, $cart_item_key); ?>>
                            <td class="product-remove">
                                <?php echo apply_filters('woocommerce_cart_item_remove_link', sprintf('<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">×</a>', esc_url(wc_get_cart_remove_url($cart_item_key)), esc_html__('حذف', 'linkshop'), esc_attr($cart_item['product_id']), esc_attr($_product->get_sku())), $cart_item_key); ?>
                            </td>
                            <td class="product-thumbnail">
                                <?php
                                $thumbnail = $_product->get_image();
                                if (!$product_permalink) {
                                    echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                } else {
                                    echo '<a href="' . esc_url($product_permalink) . '">' . $thumbnail . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                }
                                ?>
                            </td>
                            <td class="product-name" data-title="<?php esc_attr_e('محصول', 'linkshop'); ?>">
                                <?php echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $product_permalink ? sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $_product->get_name()) : $_product->get_name(), $cart_item, $cart_item_key)); ?>
                                <?php echo wc_get_formatted_cart_item_data($cart_item); ?>
                                <?php if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) : ?>
                                    <p class="backorder_notification"><?php esc_html_e('در سفارش بعدی تامین می‌شود.', 'linkshop'); ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="product-price" data-title="<?php esc_attr_e('قیمت', 'linkshop'); ?>">
                                <?php echo wc_price($_product->get_price()); ?>
                            </td>
                            <td class="product-quantity" data-title="<?php esc_attr_e('تعداد', 'linkshop'); ?>">
                                <?php
                                echo woocommerce_quantity_input([
                                    'input_name'  => "cart[{$cart_item_key}][qty]",
                                    'input_value' => $cart_item['quantity'],
                                    'max_value'   => $_product->get_max_purchase_quantity(),
                                    'min_value'   => '0',
                                ], $_product, false);
                                ?>
                            </td>
                            <td class="product-subtotal" data-title="<?php esc_attr_e('جمع جز', 'linkshop'); ?>">
                                <?php echo wc_price($cart_item['line_subtotal'] + $cart_item['line_subtotal_tax']); ?>
                            </td>
                        </tr>
                    <?php endif; endforeach; ?>
                <?php do_action('woocommerce_cart_contents'); ?>
                <tr>
                    <td colspan="6" class="actions">
                        <?php if (wc_coupons_enabled()) : ?>
                            <div class="coupon">
                                <label for="coupon_code"><?php esc_html_e('کد تخفیف:', 'linkshop'); ?></label> <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('کد خود را وارد کنید', 'linkshop'); ?>" /> <button type="submit" class="button" name="apply_coupon" value="<?php esc_attr_e('اعمال', 'linkshop'); ?>"><?php esc_html_e('اعمال', 'linkshop'); ?></button>
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="button" name="update_cart" value="<?php esc_attr_e('به‌روزرسانی', 'linkshop'); ?>"><?php esc_html_e('به‌روزرسانی', 'linkshop'); ?></button>
                        <?php do_action('woocommerce_cart_actions'); ?>
                        <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
                    </td>
                </tr>
                <?php do_action('woocommerce_after_cart_contents'); ?>
            </tbody>
        </table>
        <?php do_action('woocommerce_after_cart_table'); ?>
    </form>
    <div class="cart-collaterals">
        <?php do_action('woocommerce_cart_collaterals'); ?>
    </div>
</div>
