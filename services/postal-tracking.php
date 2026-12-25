<?php
/**
 * API.IR WordPress SDK
 * سرویس رهیگیری بسته پستی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_postal_tracking')) {
    /**
     * پیگیری وضعیت و رویدادهای مرسوله‌ی پستی با کد رهگیری
     *
     * @param string $tracking_code کد رهگیری مرسوله
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['details']
     */
    function apiir_postal_tracking($tracking_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/PostalTracking', [
            'trackingCode' => (string)$tracking_code,
        ], $timeout);
    }
}
