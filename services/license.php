<?php
/**
 * API.IR WordPress SDK
 * استعلام اعتبار مجوز شغلی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_license')) {
    /**
     * استعلام اعتبار مجوز شغلی (پروانه کسب) با کد پیگیری
     *
     * @param string $tracking_code کد پیگیری مجوز
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['title']
     */
    function apiir_license($tracking_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/License', [
            'trackingCode' => (string)$tracking_code,
        ], $timeout);
    }
}
