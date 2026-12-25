<?php
/**
 * API.IR WordPress SDK
 * سرویس استعلام کدپستی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_postal_code_info')) {
    /**
     * استعلام آدرس دقیق یک کد پستی از پست
     *
     * @param string $postal_code کد پستی ۱۰ رقمی
     * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['address']
     */
    function apiir_postal_code_info($postal_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/PostalCodeInfo', [
            'postalCode' => (string)$postal_code,
        ], $timeout);
    }
}
