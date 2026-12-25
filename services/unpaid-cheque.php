<?php
/**
 * API.IR WordPress SDK
 * استعلام تعداد چک برگشتی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_unpaid_cheque')) {
    /**
     * استعلام تعداد و مبلغ چک‌های برگشتی (سطح ۲)
     *
     * @param string $national_code کد ملی
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['count']
     */
    function apiir_unpaid_cheque($national_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/UnpaidCheque', [
            'nationalCode' => (string)$national_code,
        ], $timeout);
    }
}
