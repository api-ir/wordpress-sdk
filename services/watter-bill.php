<?php
/**
 * API.IR WordPress SDK
 * وب سرویس قبض آب
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_watter_bill')) {
    /**
     * بررسی وضعیت پرداخت و بدهی قبض آب
     *
     * @param string $bill_id شناسه قبض
     * @param int    $timeout مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['amount']
     */
    function apiir_watter_bill($bill_id, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/WatterBill', [
            'billID' => (string)$bill_id,
        ], $timeout);
    }
}
