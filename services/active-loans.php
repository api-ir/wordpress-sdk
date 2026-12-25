<?php
/**
 * API.IR WordPress SDK
 * استعلام تسهیلات فعال بانکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_active_loans')) {
    /**
     * استعلام تسهیلات و وام‌های فعال، مانده بدهی و معوقات
     *
     * @param string $national_code کد ملی یا شناسه ملی
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['count']
     */
    function apiir_active_loans($national_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/ActiveLoans', [
            'nationalCode' => (string)$national_code,
        ], $timeout);
    }
}
