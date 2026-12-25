<?php
/**
 * API.IR WordPress SDK
 * نمونه استفاده داخل افزونه — این فایل را در افزونه‌ی خود کپی نکنید؛ فقط الگوی آن را ببینید
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

// ۱. SDK را از مسیر افزونه‌ی خودتان بارگذاری کنید
require_once plugin_dir_path(__FILE__) . 'apiir/services/echo.php';

// ۲. داخل یک hook، shortcode یا REST endpoint فراخوانی کنید
add_action('admin_post_my_plugin_check_api', function () {
    // بررسی دسترسی و nonce با افزونه‌ی میزبان است
    if (!current_user_can('manage_options') || !check_admin_referer('my_plugin_check_api')) {
        wp_die('دسترسی غیرمجاز');
    }

    // این سرویس هزینه ندارد
    $result = apiir_echo('علی');

    if (!$result['success']) {
        wp_die(esc_html($result['message']) . ' (code: ' . (int)$result['code'] . ')');
    }

    // سرویس Echo با کلید نامعتبر هم موفق است؛ درستی کلید در tokenStatus می‌آید
    if ($result['data']['tokenStatus'] !== true) {
        wp_die('اتصال برقرار است؛ کلید APIIR_TOKEN را تنظیم کنید.');
    }

    echo 'اتصال و کلید درست است: ' . esc_html($result['data']['greeting']);
});
