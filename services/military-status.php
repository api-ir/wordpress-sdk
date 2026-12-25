<?php
/**
 * API.IR WordPress SDK
 * استعلام خدمت سربازی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_military_status')) {
    /**
     * استعلام وضعیت نظام وظیفه با کد ملی و تاریخ تولد
     *
     * @param string $national_code کد ملی
     * @param string $birth_date    تاریخ تولد شمسی با قالب 1370/05/20
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['isAllowed']
     */
    function apiir_military_status($national_code, $birth_date, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/MilitaryStatus', [
            'nationalCode' => (string)$national_code,
            'birthDate'    => (string)$birth_date,
        ], $timeout);
    }
}
