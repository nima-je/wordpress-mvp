<?php
/**
 * Front page template: fixed homepage layout.
 *
 * @package linkshop
 */

get_header();
?>
<div class="container">
    <section class="hero">
        <div>
            <h1 class="hero__title"><?php esc_html_e('لینک‌شاپ، فروشگاه مینیمال شما', 'linkshop'); ?></h1>
            <p class="hero__subtitle"><?php esc_html_e('طراحی شیشه‌ای، تجربه کاربری سریع و سازگار با ووکامرس.', 'linkshop'); ?></p>
            <div class="hero__cta">
                <a class="btn-primary" href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>"><?php esc_html_e('مشاهده محصولات', 'linkshop'); ?></a>
                <a class="button" href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>"><?php esc_html_e('حساب کاربری', 'linkshop'); ?></a>
            </div>
        </div>
        <div>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hero-placeholder.svg'); ?>" alt="" loading="lazy" />
        </div>
    </section>

    <section>
        <div class="section-title">
            <h2><?php esc_html_e('دسته‌بندی‌های اصلی', 'linkshop'); ?></h2>
        </div>
        <div class="category-grid">
            <?php
            $terms = get_terms([
                'taxonomy'   => 'product_cat',
                'hide_empty' => true,
                'number'     => 6,
            ]);
            foreach ($terms as $term) {
                $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
                $image = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : wc_placeholder_img_src();
                echo '<a class="category-card" href="' . esc_url(get_term_link($term)) . '">';
                echo '<img src="' . esc_url($image) . '" alt="" loading="lazy" />';
                echo '<div>' . esc_html($term->name) . '</div>';
                echo '</a>';
            }
            ?>
        </div>
    </section>

    <?php
    /**
     * Helper to render product loop by query args.
     */
    $render_products = function ($args, $title, $badge = '') {
        $query = new WC_Product_Query($args);
        $products = $query->get_products();
        if (!$products) {
            return;
        }
        echo '<div class="section-title"><h2>' . esc_html($title) . '</h2></div><div class="products-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">';
        foreach ($products as $product) {
            echo '<div class="product-card">';
            if ($badge) {
                echo '<span class="badge" style="position:absolute;top:10px;left:10px;background:var(--linkshop-primary);color:#fff;padding:4px 8px;border-radius:12px;">' . esc_html($badge) . '</span>';
            }
            echo '<div class="product-card__image"><a href="' . esc_url(get_permalink($product->get_id())) . '">' . $product->get_image('woocommerce_thumbnail') . '</a></div>';
            echo '<div class="product-card__title"><a href="' . esc_url(get_permalink($product->get_id())) . '">' . esc_html($product->get_name()) . '</a></div>';
            echo '<div class="product-card__price">' . wp_kses_post($product->get_price_html()) . '</div>';
            woocommerce_template_loop_add_to_cart([
                'class' => 'button',
                'product_id' => $product->get_id(),
            ]);
            echo '</div>';
        }
        echo '</div>';
    };

    $render_products([
        'limit' => 8,
        'orderby' => 'date',
        'order' => 'DESC',
        'status' => 'publish',
    ], __('جدیدترین محصولات', 'linkshop'));

    $render_products([
        'limit' => 8,
        'orderby' => 'meta_value_num',
        'meta_key' => 'total_sales',
        'status' => 'publish',
    ], __('پرفروش‌ها', 'linkshop'), __('پرفروش', 'linkshop'));

    $render_products([
        'limit' => 8,
        'status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
        'featured' => true,
    ], __('پیشنهاد ویژه', 'linkshop'), __('ویژه', 'linkshop'));
    ?>
</div>
<?php get_footer();
