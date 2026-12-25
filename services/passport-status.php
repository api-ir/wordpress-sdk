<?php
/**
 * API.IR WordPress SDK
 * استعلام وضعیت پاسپورت
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_passport_status')) {
    /**
     * استعلام اعتبار و وضعیت گذرنامه‌ی فرد
     *
     * @param string $national_code کد ملی
     * @param string $mobile        شماره موبایل با قالب 09120001111
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['passportStatus']
     */
    function apiir_passport_status($national_code, $mobile, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/PassportStatus', [
            'nationalCode' => (string)$national_code,
            'mobile'       => (string)$mobile,
        ], $timeout);
    }
}
