<?php
/**
 * API.IR WordPress SDK
 * احراز هویت شاهکار Pro
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_shahkar_pro')) {
    /**
     * نسخه Pro شاهکار با پایداری بالاتر، مناسب سازمان‌ها و کسب‌وکارهای بزرگ
     *
     * @param string $national_code کد ملی یا شناسه ملی
     * @param string $mobile        شماره موبایل با قالب 09120001111
     * @param bool   $is_company    شخص حقوقی true و شخص حقیقی false
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
     */
    function apiir_shahkar_pro($national_code, $mobile, $is_company, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/ShahkarPro', [
            'nationalCode' => (string)$national_code,
            'mobile'       => (string)$mobile,
            'isCompany'    => (bool)$is_company,
        ], $timeout);
    }
}
