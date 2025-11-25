<?php
/**
 * 404 template.
 *
 * @package linkshop
 */

get_header(); ?>
<div class="container">
    <div class="error-404">
        <h1><?php esc_html_e('صفحه مورد نظر پیدا نشد', 'linkshop'); ?></h1>
        <p><?php esc_html_e('متاسفانه صفحه‌ای که دنبال آن بودید وجود ندارد.', 'linkshop'); ?></p>
        <a class="btn-primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('بازگشت به صفحه اصلی', 'linkshop'); ?></a>
    </div>
</div>
<?php get_footer();
