<?php
/**
 * API.IR WordPress SDK
 * تطبیق کد ملی با شبا پرو (سیاح)
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_iban_match_pro')) {
    /**
     * تطبیق شبا با کد ملی بدون تاریخ تولد (سیاح)
     *
     * @param string $national_code کد ملی
     * @param string $iban          شماره شبا ۲۶ نویسه‌ای با پیشوند IR
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
     */
    function apiir_iban_match_pro($national_code, $iban, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/IbanMatchPro', [
            'nationalCode' => (string)$national_code,
            'iban'         => (string)$iban,
        ], $timeout);
    }
}
