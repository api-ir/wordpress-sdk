<?php
/**
 * API.IR WordPress SDK
 * تطبیق کد ملی با شبا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_iban_match')) {
    /**
     * اطمینان از تعلق شماره شبا به کد ملی مشتری
     *
     * @param string $national_code کد ملی
     * @param string $birth_date    تاریخ تولد شمسی با قالب 1370/1/1
     * @param string $iban          شماره شبا ۲۶ نویسه‌ای با پیشوند IR
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
     */
    function apiir_iban_match($national_code, $birth_date, $iban, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/IbanMatch', [
            'nationalCode' => (string)$national_code,
            'birthDate'    => (string)$birth_date,
            'iban'         => (string)$iban,
        ], $timeout);
    }
}
