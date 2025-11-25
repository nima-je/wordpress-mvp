<?php
/**
 * Footer template.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
    </div><!-- #content -->
    <footer class="footer">
        <div class="container footer__cols">
            <div>
                <?php if (has_custom_logo()) { the_custom_logo(); } else { bloginfo('name'); } ?>
                <p><?php bloginfo('description'); ?></p>
            </div>
            <div>
                <div class="footer__title"><?php esc_html_e('ارتباط با ما', 'linkshop'); ?></div>
                <ul>
                    <li><?php esc_html_e('تلفن: 021000000', 'linkshop'); ?></li>
                    <li><?php esc_html_e('ایمیل: info@example.com', 'linkshop'); ?></li>
                    <li><?php esc_html_e('آدرس: تهران، خیابان مثال', 'linkshop'); ?></li>
                </ul>
            </div>
            <div>
                <div class="footer__title"><?php esc_html_e('لینک‌ها', 'linkshop'); ?></div>
                <?php wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'footer-nav',
                ]); ?>
            </div>
            <div>
                <div class="footer__title"><?php esc_html_e('نماد اعتماد', 'linkshop'); ?></div>
                <div class="trust-badges" aria-label="<?php esc_attr_e('نمادها', 'linkshop'); ?>">
                    <div style="width:120px;height:120px;background:rgba(255,255,255,0.1);border-radius:12px;"></div>
                </div>
            </div>
        </div>
    </footer>
    <div class="back-to-top" aria-label="<?php esc_attr_e('بازگشت به بالا', 'linkshop'); ?>">↑</div>
    <?php wp_footer(); ?>
</body>
</html>
