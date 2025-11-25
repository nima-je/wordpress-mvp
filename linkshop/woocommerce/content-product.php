<?php
/**
 * Product loop card.
 *
 * @package linkshop
 */

defined('ABSPATH') || exit;

global $product;

if (empty($product) || !$product->is_visible()) {
    return;
}
?>
<li <?php wc_product_class('product-card', $product); ?>>
    <div class="product-card__image">
        <a href="<?php the_permalink(); ?>">
            <?php echo $product->get_image('woocommerce_thumbnail'); ?>
        </a>
    </div>
    <div class="product-card__title">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </div>
    <div class="product-card__price"><?php echo wp_kses_post($product->get_price_html()); ?></div>
    <?php woocommerce_template_loop_add_to_cart(); ?>
</li>
