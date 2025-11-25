<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * @package linkshop
 */

defined('ABSPATH') || exit;

global $product;
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('', $product); ?>>
    <div class="product-main" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;align-items:start;">
        <div class="product-gallery">
            <?php
            do_action('woocommerce_before_single_product_summary');
            ?>
        </div>
        <div class="summary entry-summary">
            <?php
            do_action('woocommerce_single_product_summary');
            ?>
            <?php if ($product->is_on_sale() && $product->get_date_on_sale_to()) : ?>
                <div class="flash-sale" role="status">
                    <strong><?php esc_html_e('فروش ویژه تا:', 'linkshop'); ?></strong>
                    <span data-linkshop-countdown="<?php echo esc_attr($product->get_date_on_sale_to()->getTimestamp()); ?>" data-finished="<?php esc_attr_e('پایان', 'linkshop'); ?>">--:--:--</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="product-extra">
        <?php
        do_action('woocommerce_after_single_product_summary');
        ?>
    </div>
</div>
<?php do_action('woocommerce_after_single_product');
