<?php
/**
 * API.IR WordPress SDK
 * استعلام سامانه ثنا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_sana')) {
    /**
     * استعلام داشتن یا نداشتن شماره ثنا برای شخص حقیقی یا حقوقی
     *
     * @param string $national_code کد ملی یا شناسه ملی
     * @param bool   $is_company    شخص حقوقی true و شخص حقیقی false
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مقدار $result['data'] برابر true یعنی ثبت‌نام ثنا دارد
     */
    function apiir_sana($national_code, $is_company, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/Sana', [
            'nationalCode' => (string)$national_code,
            'isCompany'    => (bool)$is_company,
        ], $timeout);
    }
}
