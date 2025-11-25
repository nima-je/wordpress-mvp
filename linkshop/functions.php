<?php
/**
 * Theme bootstrap file.
 *
 * @package linkshop
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Load main includes.
require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/hooks-woocommerce.php';
require get_template_directory() . '/inc/sms/sms-hooks.php';
require get_template_directory() . '/inc/analytics/analytics.php';
require get_template_directory() . '/inc/licensing/licensing.php';
require get_template_directory() . '/inc/pdf/invoice.php';
require get_template_directory() . '/inc/admin/dashboard.php';

// Helper to access primary color quickly.
function linkshop_primary_color() {
    $default = '#e11b22';
    return get_theme_mod('linkshop_primary_color', $default) ?: $default;
}
